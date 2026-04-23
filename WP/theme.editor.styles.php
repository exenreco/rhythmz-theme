<?php 

namespace Rhythmz\Theme\Editor\Styles;

function load_editor_styles() {
  if( ! function_exists('add_editor_style') ) return;
  ## Load editor stylesheet
  add_editor_style([
    'assets/css/theme/site.editor.css',
  ]);
}

add_action(
  'after_setup_theme',
  __NAMESPACE__ . '\\load_editor_styles'
);
