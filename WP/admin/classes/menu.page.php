<?php
namespace Rhythmz\Theme\Admin\Classes;

# define absolute path or exit
\defined( 'ABSPATH' ) || exit;

/**
 * Menu Page
 *
 * This class is used to register custom admin pages for the theme
 * 
 * @param array $menu_pages - Array of menu pages to register
 * 
 * @param array $submenu_pages - Array of submenu pages to register
 * 
 * @package WordPress
 * 
 * @subpackage Menu Page
 * 
 * @since version 1.0.0
 */
class MenuPage {
  protected array $menu_pages = [];

  protected array $submenu_pages = [];

  public function __construct(array $menu_pages = [], array $submenu_pages = []) {
    $this->menu_pages = $menu_pages;
    $this->submenu_pages = $submenu_pages;

    // Register EVERYTHING in one single hook call
    add_action('admin_menu', [$this, 'initAdminMenus'], 30);
    add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
  }

  public function initAdminMenus() {
    // Register Menu Pages
    foreach ($this->menu_pages as $slug => $config) {
      if ($slug === 'default') continue;
      $this->addMenuPage($config);
    }

    // Register Submenu Pages
    foreach ($this->submenu_pages as $slug => $config) {
      if ($slug === 'default') continue;
      $this->addSubmenuPage($config);
    }
  }
  public function enqueueAssets($hook) {
    if (strpos($hook, 'rhythmz_theme') === false) return;
    wp_enqueue_script(
      'tailwind',
      'https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4',
      [],
      false,
      false
    );
    wp_enqueue_script(
      'rhythmz-menu-page-admin',
      get_theme_file_uri('/assets/js/admin/menu-page.js'),
      ['tailwind'],
      '1.0.0',
      false
    );
  }

  private function addMenuPage(array $config) {
    $defaults = [
      'page_title' => 'Undefined Page Title',
      'menu_title' => 'Undefined Menu Title',
      'capability' => 'manage_options',
      'menu_slug'  => 'undefined',
      'callback'   => [$this, 'menuPageContent'],
      'icon_url'   => 'dashicons-admin-generic',
      'position'   => null,
    ];

    $args = wp_parse_args($config, $defaults);

    // Map string callback to class method if it exists
    if (\is_string($args['callback']) && method_exists($this, $args['callback'])) {
      $args['callback'] = [$this, $args['callback']];
    }

    add_menu_page(
      $args['page_title'],
      $args['menu_title'],
      $args['capability'],
      $args['menu_slug'],
      $args['callback'],
      $args['icon_url'],
      $args['position']
    );
  }

  private function addSubmenuPage(array $config) {
    $defaults = [
      'parent_slug' => 'undefined_slug',
      'page_title'  => 'Undefined Page Title',
      'menu_title'  => 'Undefined Menu Title',
      'capability'  => 'manage_options',
      'menu_slug'   => 'undefined',
      'callback'    => [$this, 'submenuPageContent'],
      'position'    => null,
    ];

    $args = wp_parse_args($config, $defaults);

    if (\is_string($args['callback']) && method_exists($this, $args['callback'])) {
      $args['callback'] = [$this, $args['callback']];
    }

    add_submenu_page(
      $args['parent_slug'],
      $args['page_title'],
      $args['menu_title'],
      $args['capability'],
      $args['menu_slug'],
      $args['callback'],
      $args['position']
    );
  }

  public function menuPageContent() { echo "Menu Page Content"; }
  public function submenuPageContent() { 
    //require_once get_template_directory() . '/WP/admin/templates/dashboard.php';
  }
}

function mainAdminPage() {
  global $THEME;

  if( ! isset($THEME->domain) || empty($THEME->domain) ) return;

  $ThemeAdmin = new MenuPage([
    [
      'page_title' => __('Rhythmz Theme', $THEME->domain),
      'menu_title' => __('Rhythmz', $THEME->domain),
      'capability' => 'manage_options',
      'menu_slug'  => 'rhythmz_theme',
      'callback'   => 'submenuPageContent',
      'icon_url'   => 'dashicons-admin-plugins',
      'position'   => 2,
    ]
  ], [ 
    [ // can add more submenu pages
      'parent_slug' => 'rhythmz_theme',
      'page_title'  => __('Rhythmz Theme', $THEME->domain),
      'menu_title'  => __('Welcome', $THEME->domain),
      'capability'  => 'manage_options',
      'menu_slug'   => 'rhythmz_theme',
      'callback'    => 'submenuPageContent',
      'position'    => 1,
    ],
    // Can add more admin pages here
  ]);
}

add_action('init', __NAMESPACE__ . '\\mainAdminPage');
