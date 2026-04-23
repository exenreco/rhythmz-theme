<?php

/**
 * Settings Admin
 *
 * @link https://rhythmz-lounge.com
 *
 * @package WordPress
 *
 * @subpackage Rhythmz
 *
 * @since version 0.0.1
 */

namespace Rhythmz\Theme\Admin\Classes;

\defined('ABSPATH') || exit;

if( ! class_exists(__NAMESPACE__ . '\\MenuPage') ) return;

use \Rhythmz\Theme\Admin\Classes\MenuPage;

Class Settings extends MenuPage {
  public function __construct() {
    parent::__construct([], [
      'settings' => [
        'parent_slug' => 'rhythmz_theme',
        'page_title'  => __('Settings', 'rhythmz'),
        'menu_title'  => __('Settings', 'rhythmz'),
        'capability'  => 'manage_options',
        'menu_slug'   => 'settings',
        'callback'    => 'settingsPageContent',
      ]
    ]);

    add_action('admin_init', [$this, 'handleSettingsForm']);
    add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
  }

  public function enqueueAssets($hook) {
    if (strpos($hook, 'settings') === false) return;
    global $THEME;

    if(! isset($THEME->uri) || empty($THEME->uri) ) return;

    wp_enqueue_script(
      'tailwind',
      'https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4',
      [],
      false,
      false
    );

    wp_enqueue_script(
      'rhythmz-settings-admin',
      "$THEME->uri/assets/js/admin/settings.js",
      ['tailwind'],
      '1.0.0',
      false
    );
  }

  public function settingsPageContent() {
    //require_once get_template_directory() . '/WP/admin/templates/settings.template.php';

      $settings = get_option('rhythmz_theme_settings' , (object) []);
      var_dump($settings);
    ?>
    <div class="min-h-screen bg-[#020617] text-slate-200 font-sans p-4 md:p-8 selection:bg-cyan-500/30">
      <!-- Background Decorative Elements -->
      <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-cyan-500/10 blur-[120px] rounded-full"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-purple-500/10 blur-[120px] rounded-full"></div>
      </div>

      <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-8 relative z-10">
        
        <!-- Sidebar Navigation -->
        <aside class="space-y-6">
          <div class="flex items-center gap-3 px-2 mb-8">
            <div class="w-8 h-8 bg-cyan-500 rounded-sm rotate-45 flex items-center justify-center shadow-[0_0_20px_rgba(6,182,212,0.5)]">
              <div class="w-4 h-4 bg-[#020617] rounded-sm"></div>
            </div>
            <h1 class="text-ms font-bold tracking-widest uppercase">
              Rhythmz
              <small class="text-cyan-500 text-xs">
                <?php echo _e("Settings $settings->version", 'rhythmz'); ?>
              </small>
            </h1>
          </div>

          <nav class="space-y-1">
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-cyan-500/10 border border-cyan-500/50 text-cyan-400 group transition-all">
              <span class="w-2 h-2 rounded-full bg-cyan-400 shadow-[0_0_8px_rgba(34,211,238,0.8)]"></span>
              <span class="text-sm font-semibold tracking-wide uppercase">Core Profile</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/5 border border-transparent hover:border-white/10 transition-all group">
              <span class="w-2 h-2 rounded-full bg-slate-600 group-hover:bg-cyan-400/50"></span>
              <span class="text-sm font-medium tracking-wide uppercase text-slate-400 group-hover:text-slate-200">Neural Security</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/5 border border-transparent hover:border-white/10 transition-all group">
              <span class="w-2 h-2 rounded-full bg-slate-600 group-hover:bg-cyan-400/50"></span>
              <span class="text-sm font-medium tracking-wide uppercase text-slate-400 group-hover:text-slate-200">Connectivity</span>
            </a>
          </nav>

          <div class="pt-8 px-4 border-t border-white/5">
            <p class="text-[10px] text-slate-500 uppercase tracking-[0.2em] mb-4">Uptime Protocol</p>
            <div class="h-1 w-full bg-slate-800 rounded-full overflow-hidden">
              <div class="h-full bg-cyan-500 w-3/4 animate-pulse shadow-[0_0_10px_rgba(6,182,212,0.5)]"></div>
            </div>
            <p class="text-[10px] text-cyan-500/70 mt-2 font-mono">STABLE // 98.4%</p>
          </div>
        </aside>

        <!-- Main Content -->
        <main class="space-y-6">
          
          <!-- Profile Header Card (Glassmorphism) -->
          <section class="relative group">
            <!-- Corner Accent Decor -->
            <div class="absolute -top-1 -left-1 w-4 h-4 border-t-2 border-l-2 border-cyan-500"></div>
            <div class="absolute -bottom-1 -right-1 w-4 h-4 border-b-2 border-r-2 border-cyan-500"></div>
            
            <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-8 flex flex-col md:flex-row items-center gap-8">
              <div class="relative">
                <div class="w-24 h-24 rounded-full border-2 border-cyan-500/50 p-1 shadow-[0_0_20px_rgba(6,182,212,0.2)]">
                  <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Felix" alt="User" class="w-full h-full rounded-full bg-slate-800" />
                </div>
                <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-[#020617] border border-cyan-500 rounded-full flex items-center justify-center shadow-lg">
                  <div class="w-2 h-2 bg-cyan-400 rounded-full animate-ping"></div>
                </div>
              </div>
              
              <div class="flex-1 text-center md:text-left space-y-2">
                <h2 class="text-3xl font-bold tracking-tight text-white">Xenon_Protocol_9</h2>
                <p class="text-cyan-400/80 font-mono text-sm tracking-widest uppercase italic">Administrator // Sector 7G</p>
                <div class="flex flex-wrap justify-center md:justify-start gap-4 pt-2">
                  <button class="px-4 py-1.5 bg-cyan-500/20 border border-cyan-500/50 rounded text-xs font-bold uppercase tracking-widest text-cyan-400 hover:bg-cyan-500/30 transition-all">Update Avatar</button>
                  <button class="px-4 py-1.5 bg-white/5 border border-white/10 rounded text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-white transition-all">Delete Data</button>
                </div>
              </div>
            </div>
          </section>

          <!-- Settings Grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Privacy Panel -->
            <div class="backdrop-blur-md bg-white/5 border border-white/10 rounded-xl p-6 space-y-6">
              <div class="flex items-center justify-between border-b border-white/5 pb-4">
                <h3 class="font-bold uppercase tracking-widest text-sm flex items-center gap-2">
                  <span class="w-1.5 h-4 bg-cyan-500"></span> Neural Privacy
                </h3>
              </div>
              <div class="space-y-4 font-mono text-xs">
                <div class="flex items-center justify-between group">
                  <span class="text-slate-400 group-hover:text-cyan-400 transition-colors uppercase">Stealth Mode</span>
                  <button class="w-10 h-5 bg-cyan-500 rounded-full relative p-1 shadow-[0_0_10px_rgba(6,182,212,0.3)]">
                    <div class="w-3 h-3 bg-white rounded-full ml-auto"></div>
                  </button>
                </div>
                <div class="flex items-center justify-between group">
                  <span class="text-slate-400 group-hover:text-cyan-400 transition-colors uppercase">Encrypt Uplinks</span>
                  <button class="w-10 h-5 bg-slate-700 rounded-full relative p-1 transition-colors">
                    <div class="w-3 h-3 bg-slate-400 rounded-full"></div>
                  </button>
                </div>
              </div>
            </div>

            <!-- System Stats Panel -->
            <div class="backdrop-blur-md bg-white/5 border border-white/10 rounded-xl p-6 space-y-6">
              <div class="flex items-center justify-between border-b border-white/5 pb-4">
                <h3 class="font-bold uppercase tracking-widest text-sm flex items-center gap-2">
                  <span class="w-1.5 h-4 bg-purple-500 shadow-[0_0_10px_rgba(168,85,247,0.5)]"></span> System Log
                </h3>
              </div>
              <div class="space-y-3 font-mono text-[10px] leading-relaxed opacity-70">
                <p class="text-cyan-400">[OK] BIOS Initialized...</p>
                <p class="text-purple-400">[WARN] Unrecognized handshake at node-42</p>
                <p class="text-slate-300">[INFO] Security patch 9.0.1 applied successfully</p>
                <p class="text-cyan-400 cursor-blink">> Waiting for command_</p>
              </div>
            </div>

          </div>

          <!-- Action Footer -->
          <footer class="flex justify-end gap-4 pt-4">
            <button class="px-8 py-3 rounded-lg text-slate-400 uppercase text-xs font-bold tracking-[0.2em] hover:text-white transition-all">Reset Factory</button>
            <button class="px-8 py-3 rounded-lg bg-cyan-500 text-[#020617] uppercase text-xs font-extrabold tracking-[0.2em] shadow-[0_0_25px_rgba(6,182,212,0.4)] hover:shadow-[0_0_35px_rgba(6,182,212,0.6)] transition-all transform hover:-translate-y-0.5">Commit Changes</button>
          </footer>
        </main>
      </div>
    </div>

    <style>
      @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
      .cursor-blink::after { content: '_'; animation: blink 1s infinite; }
    </style>


    <div class="bg-gray-900 py-24 sm:py-32">
      <h1><?php _e('Settings', 'rhythmz'); ?></h1>
      <form class="rhythmz-settings-form" method="POST">
        <?php wp_nonce_field('settings_action', 'settings_nonce'); ?>

        <div class="row">
          <label for="loader"><?php _e('Loader', 'rhythmz'); ?></label>
          <input type="checkbox" name="settings[loader]" id="loader" value="<?php echo esc_attr($settings->loader ?? ''); ?>">
        </div>

    
        <table class="form-table">
          <tr>
            <th scope="row"><?php _e('Setting 2', 'rhythmz'); ?></th>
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

  }

  public function handleSettingsForm() {
    if (!isset($_POST['settings'])) return;

    if (!wp_verify_nonce($_POST['settings_nonce'], 'settings_action')) {
      wp_die('Security failed');
    }

    $settings = $_POST['settings'];

    update_option('rhythmz_settings', $settings);

    wp_redirect(admin_url('admin.php?page=settings&status=saved'));
    exit;
  }
}

function adminSettingsPage() {
  global $THEME;

  if( ! isset($THEME->domain) || empty($THEME->domain) ) return;

  $settingsPage = new Settings();
}
add_action('init', __NAMESPACE__ . '\\adminSettingsPage');
