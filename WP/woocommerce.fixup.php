<?php

namespace Rhythmz\Theme\WooCommerce;


## Block-based Cart Fixup Scripts
function cartFixupScripts() {
  global $THEME;

  if( ! isset($THEME->uri) || empty($THEME->uri) ) return;

  if( ! function_exists("wp_enqueue_script") ) return;

  if( ! function_exists("wp_register_script") ) return;

  wp_register_script(
    'rhythmz-woo-fixup',
    "$THEME->uri/assets/js/theme/woo.fixup.js",
    array('wp-block-library'),
    '1.0.0',
    true
  );

  wp_enqueue_script('rhythmz-woo-fixup');
  wp_localize_script(
    'rhythmz-woo-fixup',
    'THEME_PARAMS',
    array(
      'siteUrl' => home_url() ?? '/',
    )
  );
}

## When saving a product, assign multiple tax‐class terms:
function onSavingPostProduct($post_id) {
  if( ! function_exists('\wp_set_object_terms') ) return;

  if (\defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;

  if (get_post_type( $post_id ) !== 'product' ) return;

  $classes = ['Service Fees'];
  wp_set_object_terms( $post_id, $classes, 'product_tax_class', false );
}

## Auto-complete WooCommerce orders that contain Event Tickets.
function autoCompleteTEC_Orders( $order_id ) {
  if ( ! $order_id ) return;

  // Ensure Event Tickets Plus function exists to avoid fatal errors
  if ( ! function_exists( '\tribe_events_product_is_ticket' ) ) return;

  $order = \wc_get_order( $order_id );
  if ( ! $order ) return;

  $has_ticket = false;

  // Loop through order items, specifically targeting 'line_item' types
  foreach ( $order->get_items( 'line_item' ) as $item ) {

    // Check if the item is an instance of WC_Order_Item_Product
    // This prevents the "Call to unknown method" error
    if ( ! $item instanceof \WC_Order_Item_Product ) {
      continue;
    }

    $product_id = $item->get_product_id();

    // Check if the product ID is a ticket using the plugin's helper function
    if ( $product_id && \tribe_events_product_is_ticket( $product_id ) ) {
      $has_ticket = true;
      break; // Found a ticket, no need to check other items
    }
  }

  // If a ticket was found, update status to completed
  if ( $has_ticket ) {
    // Use 'completed' and optionally add a note
    $order->update_status( 'completed', __( 'Order auto-completed: Ticket detected.', 'text-domain' ) );
  }
}

## When saving a product, assign multiple tax‐class terms:
add_action(
  'save_post_product',
  __NAMESPACE__ . '\onSavingPostProduct'
);

## Auto-complete TEC WooCommerce Tickets.
add_action(
  'woocommerce_order_status_processing',
  __NAMESPACE__ . '\autoCompleteTEC_Orders',
  10,
  1
);

## Block-based Cart Fixup Script.
add_action(
  'wp_enqueue_scripts',
  __NAMESPACE__ . '\cartFixupScripts',
  100
);
