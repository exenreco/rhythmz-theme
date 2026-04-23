<?php

namespace Rhythmz\Theme\Supports;

if( ! function_exists('\add_theme_support') ):
  return;
endif;

function theme_supports() {

  add_theme_support('custom-logo');

	add_theme_support('post-thumbnails');

  ## Add support for block styles
  add_theme_support( 'wp-block-styles' );

  ## Add support for full and wide align images
  add_theme_support( 'align-wide' );

  ## Add support for responsive embeds
  add_theme_support( 'responsive-embeds' );

  ## Add support for editor styles
  add_theme_support( 'editor-styles' );

  ## Add support for custom line heights and units
  add_theme_support( 'custom-line-height' );
  add_theme_support( 'custom-units' );

  ## Add support for custom spacing
  add_theme_support( 'custom-spacing' );

  ## Add support for custom gradients
  add_theme_support( 'custom-gradient' );

  ## Add support for editor color palette
  add_theme_support( 'editor-color-palette');

  /*// Add support for custom color palette (optional)
  add_theme_support( 'editor-color-palette', [
    [ 'name' => __( 'Primary', 'rhythmz' ), 'slug' => 'primary', 'color' => '#0073aa' ],
    [ 'name' => __( 'Secondary', 'rhythmz' ), 'slug' => 'secondary', 'color' => '#005177' ],
  ]);
  // Add support for custom font sizes
  add_theme_support( 'custom-font-sizes', [
    [ 'name' => __( 'Small', 'rhythmz' ), 'size' => 12, 'slug' => 'small' ],
    [ 'name' => __( 'Medium', 'rhythmz' ), 'size' => 16, 'slug' => 'medium' ],
    [ 'name' => __( 'Large', 'rhythmz' ), 'size' => 24, 'slug' => 'large' ],
  ]);

  // Add support for custom line heights
  add_theme_support( 'custom-line-heights', [
    [ 'name' => __( 'Short', 'rhythmz' ), 'size' => 1.2, 'slug' => 'short' ],
    [ 'name' => __( 'Normal', 'rhythmz' ), 'size' => 1.5, 'slug' => 'normal' ],
    [ 'name' => __( 'Tall', 'rhythmz' ), 'size' => 2, 'slug' => 'tall' ],
  ]);

  // Add support for custom spacing
  add_theme_support( 'custom-spacing', [
    [ 'name' => __( 'Small', 'rhythmz' ), 'size' => 8, 'slug' => 'small' ],
    [ 'name' => __( 'Medium', 'rhythmz' ), 'size' => 16, 'slug' => 'medium' ],
    [ 'name' => __( 'Large', 'rhythmz' ), 'size' => 32, 'slug' => 'large' ],
  ]);

  // Add support for custom gradients
  add_theme_support( 'custom-gradients', [
    [ 'name' => __( 'Red to Yellow', 'rhythmz' ), 'gradient' => 'linear-gradient(45deg, #ff0000, #ffff00)', 'slug' => 'red-to-yellow' ],
    [ 'name' => __( 'Blue to Green', 'rhythmz' ), 'gradient' => 'linear-gradient(45deg, #0000ff, #00ff00)', 'slug' => 'blue-to-green' ],
  ]);*/
}

add_action( 'after_setup_theme', __NAMESPACE__ . '\\theme_supports' );
