<?php
/**
 * Theme Name: Rhythmz
 * Theme Slug: rhythmz
 * Theme URI: https://example.com/rhythmz
 * Version: 2.0.0
 * Author: Exenreco Bell
 * Author URI: https://exereco.com
 * Text Domain: rhythmz
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @since version 0.0.1
 */

## Define Theme name space
namespace Rhythmz\Theme;

## Define absolute path or exit
\defined( 'ABSPATH' ) || exit;

## Add theme options
$optionsPath = get_template_directory() . "/WP/theme.options.php";
if( file_exists($optionsPath) ):
  require_once($optionsPath);
endif;

## Add theme medias ( Theme Images )
$mediasPath = get_template_directory() . "/WP/theme.media.php";
if( file_exists($mediasPath) ):
  require_once($mediasPath);
endif;

## Theme Global Variables
$THEME = get_option('rhythmz_theme_settings', (object) []);

## Theme Path
$THEME_PATH = $THEME->path ?? '';

## Add theme preloader
$preloaderPath = "$THEME_PATH/WP/theme.preloader.php";
if( file_exists($preloaderPath) ):
  require_once($preloaderPath);
endif;

## Add theme supports
$supportsPath = "$THEME_PATH/WP/theme.supports.php";
if( file_exists($supportsPath) ):
  require_once($supportsPath);
endif;

## Add theme block templates
$blockTemplatesPath = "$THEME_PATH/WP/block.templates.php";
if( file_exists($blockTemplatesPath) ):
  require_once($blockTemplatesPath);
endif;

## Enqueue editor styles
$editorStylesPath = "$THEME_PATH/WP/theme.editor.styles.php";
if( file_exists($editorStylesPath) ):
  require_once($editorStylesPath);
endif;

## Enqueue Frontend Styles
$frontendStylesPath = "$THEME_PATH/WP/theme.frontend.styles.php";
if( file_exists($frontendStylesPath) ):
  require_once($frontendStylesPath);
endif;

## Enqueue Frontend Scripts
$frontendScriptsPath = "$THEME_PATH/WP/theme.frontend.scripts.php";
if( file_exists($frontendScriptsPath) ):
  require_once($frontendScriptsPath);
endif;

## Add theme block patterns categories
$blockPatternsCategoriesPath = "$THEME_PATH/WP/block.patterns.categories.php";
if( file_exists($blockPatternsCategoriesPath) ):
  require_once($blockPatternsCategoriesPath);
endif;


######################### THEME FIXUPS #########################

## Add WooCommerce Fixup scripts
$wooCommerceFixupPath = "$THEME_PATH/WP/woocommerce.fixup.php";
if( file_exists($wooCommerceFixupPath) ):
  require_once($wooCommerceFixupPath);
endif;

## Add TEC Fixup scripts
$tecFixupPath = "$THEME_PATH/WP/tec.tribe.fixup.php";
if( file_exists($tecFixupPath) ):
  require_once($tecFixupPath);
endif;


######################### THEME ADMIN #########################

## Add theme Messages post types
$messagesPostTypePath = "$THEME_PATH/WP/admin/classes/forms.post.type.messages.php";
if( file_exists($messagesPostTypePath) ):
  require_once($messagesPostTypePath);
endif;

## Add theme Application post types
$applicationPostTypePath = "$THEME_PATH/WP/admin/classes/forms.post.type.application.php";
if( file_exists($applicationPostTypePath) ):
  require_once($applicationPostTypePath);
endif;

## Creates Default Admin Menu Page && Sub Menu Page
$adminMenuPath = "$THEME_PATH/WP/admin/classes/menu.page.php";
if( file_exists($adminMenuPath) ):
  require_once($adminMenuPath);
endif;

## Creates TEC Refund Admin Menu Page
$adminTecRefundPage = "$THEME_PATH/WP/admin/classes/menu.page.refund.php";
if( file_exists($adminTecRefundPage) ):
  require_once($adminTecRefundPage);
endif;

## Creates Settings Admin Menu Page
$adminSettingPagePath = "$THEME_PATH/WP/admin/classes/menu.page.settings.php";
if( file_exists($adminSettingPagePath) ):
  require_once($adminSettingPagePath);
endif;

######################### THEME ADMIN ENDS #########################
