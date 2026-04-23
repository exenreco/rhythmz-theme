<?php
namespace Rhythmz\Theme\Admin\Services;

\defined('ABSPATH') || exit;

if (!class_exists('Tribe__Tickets_Plus__Commerce__WooCommerce__Main')):
  return;
endif;

use Tribe__Tickets_Plus__Commerce__WooCommerce__Main as TicketsPlus;

class Refund {

  protected const ACTION_HOOK = 'rhythmz_process_event_refund';

  public static function init() {
    add_action(self::ACTION_HOOK, [self::class, 'process_event'], 10, 2);
  }

  public static function get_job_key($event_id) {
    return "rhythmz_refund_job_{$event_id}";
  }

  public static function queue_event_refund($event_id, $args = []) {
    if (!$event_id) return false;

    $defaults = [
      'dry_run' => false,
      'retry_failed' => false,
    ];

    $args = wp_parse_args($args, $defaults);

    if (as_has_scheduled_action(self::ACTION_HOOK, [$event_id, $args])) {
      return false;
    }

    // Initialize job state
    set_transient(self::get_job_key($event_id), [
      'status' => 'queued',
      'total' => 0,
      'processed' => 0,
      'failed' => 0,
      'failures' => [],
      'dry_run' => $args['dry_run'],
      'started_at' => time(),
    ], DAY_IN_SECONDS);

    return as_enqueue_async_action(self::ACTION_HOOK, [
      $event_id,
      $args
    ]);
  }

  public static function process_event($event_id, $args = []) {

    $job_key = self::get_job_key($event_id);
    $job = get_transient($job_key);

    if (!$job) return;

    $job['status'] = 'processing';
    $attendees = TicketsPlus::get_event_attendees($event_id);

    if (empty($attendees)) {
        $job['status'] = 'completed';
        set_transient($job_key, $job, DAY_IN_SECONDS);
        return;
    }

    $orders = [];
    foreach ($attendees as $a) {
        $id = absint($a['order_id'] ?? 0);
        if ($id) $orders[$id] = true;
    }

    $order_ids = array_keys($orders);
    $job['total'] = \count($order_ids);

    foreach ($order_ids as $order_id) {
      $order = wc_get_order($order_id);
      if (!$order) continue;

      if ($order->get_status() === 'refunded') {
          $job['processed']++;
          continue;
      }

      try {
        if (!$job['dry_run']) {
          $line_items = [];
          
          foreach ($order->get_items(['line_item', 'shipping', 'fee']) as $item_id => $item) {
              // Use get_data() to safely access 'taxes' array which contains 'total' and 'subtotal'
              $item_data = $item->get_data();
              $taxes     = $item_data['taxes'] ?? [];

              $line_items[$item_id] = [
                  'qty'          => $item->get_quantity(),
                  'refund_total' => $order->get_line_total($item, false, false),
                  // We pass the 'total' array from the taxes data for itemized refunding
                  'refund_tax'   => array_map('wc_format_decimal', $taxes['total'] ?? []),
              ];
          }

          $refund = wc_create_refund([
            'amount'         => $order->get_total(),
            'reason'         => 'Event cancelled',
            'order_id'       => $order_id,
            'line_items'     => $line_items,
            'refund_payment' => true,
            'restock_items'  => true,
          ]);

          if (is_wp_error($refund)) {
            throw new \Exception($refund->get_error_message());
          }

          if ($order->get_remaining_refund_amount() <= 0) {
            $order->update_status('refunded', 'Refunded via Rhythmz tool');
          }
        }

        $job['processed']++;

      } catch (\Throwable $e) {
        $job['failed']++;
        $job['failures'][$order_id] = $e->getMessage();
        $order->add_order_note('Refund FAILED: ' . $e->getMessage());
      }
      set_transient($job_key, $job, DAY_IN_SECONDS);
    }

    $job['status'] = 'completed';
    $job['completed_at'] = time();
    set_transient($job_key, $job, DAY_IN_SECONDS);
  }

  public static function get_job_status($event_id) {
    return get_transient(self::get_job_key($event_id));
  }
}
