<?php

namespace Rhythmz\Theme\Frontend\Enqueue\Styles;

/**
 * Frontend Styles
 *
 * This function is used to enqueue frontend styles for the theme
 *
 * @since version 1.0.0
 * 
 * @return void
 */
function frontend_styles() {
  
  global $THEME;

  if( ! isset($THEME->uri) || empty($THEME->uri) ) return;

  if( ! function_exists("wp_enqueue_style") ) return;

  if( ! function_exists("wp_register_style") ) return;

  $themeMode = $THEME->mode ?? 'prod';
  $themeModeSanitized = \gettype($themeMode) === 'string'
    ? strtolower($themeMode)
    : 'prod';

  #theme scripts
  $styles = ($themeModeSanitized === 'dev') 
  ? [
    ## Add new theme scripts here
    'rhythmz-variant' => [
      'src' => "$THEME->uri/assets/css/theme/rhythmz.variables.css",
      'deps' => [],
      'ver' => '1.0.0',
      'media' => 'all',
    ],
    'font-awesome' => [
      'src' => "$THEME->uri/assets/webfonts/fontawesome-6.7.2/css/all.min.css",
      'deps' => [],
      'ver' => '6.7.2',
      'media' => 'all',
    ],
    'rhythmz-theme' => [
      'src' => "$THEME->uri/assets/css/theme/rhythmz.theme.css",
      'deps' => ['font-awesome', 'rhythmz-variant'],
      'ver' => '1.0.0',
      'media' => 'all',
    ],
    'rhythmz-print' => [
      'src' => "$THEME->uri/assets/css/theme/rhythmz.print.css",
      'deps' => ['font-awesome', 'rhythmz-variant', 'rhythmz-theme'],
      'ver' => '1.0.0',
      'media' => 'print',
    ],
  ] : [
    ## Add new theme scripts here
    'rhythmz-variant' => [
      'src' => "$THEME->uri/assets/css/theme/rhythmz.variables.css",
      'deps' => [],
      'ver' => '1.0.0',
      'media' => 'all',
    ],
    'font-awesome' => [
      'src' => "$THEME->uri/assets/webfonts/fontawesome-6.7.2/css/all.min.css",
      'deps' => [],
      'ver' => '6.7.2',
      'media' => 'all',
    ],
    'rhythmz-theme' => [
      'src' => "$THEME->uri/assets/css/theme/rhythmz.theme.css",
      'deps' => ['font-awesome', 'rhythmz-variant'],
      'ver' => '1.0.0',
      'media' => 'all',
    ],
    'rhythmz-print' => [
      'src' => "$THEME->uri/assets/css/theme/rhythmz.print.css",
      'deps' => ['font-awesome', 'rhythmz-variant', 'rhythmz-theme'],
      'ver' => '1.0.0',
      'media' => 'print',
    ],
  ];

  # variants are pulled from theme.json, 
  # They are intended for storing supporting css variables  for the main css
  $styles['rhythmz-variant']['src'] = ( \gettype($THEME->activeJson) === 'string')
    ? "$THEME->uri/assets/css/theme/ui.variant.$THEME->activeJson.css"
    : "$THEME->uri/assets/css/theme/ui.variant.default.css";
  
  foreach ($styles as $handle => $style):
    # Register theme scripts
    wp_register_style($handle,$style['src'],$style['deps'],$style['ver'],$style['media']);
    # Enqueue theme scripts
    wp_enqueue_style($handle);
  endforeach;
}

## Add frontend styles
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . "\\frontend_styles" );
