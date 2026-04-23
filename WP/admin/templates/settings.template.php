<?php
  $settings = get_option('rhythmz_settings', []);
?>
<div class="wrap">
  <h1><?php _e('Settings', 'rhythmz'); ?></h1>
  <form method="post" action="">
    <?php wp_nonce_field('settings_action', 'settings_nonce'); ?>
    <table class="form-table">
      <tr>
        <th scope="row"><?php _e('Setting 1', 'rhythmz'); ?></th>
        <td>
          <input type="text" name="settings[setting_1]" value="<?php echo esc_attr($settings['setting_1'] ?? ''); ?>">
        </td>
      </tr>
      <tr>
        <th scope="row"><?php _e('Setting 2', 'rhythmz'); ?></th>
        <td>
          <input type="text" name="settings[setting_2]" value="<?php echo esc_attr($settings['setting_2'] ?? ''); ?>">
        </td>
      </tr>
    </table>
    <?php submit_button(); ?>
  </form>
</div>

<?php
