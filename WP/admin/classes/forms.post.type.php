<?php

namespace Rhythmz\Admin\Classes;

class FormsPostType {
  protected array $configs;

  protected string $post_type;

  protected array $post_type_fields;

  protected array $post_type_args;

  protected array $post_type_labels;

  protected array $block_configs;

  protected string $submission_type;

  /**
   * Constructor
   *
   * @param string $post_type The post type slug
   * @param array $configs The configuration array {
   *  'labels' => array, ## post type labels
   *  'args' => array, ## post type arguments
   *  'fields' => array, ## post type fields
   *  'block' => array, ## block arguments
   *  'domain' => string ## block domain
   *  'submissionType' => string ## block submission type (ajax or page)
   * }
   */
  public function __construct(string $post_type = '', array $configs = []) {
    $this->post_type = $post_type;
    $this->configs = $configs;

    $this->parse_configs();
    $this->init();
  }

  private function parse_configs() {
    // Use null coalescing and is_array for cleaner logic
    $labels = $this->configs['labels'] ?? [];
    if (\is_array($labels)) {
      $this->post_type_labels = \array_merge([
        'name'           => 'Job Applications',
        'singular_name'  => 'Job Application',
        'menu_name'      => 'Applications',
        'all_items'      => 'All Applications',
        'edit_item'      => 'View Application',
        'view_item'      => 'View Application',
        'search_items'   => 'Search Applications',
        'not_found'      => 'No applications found',
      ], $labels);
    }

    $args = $this->configs['args'] ?? [];
    if (\is_array($args)) {
      $this->post_type_args = \array_merge([
        'labels'          => $this->post_type_labels,
        'public'          => false,
        'show_ui'         => true,
        'menu_icon'       => 'dashicons-businessperson',
        'supports'        => ['title'],
        'show_in_menu'    => true,
        'capability_type' => 'post',
        'map_meta_cap'    => true,
        'capabilities'    => ['create_posts' => 'do_not_allow'],
      ], $args);
    }

    $this->post_type_fields = \array_merge(
      ['email', 'message', 'first_name', 'last_name'],
      $this->configs['fields'] ?? []
    );

    $this->submission_type = $this->configs['submissionType'] ?? 'page';
  }

  public function init() {
    ## registers the new post type
    add_action('init', [$this, 'register_post_type_blocks']);

    ## editor styles
    if( function_exists('is_admin') && is_admin() ) {
      add_action('enqueue_block_editor_assets', [$this, 'register_editor_assets']);
    }

    ## mark as read when opened
    add_action('admin_init', [$this, 'on_new_post_open']);
    ## mark as read when opened
    add_action('admin_menu', [$this, 'on_new_post_inserted']);
    ## add meta box
    add_action('add_meta_boxes', [$this, 'add_post_type_meta_box']);

    if($this->submission_type === 'ajax') {
      ## AJAX hooks for form submission
      ## DYNAMIC HOOK NAME: unique to this post type
      $action = "submit_{$this->post_type}";
      add_action("wp_ajax_{$action}", [$this, 'on_ajax_submission']);
      add_action("wp_ajax_nopriv_{$action}", [$this, 'on_ajax_submission']);
      add_action('wp_enqueue_scripts', [$this, 'ajax_scripts']);
    } else {
      ## on page submission
      add_action('template_redirect', [$this, 'on_page_submission']);
    }

    ## Modify the default query to include 'publish' and 'pending' together,
    ## but allow 'trash' to be viewed separately.
    add_filter('request', [$this, 'modify_admin_query']);
  }

  # Modify the default query to include 'publish' and 'pending' together,
  # but allow 'trash' to be viewed separately.
  public function modify_admin_query($vars) {
    global $pagenow;
    if (is_admin() && $pagenow === 'edit.php' && ($vars['post_type'] ?? '') === $this->post_type) {
      if (!isset($_GET['post_status'])) {
        $vars['post_status'] = ['pending', 'publish'];
      }
    }
    return $vars;
  }

  /**
   * Meta Box Callback
   *
   * @return void
   */
  public function meta_box_callback($post) {
   // Efficiency: get_post_custom is faster if you are pulling MANY fields at once,
    // but get_post_meta is fine as WP caches it.
    foreach ($this->post_type_fields as $field) {
      $value = get_post_meta($post->ID, "_$field", true);
      if (!$value) continue; // Don't render empty fields

      \printf(
        '<p><strong>%s:</strong> %s</p>',
        esc_html(ucwords(str_replace('_', ' ', $field))),
        esc_html($value)
      );
    }
  }

  /**
   * Post Type Meta Box Callback
   *
   * @since version 1.0.0
   *
   * @return void
   */
  public function add_post_type_meta_box() {
    $menu_name = $this->post_type_args['labels']['menu_name'];

    add_meta_box(
      "{$this->post_type}_meta_data",
      isset($menu_name) && !empty($menu_name) ? $menu_name : 'Details',
      [$this, 'meta_box_callback'],
      $this->post_type,
      'normal',
      'high'
    );
  }

  /**
   * On new post inserted
   *
   * Adds a notification badge to the "Applications" menu item
   *
   * @since version 1.0.0
   *
   * @return void
   */
  public function on_new_post_inserted() {
    global $menu;
    $counts = wp_count_posts($this->post_type);
    $pending_count = isset($counts->pending) ? (int) $counts->pending : 0;

    if ( $pending_count > 0 ) {
      foreach ( $menu as $key => $value ) {
        if ( $value[2] === "edit.php?post_type=$this->post_type" ) {
          $menu[$key][0] .= " <span class='update-plugins count-$pending_count'><span class='plugin-count'>" . number_format_i18n($pending_count) . "</span></span>";
          break;
        }
      }
    }
  }

  /**
   * On new post open
   *
   * Mark application as read (Published) when viewed by an admin
   *
   * @since version 1.0.0
   *
   * @return void
   */
  public function on_new_post_open() {
    if ( ! is_admin() ) return;

    # Check if we are on the post editing page (post.php)
    global $pagenow;
    if ( $pagenow !== 'post.php' ) return;

    # Get the Post ID from the URL
    $post_id = isset( $_GET['post'] ) ? intval( $_GET['post'] ) : 0;
    if ( ! $post_id ) return;

    # Get the post object and check details
    $post = get_post( $post_id );

    if ( $post && $post->post_type === $this->post_type && $post->post_status === 'pending' ) {
      # Update status to 'publish' (which counts as 'read')
      wp_update_post([
        'ID'          => $post_id,
        'post_status' => 'publish',
      ]);

      # Optional: Force a count refresh for this request
      wp_cache_delete( "posts-{$post->post_type}", 'counts' );
    }
  }

  public function register_block_scripts() {
    ## registers the block scripts here
  }

  public function register_editor_assets() {
    ## registers editor assets here
  }

  public function register_post_type_blocks() {
    ## register the post type
    register_post_type($this->post_type, $this->post_type_args);

    ## register block scripts
    $this->register_block_scripts();
    ## Block registration logic
    $domain = $this->configs['domain'] ?? 'custom'; // Avoid globals

    $block_args = array_merge(
      ['render_callback' => [$this, 'block_render']],
      $this->configs['block'] ?? []
    );

    register_block_type("$domain/" . str_replace('_', '-', $this->post_type), $block_args);
  }
  public function block_render($attributes) {
    ## renders post type block here
  }

  public function on_page_submission() {
    ## handles post type submission via php page
  }

  public function ajax_scripts() {
    ## handles post type ajax scripts
  }
  public function on_ajax_submission() {
    ## handles post type submission via ajax
    wp_send_json_error(['message' => 'Parent handler called. Override this in Child class.']);
  }
}
