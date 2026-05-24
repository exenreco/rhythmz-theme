<?php

# Fixups forThe Events Calendar

add_action('admin_enqueue_scripts', function() {
  $screen = get_current_screen();

  if ( ! $screen ) {
    return;
  }

  // Only load on The Events Calendar editor screens
  if ( $screen->post_type === 'tribe_events' ) {
    wp_enqueue_style(
      'tec-admin-fixup',
      get_template_directory_uri() . '/assets/css/admin/tec.fixup.css',
      array(),
      '1.0.0'
    );
  }
});
