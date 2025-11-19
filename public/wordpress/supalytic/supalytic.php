<?php
/**
 * Plugin Name: Supalytic
 * Description: Easily integrate Supalytic analytics tracking on your website.
 * Version: 1.0
 * Author: Supalytic
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 5.0
 * Tested up to: 6.8
 * Requires PHP: 7.2
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Register plugin settings with sanitization
function supalytic_register_settings() {
    register_setting('supalytic_settings_group', 'supalytic_site_id', 'sanitize_text_field');
}
add_action('admin_init', 'supalytic_register_settings');

// Render the settings page
function supalytic_render_settings_page() {
    $site_id = get_option('supalytic_site_id', '');
    ?>
    <div class="wrap">
        <h1>Supalytic Settings</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('supalytic_settings_group');
            do_settings_sections('supalytic_settings_group');
            ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Site ID</th>
                    <td><input type="text" name="supalytic_site_id" value="<?php echo esc_attr($site_id); ?>" /></td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <hr>
        <h2>Check Tracking Code</h2>
        <div style="display: inline-flex; align-items: center; gap: 8px;">
            <button id="checkTracking" class="button button-primary">Check Tracking Code</button>
            <span id="spinner" class="spinner is-active" style="display: none; float: none; margin: 0;"></span>
        </div>
        <div id="trackingResult" style="margin-top: 10px;"></div>
    </div>
    <?php
}

// Enqueue admin JS and localize site ID
function supalytic_enqueue_admin_scripts($hook) {
    if ($hook !== 'settings_page_supalytic') {
        return;
    }

    wp_enqueue_script(
        'supalytic-admin-script',
        plugin_dir_url(__FILE__) . 'js/supalytic-admin.js',
        [],
        time(),
        true
    );

    wp_localize_script('supalytic-admin-script', 'supalyticVars', [
        'siteId' => get_option('supalytic_site_id', ''),
    ]);
}
add_action('admin_enqueue_scripts', 'supalytic_enqueue_admin_scripts');

// Add Settings link to plugin list
function supalytic_add_settings_link($links) {
    $settings_link = '<a href="options-general.php?page=supalytic">Settings</a>';
    $links[] = $settings_link;
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'supalytic_add_settings_link');

// Register the settings page as hidden submenu
function supalytic_hidden_menu_page() {
    add_submenu_page(
        null,
        'Supalytic Settings',
        'Supalytic Settings',
        'manage_options',
        'supalytic',
        'supalytic_render_settings_page'
    );
}
add_action('admin_menu', 'supalytic_hidden_menu_page');

// ✅ Output EXACT tracking script
function supalytic_output_exact_tracking_script() {
    $site_id = esc_attr(get_option('supalytic_site_id', ''));
    if (!$site_id) {
        return;
    }

    echo '<script async defer src="https://supalytic.com/supalytic.js" data-site-id="' . $site_id . '"></script>' . "\n";
}
add_action('wp_footer', 'supalytic_output_exact_tracking_script');
