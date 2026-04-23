<?php

namespace Rhythmz\Theme\Options;

const SETTINGS_KEY = 'rhythmz_theme_settings';

/**
 * Get Active Theme JSON Name
 * 
 * A function that gets the active theme json name
 * 
 * @since version 1.0.0-alpha
 * 
 * @return string
 */
function get_active_json() {
  // Grab all the active user settings from the FSE engine
  $settings = wp_get_global_settings();
  $variant = isset($settings['custom']['variant']) && ! empty( $settings['custom']['variant'] )
    ? $settings['custom']['variant']
    : 'default';

  // Check if our custom variation name exists; if not, assume the 'default' is active
  $active_variation = ( \gettype($variant) === 'string' )
    ? strtolower($variant)
    : 'default';

  return $active_variation;
}

## Theme settings options
add_action('after_switch_theme', function () {
  $theme = wp_get_theme();

  $settings = [
    'uri'         => get_template_directory_uri(),
    'path'        => get_template_directory(),
    'mode'        => 'prod',
    'name'        => $theme->get('Name'),
    'domain'      => $theme->get('TextDomain'),
    'version'     => $theme->get('Version'),
    'preloader'   => false,
    'activeJson'  => get_active_json(),
  ];

  // Set autoload to 'yes' (true) because these are global theme constants
  update_option(SETTINGS_KEY, (object) $settings, 'yes');
});

## Update active json on save post wp_global_styles
add_action('save_post_wp_global_styles', function ($post_id) {
  // Only run if this isn't an autosave
  if (\defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

  // Fetch existing settings instead of relying on a global variable
  $settings = get_option(SETTINGS_KEY);

  if ($settings) {
    $settings = (object) $settings; // Ensure it's an object
    $settings->activeJson = get_active_json();
    update_option(SETTINGS_KEY, $settings);
  }
}, 10, 1);
