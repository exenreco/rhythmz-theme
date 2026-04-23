<?php

/**
 * Refund Admin
 *
 * @link https://rhythmz-lounge.com
 *
 * @package WordPress
 *
 * @subpackage Refund
 *
 * @since version 0.0.1
 * 
 * @since WooCommerce version 10.6.1
 * 
 * @since The Events Calendar Pro version 7.7.14
 */

namespace Rhythmz\Theme\Admin\Classes;

\defined('ABSPATH') || exit;


$refundServiePath = get_template_directory() . '/WP/admin/services/service.refund.php';
if( ! file_exists($refundServiePath) )return;

require_once($refundServiePath);

if( ! class_exists(__NAMESPACE__ . '\\MenuPage') ) return;

if( ! class_exists('\\Rhythmz\\Theme\\Admin\\Services\\Refund') ) return;

use Rhythmz\Theme\Admin\Classes\MenuPage;

use Rhythmz\Theme\Admin\Services\Refund as RefundService;

## start service worker
add_action('init', function () {
  if (function_exists('as_enqueue_async_action')) {
    RefundService::init();
  }
});

class RefundTickets extends MenuPage {

  public function __construct() {
    parent::__construct([], [
      'refund_tickets' => [
        'parent_slug' => 'rhythmz_theme',
        'page_title'  => __('TEC Ticket Refund', 'rhythmz'),
        'menu_title'  => __('Refund', 'rhythmz'),
        'capability'  => 'manage_options',
        'menu_slug'   => 'refund_tickets',
        'callback'    => 'refundPageContent',
      ]
    ]);

    add_action('admin_init', [$this, 'handleRefundForm']);
    add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
  }

  public function enqueueAssets($hook) {
    if (strpos($hook, 'refund_tickets') === false) return;

    wp_enqueue_script(
      'rhythmz-refund-admin',
      get_theme_file_uri('/assets/js/admin/refund-admin.js'),
      [],
      '1.0',
      false
    );
  }

  public function get_tec_events() {
    if (!function_exists('tribe_get_events')) return [];

    $cached = get_transient('rhythmz_refund_events_list');
    if ($cached !== false) return $cached;

    $events = tribe_get_events([
      'posts_per_page' => 50,
      'fields' => 'ids',
      'start_date' => 'now'
    ]);

    $list = [];

    foreach ($events as $event_id) {
      $list[$event_id] = [
        'title' => html_entity_decode(get_the_title($event_id)),
        'mediaUrl' => esc_url_raw(get_the_post_thumbnail_url($event_id, 'large')),
      ];
    }

    set_transient('rhythmz_refund_events_list', $list, HOUR_IN_SECONDS);

    return $list;
  }

  public function refundPageContent() {
    $events = $this->get_tec_events();

    if (isset($_GET['status']) && $_GET['status'] === 'queued') {
      echo '<div class="notice notice-success"><p>Refund job queued successfully.</p></div>';
    }
    ?>
    <div class="wrap">
      <h1><?php _e('Refund Tickets', 'rhythmz'); ?></h1>

      <form  class="rhythmz-refund-form" method="POST">
        <?php wp_nonce_field('refund_action', 'refund_nonce'); ?>

        <select name="event_id">
          <option value="">Select Event</option>
          <?php foreach ($events as $id => $event): ?>
            <option value="<?php echo esc_attr($id); ?>">
              <?php echo esc_html($event['title']); ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label>
          <input type="checkbox" name="dry_run" value="1">
          Dry Run (no real refunds)
        </label>

        <label>
          <input type="checkbox" name="retry_failed" value="1">
          Retry Failed Only
        </label>

        <?php submit_button(
          'Queue Refund Job', 
          'primary', 
          'submit', 
          true,
          ['type' => 'submit', 'name' => 'submit', 'id' => 'submit']
          ); ?>
      </form>

      <?php
        if (!empty($_POST['event_id'])):
          $job = RefundService::get_job_status($_POST['event_id']);
          if ($job):
      ?>
        <div class="notice notice-info">
          <p>Status: <?php echo esc_html($job['status']); ?></p>
          <p>Processed: <?php echo $job['processed']; ?> / <?php echo $job['total']; ?></p>
          <p>Failed: <?php echo $job['failed']; ?></p>
        </div>
      <?php endif; endif;?>
    </div>
    <?php
  }

  public function handleRefundForm() {
    if (!isset($_POST['event_id'])) return;

    if (!wp_verify_nonce($_POST['refund_nonce'], 'refund_action')) {
      wp_die('Security failed');
    }

    $event_id = absint($_POST['event_id']);

    $args = [
      'dry_run' => !empty($_POST['dry_run']),
      'retry_failed' => !empty($_POST['retry_failed']),
    ];

    RefundService::queue_event_refund($event_id, $args);

    wp_redirect(admin_url('admin.php?page=refund_tickets&status=queued'));
    exit;
  }
}

function adminRefundPage() {
  global $THEME;

  if( ! isset($THEME->domain) || empty($THEME->domain) ) return;

  $refundPage = new RefundTickets();
}
add_action('init', __NAMESPACE__ . '\\adminRefundPage');
