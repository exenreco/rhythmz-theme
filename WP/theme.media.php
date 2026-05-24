<?php

namespace Rhythmz\Theme\Media;

/**
 * Add a single media file from the theme into the WP Media Library
 */
function add_theme_media(string $mod_name, string $relative_path): void
{
  $source_path = get_template_directory() . '/assets/img/' . $relative_path;

  // Ensure file exists
  if (!file_exists($source_path)) {
    return;
  }

  $upload_dir = wp_upload_dir();
  $filename   = basename($relative_path);
  $target_dir = $upload_dir['path'];

  // Ensure upload directory exists
  if (!wp_mkdir_p($target_dir)) {
    return;
  }

  $target_file = trailingslashit($target_dir) . $filename;
  $target_url  = trailingslashit($upload_dir['url']) . $filename;

  // Prevent duplicates using URL → attachment ID
  $existing_id = attachment_url_to_postid($target_url);
  if ($existing_id) {
    set_theme_mod($mod_name, $existing_id);
    return;
  }

  // Copy file instead of loading into memory
  if (!copy($source_path, $target_file)) {
    return;
  }

  // Get file type
  $filetype = wp_check_filetype($filename, null);
  if (empty($filetype['type'])) {
    return;
  }

  // Prepare attachment
  $attachment = array(
    'post_mime_type' => $filetype['type'],
    'post_title'     => sanitize_file_name($filename),
    'post_content'   => '',
    'post_status'    => 'inherit',
  );

  // Insert attachment
  $attach_id = wp_insert_attachment($attachment, $target_file);

  if (is_wp_error($attach_id)) {
    return;
  }

  // Load required WP functions only if needed
  if (!function_exists('wp_generate_attachment_metadata')) {
    require_once ABSPATH . 'wp-admin/includes/image.php';
  }

  // Generate metadata
  $metadata = wp_generate_attachment_metadata($attach_id, $target_file);
  wp_update_attachment_metadata($attach_id, $metadata);

  // Assign to theme mod (logo, etc.)
  set_theme_mod($mod_name, $attach_id);
}


/**
 * Register all theme media on activation
 */
function register_theme_media(): void
{
  $media = array(
    'logo'         => 'logo.png',
    '404-gif'      => '404.gif',
    'hero-image'   => 'patterns/maze-black-pattern.png',
    //'footer-image' => 'footer.png',
  );

  foreach ($media as $mod_name => $path) {
    add_theme_media($mod_name, $path);
  }
}


// Run once on theme activation
add_action('after_switch_theme', __NAMESPACE__ . '\\register_theme_media');
