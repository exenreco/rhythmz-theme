<?php

namespace Rhythmz\Theme\Block\Patterns\Categories;

/**
 * Register Block Patterns Categories
 *
 * This function is used to register block patterns categories for the theme
 *
 * @return void
 */
function patterns_categories() {

  ## read global textdomain variable
  global $THEME;

  if( ! isset($THEME->domain) || empty($THEME->domain) ) return;

  if( ! function_exists("register_block_pattern_category") ) return;

  ## register theme block pattern category ->  theme
  register_block_pattern_category('theme', [
    'label' => __('Rhythmz Patterns', $THEME->domain),
    'description' => __( 'Custom patterns for the Rhythmz theme.', $THEME->domain),
  ]);

  ## register theme block pattern category ->  tailored
  register_block_pattern_category('tailored', [
    'label' => __('Rhythmz Tailored', $THEME->domain),
    'description' => __('Custom patterns for the Rhythmz Site.', $THEME->domain),
  ]);
}

add_action( 'init', __NAMESPACE__ . '\\patterns_categories' );
