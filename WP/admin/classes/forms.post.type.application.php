<?php

namespace Rhythmz\Admin\Classes;

# Find master forms post type class
$masterClassPath = get_template_directory() . '/WP/admin/classes/forms.post.type.php';
if(file_exists($masterClassPath)):
  # when file found
  require_once $masterClassPath;
else:
  # file not found
  return;
endif;

use Rhythmz\Admin\Classes\FormsPostType;

class ApplicationPostType extends FormsPostType {
  public function __construct() {
    parent::__construct('job_application', [
      'labels' => [
        'name'           => 'Job Applications',
        'singular_name'  => 'Job Application',
        'menu_name'      => 'Applications',
        'all_items'      => 'All Applications',
        'edit_item'      => 'View Application',
        'view_item'      => 'View Application',
        'search_items'   => 'Search Applications',
        'not_found'      => 'No applications found',
      ],
      'args' => [
        'public'          => false,
        'show_ui'         => true,
        'menu_icon'       => 'dashicons-businessperson',
        'supports'        => ['title'],
        'show_in_menu'    => true,
        'capability_type' => 'post',
        'map_meta_cap'    => true,
        'capabilities'    => ['create_posts' => 'do_not_allow'],
        'has_archive'     => false,
        'menu_position'   => 2,
      ],
      'fields' => [
        'email',
        'phone',
        'message',
        'first_name',
        'last_name',
        'resume_url'
      ],
      'block' => [
        'script'          => [],
        'style'           => ['job-app-block-css'],
        'editor_style'    => ['job-app-block-css'],
        'editor_script'   => ['job-app-block-js'],
        'render_callback' => [$this, 'block_render'],
        'attributes'      => [
          'fields' => ['type' => 'object', 'default' => [
            'gap'             => "10px",
            'labels'          => true,
            'colors' => [
              'color'           => "#000000",
              'backgroundColor' => "#ffffff",
              'hoverColor'      => "#ffffff",
              'hoverBackground' => "#000000",
            ],
            'border' => [
              'top' => [
                'size' => '0.5px',
                'style' => 'solid',
                'color' => '#000000',
              ],
              'left' => [
                'size' => '0.5px',
                'style' => 'solid',
                'color' => '#000000',
              ],
              'right' => [
                'size' => '0.5px',
                'style' => 'solid',
                'color' => '#000000',
              ],
              'bottom' => [
                'size' => '0.5px',
                'style' => 'solid',
                'color' => '#000000',
              ],
            ],
            'padding' => [
              'top' => "2px",
              'left' => "2px",
              'right' => "2px",
              'bottom' => "2px"
            ],
            'borderRadius' => "5px",
          ]],
          'file' => ['type' => 'object', 'default' => [
            'type'            => "pdf|doc|docx",
            'label'           => "Upload Resume",
            'enabled'         => true,
            'required'        => true,
          ]],
          'email' => ['type' => 'object', 'default' => [
            'label'         => "Email Address",
            'placeholder'   => "Enter your email address",
          ]],
          'phone' => ['type' => 'object', 'default' => [
            'label'         => "Phone Number",
            'enabled'       => true,
            'required'      => true,
            'placeholder'   => "Enter your phone number",
          ]],
          'message' => ['type' => 'object', 'default' => [
            'label'         => "Message",
            'enabled'       => true,
            'required'      => true,
            'placeholder'   => "Enter your message",
          ]],
          'firstName' => ['type' => 'object', 'default' => [
            'label'         => "First Name",
            'enabled'       => true,
            'required'      => true,
            'placeholder'   => "Enter your first name",
          ]],
          'lastName' => ['type' => 'object', 'default' => [
            'label'         => "Last Name",
            'enabled'       => true,
            'required'      => true,
            'placeholder'   => "Enter your last name",
          ]],
          'submit' => ['type' => 'object', 'default' => [
            'text'            => "Submit Application",
            'colors'          => [
              'color'           => "#000000",
              'backgroundColor' => "#ffffff",
              'hoverColor'      => "#ffffff",
              'hoverBackground' => "#000000",
            ],
          ]],
        ]
      ],
      'domain' => 'rhythmz',
      'submissionType' => 'ajax',
    ]);
  }

  public function init() {
    parent::init();

    # Add columns to the admin list view
    add_filter("manage_{$this->post_type}_posts_columns", [$this, 'custom_columns']);
    add_action("manage_{$this->post_type}_posts_custom_column", [$this, 'custom_columns_content'], 10, 2);

    # Make email column sortable
    add_filter("manage_edit-{$this->post_type}_sortable_columns", [$this, 'sortable_columns']);
  }

  /**
   * Sortable Columns
   *
   * Make email column sortable
   *
   * @param mixed $columns
   *
   * @since version 1.0.0
   *
   * @return array
   */
  public function sortable_columns($columns) {
    $columns['email'] = 'email';
    return $columns;
  }

  /**
   * Custom Columns
   *
   * Add custom columns to the Job Application list view
   *
   * @param mixed $columns
   *
   * @since version 1.0.0
   *
   * @return array
   */
  public function custom_columns($columns) {
    // 1. Rename 'Title' to 'Applicant'
    $columns['title'] = 'Applicant';

    // 3. Add custom columns in order
    $columns['email'] = 'Email';
    $columns['phone'] = 'Phone';
    $columns['message'] = 'Message';
    $columns['resume'] = 'Resume';
    return $columns;
  }

  /**
   * Custom Columns Content
   *
   * Populate the custom columns with metadata
   *
   * @param mixed $column
   * @param mixed $post_id
   *
   * @since version 1.0.0
   *
   * @return void
   */
  public function custom_columns_content($column, $post_id) {
    switch ($column) {
      case 'email':
        $email = get_post_meta($post_id, '_email', true);
        if ($email) {
          echo '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
        } else {
          echo '—';
        }
        break;
      case 'phone':
        $phone = get_post_meta($post_id, '_phone', true);
        echo esc_html($phone ? $phone : '—');
        break;

      case 'message':
        $message = get_post_meta($post_id, '_message', true);
        // We trim the message so it doesn't break the table layout
        echo esc_html(wp_trim_words($message, 10, '...'));
        break;

      case 'resume':
        $url = get_post_meta($post_id, '_resume_url', true);
        if ($url) {
          echo '<a href="' . esc_url($url) . '" class="button button-small" target="_blank">Download</a>';
        } else {
          echo '<span style="color: #999;">No File</span>';
        }
        break;
    }
  }

  public function register_block_scripts() {
    $baseUri = get_template_directory_uri();

    # Register the Editor Script
    wp_register_script(
      'job-app-block-js',
      "$baseUri/assets/js/blocks/job.application.js",
      [
        'wp-blocks', 'wp-i18n', 'wp-primitives', 'wp-element', 'wp-editor',
        'wp-components', 'wp-block-editor',
      ],
      filemtime(get_template_directory() . '/assets/js/blocks/job.application.js'),
      true
    );

    # Register the Editor Style
    wp_register_style(
      'job-app-block-editor-css',
      "$baseUri/assets/css/blocks/job.application.css",
      [],
      false,
      'all'
    );

    # Register the Styles (Common for both frontend and editor)
    wp_register_style(
      'job-app-block-css',
      "$baseUri/assets/css/blocks/job.application.css",
      [],
      false,
      'all'
    );
  }

  public function register_editor_assets() {
    wp_enqueue_style('job-app-block-editor-css');
  }

  public function block_render($attributes) {
    // 1. Setup Defaults (Helper to prevent "undefined index" errors)
    $fields  = $attributes['fields'] ?? [];
    $file    = $attributes['file'] ?? [];
    $submit  = $attributes['submit'] ?? [];
    $fName   = $attributes['firstName'] ?? [];
    $lName   = $attributes['lastName'] ?? [];
    $email   = $attributes['email'] ?? [];
    $phone   = $attributes['phone'] ?? [];
    $msgAttr = $attributes['message'] ?? [];

    // 2. Generate Dynamic Styles for Inputs
    $input_style = \sprintf(
      "color: %s;
      background-color: %s;
      border-top: %s %s %s;
      border-left: %s %s %s;
      border-right: %s %s %s;
      border-bottom: %s %s %s;
      padding-top: %s;
      padding-left: %s;
      padding-right: %s;
      padding-bottom: %s;
      border-radius: %s;",
      esc_attr($fields['colors']['color'] ?? '#000000'),
      esc_attr($fields['colors']['backgroundColor'] ?? '#ffffff'),

      esc_attr($fields['border']['top']['size'] ?? '0.5px'),
      esc_attr($fields['border']['top']['style'] ?? 'solid'),
      esc_attr($fields['border']['top']['color'] ?? '#000000'),

      esc_attr($fields['border']['left']['size'] ?? '0.5px'),
      esc_attr($fields['border']['left']['style'] ?? 'solid'),
      esc_attr($fields['border']['left']['color'] ?? '#000000'),

      esc_attr($fields['border']['right']['size'] ?? '0.5px'),
      esc_attr($fields['border']['right']['style'] ?? 'solid'),
      esc_attr($fields['border']['right']['color'] ?? '#000000'),

      esc_attr($fields['border']['bottom']['size'] ?? '0.5px'),
      esc_attr($fields['border']['bottom']['style'] ?? 'solid'),
      esc_attr($fields['border']['bottom']['color'] ?? '#000000'),

      esc_attr($fields['padding']['top'] ?? '2px'),
      esc_attr($fields['padding']['left'] ?? '2px'),
      esc_attr($fields['padding']['right'] ?? '2px'),
      esc_attr($fields['padding']['bottom'] ?? '2px'),

      esc_attr($fields['borderRadius'] ?? '5px')
    );

    // 3. Generate Dynamic Styles for Submit Button
    $button_style = \sprintf(
      "color: %s;
      background-color: %s;
      border-top: %s %s %s;
      border-left: %s %s %s;
      border-right: %s %s %s;
      border-bottom: %s %s %s;
      border-radius: %s;
      cursor: pointer;",
      esc_attr($submit['color'] ?? '#000000'),
      esc_attr($submit['backgroundColor'] ?? '#ffffff'),

      esc_attr($fields['border']['top']['size'] ?? '0.5px'),
      esc_attr($fields['border']['top']['style'] ?? 'solid'),
      esc_attr($fields['border']['top']['color'] ?? '#000000'),

      esc_attr($fields['border']['left']['size'] ?? '0.5px'),
      esc_attr($fields['border']['left']['style'] ?? 'solid'),
      esc_attr($fields['border']['left']['color'] ?? '#000000'),

      esc_attr($fields['border']['right']['size'] ?? '0.5px'),
      esc_attr($fields['border']['right']['style'] ?? 'solid'),
      esc_attr($fields['border']['right']['color'] ?? '#000000'),

      esc_attr($fields['border']['bottom']['size'] ?? '0.5px'),
      esc_attr($fields['border']['bottom']['style'] ?? 'solid'),
      esc_attr($fields['border']['bottom']['color'] ?? '#000000'),

      esc_attr($fields['borderRadius'] ?? '5px')
    );
    $button_style_hover = \sprintf(
      'color: %s; background-color: %s;',
      esc_attr($submit['hoverColor'] ?? '#ffffff'),
      esc_attr($submit['hoverBackground'] ?? 'rgba(161, 65, 65, 0.48)'),
    );

    ob_start();

    // Success Message
    /*if (isset($_GET['submission']) && $_GET['submission'] == 'success') {
      echo '<p style="color: green; font-weight: bold; padding: 15px; border: 1px solid green; margin-bottom: 20px;">' . esc_html($attributes['successMsg']) . '</p>';
    }

    // Error Message
    if (isset($_GET['submission']) && $_GET['submission'] == 'error') {
      echo '<p style="color: red; font-weight: bold; padding: 15px; border: 1px solid red; margin-bottom: 20px;">' . esc_html($attributes['errorMsg']) . '</p>';
    }*/
    ?>
    <style type="text/css" rel="stylesheet">
      .application-form input:not([type="file"]),
      .application-form textarea {
        box-sizing: border-box;
        <?php echo $input_style; ?>
      }
      .application-form input[type=file]::file-selector-button,
      .application-form input[type="submit"],
      .application-form button {
        cursor: pointer;
        <?php echo $button_style; ?>
      }
      .application-form input[type=file]::file-selector-button:hover,
      .application-form input[type="submit"]:hover,
      .application-form button:hover {
        background-color: #81ecec;
        <?php echo $button_style_hover; ?>
      }
    </style>

    <form
      action=""
      method="POST"
      enctype="multipart/form-data"
      class="job-app-custom-form application-form"
    >
      <?php
        wp_nonce_field('job_app_nonce_action', 'job_app_nonce_field');

        // Helper to render a field row
        $render_field = function($name, $attr, $type = 'text') use ($fields) {
          $show_labels = ($fields['labels'] && $fields['labels'] === true) ? true : false;
          $required = ($attr['required'] && $attr['required'] === true) ? 'required' : '';

          if ($show_labels) {
            $required_html = ($required ? ' *' : '');
            $label_text = $attr['label'] && ! empty($attr['label']) ? esc_html($attr['label']) : '';
            echo "<label for='$name' class='form-label'>
              <span class='required'>$required_html</span>
              <span class='label_text'>$label_text</span>
            </label>";
          }

          if ($type === 'textarea') {
            $placeholder = esc_attr($attr['placeholder'] ?? '');
            echo "<textarea id='$name' name='$name'
              rows='4' placeholder='$placeholder' $required></textarea>";
          } else {
            $placeholder = esc_attr($attr['placeholder'] ?? '');
            echo "<input id='$name' name='$name'
              type='$type'
              placeholder='$placeholder'
              $required
            >";
          }
        };
      ?>

      <!--Name Fields-->
      <?php
        $fname = isset($fName['enabled']) && $fName['enabled'] === true ? true : false;
        $lname = isset($lName['enabled']) && $lName['enabled'] === true ? true : false;
      ?>
      <div class="<?php echo ($fname && $lname) ? "block-row" : "block-column"; ?>">
        <?php if($fname === true) : ?>
        <div class="block-column">
          <?php $render_field('fname', $fName); ?>
        </div>
        <?php endif; ?>

        <?php if($lname === true) : ?>
        <div class="block-column">
          <?php $render_field('lname', $lName); ?>
        </div>
        <?php endif; ?>
      </div>

      <!--Phone && Email Fields-->
      <?php
        $_phone = isset($phone['enabled']) && $phone['enabled'] === true ? true : false;
      ?>
      <div class="<?php echo ($_phone === true) ? "block-row" : "block-column"; ?>">
        <div class="block-column">
          <?php $render_field('email', [...$email, 'required' => true], 'email'); ?>
        </div>

        <?php if($_phone === true) : ?>
        <div class="block-column">
          <?php $render_field('phone', $phone, 'tel'); ?>
        </div>
        <?php endif; ?>

      </div>

      <!--Message Field-->
      <?php if( $msgAttr['enabled'] &&  $msgAttr['enabled'] === true) : ?>
      <div class="block-column">
        <?php $render_field('message', $msgAttr, 'textarea'); ?>
      </div>
      <?php endif; ?>

      <!--File Upload Field-->
      <?php if ($file['enabled'] &&  $file['enabled'] === true) : ?>
        <div class="block-column">
          <div class="block-column">
            <?php
              $name = 'resume';
              $show_labels = ($fields['labels'] && $fields['labels'] === true) ? true : false;
              $required = ($file['required'] && $file['required'] === true) ? 'required' : '';

              if ($show_labels) {
                $required_html = ($required ? ' *' : '');
                $label_text = $file['label'] && ! empty($file['label']) ? esc_html($file['label']) : '';
                echo "<label for='$name' class='form-label'>
                  <span class='required'>$required_html</span>
                  <span class='label_text'>$label_text</span>
                </label>";
              }
            ?>
            <input
              id="<?php echo $name; ?>"
              type="file"
              name="<?php echo $name; ?>"
              class="file-input"
              accept="<?php echo esc_attr(str_replace('|', ',', $file['type'] ?? '.pdf,.doc,.docx')); ?>"
              <?php echo ($file['required'] ?? true) ? 'required' : ''; ?>
            >
          </div>
          <div class="progress-container block-row">
            <div class="progress-bar"></div>
            <div class="progress-status"></div>
            <div class="progress-total"></div>
          </div>
        </div>
      <?php endif; ?>
      <div class="block-row has-submit">
        <button type="submit" name="job_app_submit">
          <?php echo esc_html($submit['text'] ?? 'Submit Application'); ?>
        </button>
      </div>
    </form>

    <?php
    return ob_get_clean();
  }

  public function ajax_scripts() {
    $baseUri = get_template_directory_uri();
    # Enqueue the Validation Script
    wp_enqueue_script(
      'job-app-block-validation',
      "$baseUri/assets/js/blocks/job.application.validation.js",
      [],
      filemtime(get_template_directory() . '/assets/js/blocks/job.application.validation.js'),
      true
    );

    wp_localize_script('job-app-block-validation', 'jobAppConfig', [
      'ajax_url' => admin_url('admin-ajax.php'),
      'nonce'    => wp_create_nonce('job_app_nonce_action'),
      'post_type' => $this->post_type
    ]);
  }

  public function on_ajax_submission() {
    // Verify Security
    if ( ! check_ajax_referer( 'job_app_nonce_action', 'security', false ) ) {
      wp_send_json_error( [ 'message' => 'Security check failed. Please refresh.' ] );
    }

    require_once(ABSPATH . 'wp-admin/includes/image.php');
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    require_once(ABSPATH . 'wp-admin/includes/media.php');

    $fname   = isset($_POST['fname'])   ? sanitize_text_field($_POST['fname']) : '';
    $lname   = isset($_POST['lname'])   ? sanitize_text_field($_POST['lname']) : '';
    $email   = isset($_POST['email'])   ? sanitize_email($_POST['email']) : '';
    $phone   = isset($_POST['phone'])   ? sanitize_text_field($_POST['phone']) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field($_POST['message']) : '';

    $post_id = wp_insert_post(array(
      'post_title'  => $fname . " " . $lname . " - " . date('M j, Y @ g:i a'),
      'post_type'   => $this->post_type,
      'post_status' => 'pending'
    ));

    if (is_wp_error($post_id)) {
      wp_send_json_error(['message' => $post_id->get_error_message()]);
    }

    update_post_meta($post_id, '_first_name', $fname);
    update_post_meta($post_id, '_last_name', $lname);
    update_post_meta($post_id, '_email', $email);
    update_post_meta($post_id, '_phone', $phone);
    update_post_meta($post_id, '_message', $message);

    $resume_url = '';
    if (!empty($_FILES['resume']['name'])) {
      $attachment_id = media_handle_upload('resume', $post_id);
      if (!is_wp_error($attachment_id)) {
        $resume_url = wp_get_attachment_url($attachment_id);
        update_post_meta($post_id, '_resume_url', $resume_url);
      }
    }

    // 5. Email Logic (Keep your wp_mail logic here)
    $to = get_option('admin_email'); // Sends to the site admin email
    $subject = "New Job Application: $fname $lname";

    // Construct the email body
    $email_body = "You have received a new job application.\n\n";
    $email_body .= "Name: $fname $lname\n";
    $email_body .= "Email: $email\n";
    $email_body .= "Phone: $phone\n";
    $email_body .= "Message:\n$message\n\n";

    if ($resume_url) {
      $email_body .= "Resume Link: $resume_url\n";
    }

    $email_body .= "\nView in WordPress Dashboard: " . admin_url("post.php?post=$post_id&action=edit");

    $headers = [
      'Content-Type: text/plain; charset=UTF-8',
      "Reply-To: $fname $lname < $email >"
    ];

    wp_mail($to, $subject, $email_body, $headers);

    // 6. SUCCESS RESPONSE
    // wp_send_json_success automatically calls wp_die(), preventing the "0" error.
    wp_send_json_success(['message' => 'Application submitted successfully!']);
  }

  /**
   * On block submission
   *
   * Handles the submission of the job application form
   *
   * @return void
   */
  /*public function on_block_submission() {
    if (!isset($_POST['job_app_submit'])) return;
    if (!isset($_POST['job_app_nonce_field']) || !wp_verify_nonce($_POST['job_app_nonce_field'], 'job_app_nonce_action')) return;

    require_once(ABSPATH . 'wp-admin/includes/image.php');
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    require_once(ABSPATH . 'wp-admin/includes/media.php');

    $fname   = sanitize_text_field($_POST['fname']);
    $lname   = sanitize_text_field($_POST['lname']);
    $email   = sanitize_email($_POST['email']);
    $phone   = sanitize_text_field($_POST['phone']);
    $message = sanitize_textarea_field($_POST['message']);

    $post_id = wp_insert_post(array(
      'post_title'  => $fname . " " . $lname . " - " . date('M j, Y @ g:i a'),
      'post_type'   => $this->post_type,
      'post_status' => 'pending'
    ));

    if ($post_id) {
      update_post_meta($post_id, '_first_name', $fname);
      update_post_meta($post_id, '_last_name', $lname);
      update_post_meta($post_id, '_email', $email);
      update_post_meta($post_id, '_phone', $phone);
      update_post_meta($post_id, '_message', $message);

      $resume_url = '';
      if (!empty($_FILES['resume']['name'])) {
        $attachment_id = media_handle_upload('resume', $post_id);
        if (!is_wp_error($attachment_id)) {
          $resume_url = wp_get_attachment_url($attachment_id);
          update_post_meta($post_id, '_resume_url', $resume_url);
        }
      }

      // --- START EMAIL NOTIFICATION ---
      $to = get_option('admin_email'); // Sends to the site admin email
      $subject = "New Job Application: $fname $lname";

      // Construct the email body
      $email_body = "You have received a new job application.\n\n";
      $email_body .= "Name: $fname $lname\n";
      $email_body .= "Email: $email\n";
      $email_body .= "Phone: $phone\n";
      $email_body .= "Message:\n$message\n\n";

      if ($resume_url) {
        $email_body .= "Resume Link: $resume_url\n";
      }

      $email_body .= "\nView in WordPress Dashboard: " . admin_url("post.php?post=$post_id&action=edit");

      $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        "Reply-To: $fname $lname < $email >"
      ];

      wp_mail($to, $subject, $email_body, $headers);
      // --- END EMAIL NOTIFICATION ---

      // Redirect to avoid form resubmission on refresh
      wp_redirect(add_query_arg('submission', 'success', $_SERVER['REQUEST_URI']));
      exit;
    }

  }*/
}

$ApplicationSys = new ApplicationPostType();
