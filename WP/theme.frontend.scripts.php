<?php

namespace Rhythmz\Theme\Frontend\Enqueue\Scripts;

/**
 * Frontend Scripts
 *
 * This function is used to enqueue frontend scripts
 *
 * @since version 1.0.0
 * 
 * @return void
 */
function frontend_scripts() {

  global $THEME;

  if( ! isset($THEME->uri) || empty($THEME->uri) ) return;

  if( ! function_exists("wp_enqueue_script") ) return;

  if( ! function_exists("wp_register_script") ) return;

  $themeMode = $THEME->mode ?? 'prod';
  $themeModeSanitized = \gettype($themeMode) === 'string'
    ? strtolower($themeMode)
    : 'prod';

  $scripts = ( $themeModeSanitized === 'dev')
  ? [

  ] : [
    ## Add new production scripts here
    'tailwind' => [
      'src'           => 'https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4',
      'deps'          => [],
      'ver'           => false,
      'in_footer'     => false,
    ],
    'rhythmz-theme'   => [
      'src'           => "$THEME->uri/assets/js/theme/rhythmz.theme.js",
      'deps'          => ['jquery'],
      'ver'           => '1.0.0',
      'in_footer'     => true,
    ],
  ];
  
  foreach ($scripts as $handle => $script):
    # Register theme scripts
    wp_register_script($handle,$script['src'],$script['deps'],$script['ver'],$script['in_footer']);
    ## Enqueue theme scripts
    wp_enqueue_script($handle);
  endforeach;
}

## Add frontend scripts
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . "\\frontend_scripts" );
