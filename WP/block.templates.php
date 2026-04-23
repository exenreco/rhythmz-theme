<?php

namespace Rhythmz\Theme\Block\Templates;

/**
 * Register Block Templates
 *
 * This function is used to register block templates for the theme
 *
 * @return void
 */
function block_templates() {

  global $THEME;

  if( ! isset($THEME->domain) || empty($THEME->domain) ) return;

  if( ! function_exists("register_block_template") ) return;

  ## Events Calendar Pro -> Template Descriptions
  register_block_template( "$THEME->domain//single-event", [
    'title'       => __( 'Single Event', $THEME->domain ),
    'description' => __( 'The layout for a single event page.', $THEME->domain ),
    'post_types'  => [ 'tribe_events' ],
  ]);

  register_block_template( "$THEME->domain//archive-events", [
    'title'       => __( 'Events Calendar', $THEME->domain ),
    'description' => __( 'The main calendar view (Month, List, etc).', $THEME->domain ),
    'post_types'  => [ 'tribe_events' ],
  ]);

  ## Theme -> Template Descriptions
  register_block_template( "$THEME->domain//boxed", [
    'title'       => __( 'Boxed Template', $THEME->domain ),
    'description' => __( 'Frames your content within a fixed-width container', $THEME->domain ),
    'post_types'  => [ 'page', 'post' ],
  ]);

  register_block_template( "$THEME->domain//full-width", [
    'title'       => __( 'Full Width Template', $THEME->domain ),
    'description' => __( 'Frames your content within a full-width container', $THEME->domain ),
    'post_types'  => [ 'page', 'post' ],
  ]);

  register_block_template( "$THEME->domain//fluid", [
    'title'       => __( 'Fluid Template', $THEME->domain ),
    'description' => __( 'Frames your content within a full-width container but constrain the page content', $THEME->domain ),
    'post_types'  => [ 'page', 'post' ],
  ]);

  register_block_template( "$THEME->domain//wide", [
    'title'       => __( 'Wide Template', $THEME->domain ),
    'description' => __( 'Frames your content within a wide fixed-width container', $THEME->domain ),
    'post_types'  => [ 'page', 'post' ],
  ]);

  register_block_template( "$THEME->domain//front", [
    'title'       => __( 'Front Page Template', $THEME->domain ),
    'description' => __( 'Frames your content within a template to resembles the front page', $THEME->domain ),
    'post_types'  => [ 'page', 'post' ],
  ]);

  ## WooCommerce -> Template Descriptions
  register_block_template( "$THEME->domain//single-product", [
    'title'       => __( 'Single Product Template', $THEME->domain ),
    'description' => __( 'Displays a single WooCommerce Product', $THEME->domain ),
    'post_types'  => [ 'product' ],
  ]);

  register_block_template("$THEME->domain//page-cart", [
    'title'       => __( 'Page: Cart', $THEME->domain ),
    'description' => __( 'The Cart template displays the items selected by the user for purchase, including quantities, prices, and discounts. It allows users to review their choices before proceeding to checkout.', $THEME->domain ),
    'post_types'  => [ 'wp_template' ],
  ]);

  register_block_template("$THEME->domain//order-confirmation", [
    'title'       => __( 'Order Confirmation Template', $THEME->domain ),
    'description' => __( 'The Order Confirmation template serves as a receipt and confirmation of a successful purchase. It includes a summary of the ordered items, shipping, billing, and totals.', $THEME->domain ),
    'post_types'  => [ 'wp_template' ],
  ]);

  register_block_template("$THEME->domain//page-checkout", [
    'title'       => __( 'Page: Checkout', $THEME->domain ),
    'description' => __( 'The Checkout template guides users through the final steps of the purchase process. It enables users to enter shipping and billing information, select a payment method, and review order details.', $THEME->domain ),
    'post_types'  => [ 'wp_template' ],
  ]);

  register_block_template("$THEME->domain//coming-soon", [
    'title'       => __( 'Page: Coming soon', $THEME->domain ),
    'description' => __( 'Let your shoppers know your site or part of your site is under construction.', $THEME->domain ),
    'post_types'  => [ 'wp_template' ],
  ]);

  register_block_template("$THEME->domain//archive-product", [
    'title'       => __( 'Product Catalog', $THEME->domain ),
    'description' => __( 'Displays your products.', $THEME->domain ),
    'post_types'  => [ 'product' ],
  ]);

  register_block_template("$THEME->domain//product-search-results", [
    'title'       => __( 'Product Search Results', $THEME->domain ),
    'description' => __( 'Displays search results for your store.', $THEME->domain ),
    'post_types'  => [ 'wp_template' ],
  ]);

  register_block_template("$THEME->domain//taxonomy-product_attribute", [
    'title'       => __( 'Product By Attributes', $THEME->domain ),
    'description' => __( 'Displays products filtered by an attribute.', $THEME->domain ),
    'post_types'  => [ 'wp_template' ],
  ]);
}

add_action( 'init', __NAMESPACE__ . '\\block_templates' );
