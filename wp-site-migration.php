<?php
/**
 * Plugin Name: WordPress Site Migration
 * Plugin URI: https://github.com/esreal/sd-migration
 * Description: Modern, reliable and easy-to-use WordPress site migration plugin with advanced features and intuitive interface.
 * Version: 1.0.0
 * Author: Esreal
 * Author URI: https://github.com/esreal
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-site-migration
 * Domain Path: /languages
 * Requires at least: 6.0
 * Tested up to: 6.4
 * Requires PHP: 8.0
 * Network: false
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WSM_PLUGIN_FILE', __FILE__);
define('WSM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WSM_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WSM_PLUGIN_BASENAME', plugin_basename(__FILE__));
define('WSM_VERSION', '1.0.0');
define('WSM_MIN_PHP_VERSION', '8.0');
define('WSM_MIN_WP_VERSION', '6.0');

/**
 * Check minimum requirements
 */
function wsm_check_requirements() {
    global $wp_version;
    
    if (version_compare(PHP_VERSION, WSM_MIN_PHP_VERSION, '<')) {
        add_action('admin_notices', function() {
            echo '<div class="notice notice-error"><p>';
            printf(
                __('WordPress Site Migration requires PHP %s or higher. You are running PHP %s.', 'wp-site-migration'),
                WSM_MIN_PHP_VERSION,
                PHP_VERSION
            );
            echo '</p></div>';
        });
        return false;
    }
    
    if (version_compare($wp_version, WSM_MIN_WP_VERSION, '<')) {
        add_action('admin_notices', function() use ($wp_version) {
            echo '<div class="notice notice-error"><p>';
            printf(
                __('WordPress Site Migration requires WordPress %s or higher. You are running WordPress %s.', 'wp-site-migration'),
                WSM_MIN_WP_VERSION,
                $wp_version
            );
            echo '</p></div>';
        });
        return false;
    }
    
    return true;
}

/**
 * Initialize the plugin
 */
function wsm_init() {
    if (!wsm_check_requirements()) {
        return;
    }
    
    // Autoloader
    require_once WSM_PLUGIN_DIR . 'includes/class-autoloader.php';
    
    // Initialize autoloader
    WSM\Includes\Autoloader::init();
    
    // Initialize main plugin class
    WSM\Includes\Plugin::get_instance();
}

// Hook into WordPress
add_action('plugins_loaded', 'wsm_init');

/**
 * Activation hook
 */
register_activation_hook(__FILE__, function() {
    if (!wsm_check_requirements()) {
        deactivate_plugins(WSM_PLUGIN_BASENAME);
        wp_die(
            __('WordPress Site Migration could not be activated due to unmet requirements.', 'wp-site-migration'),
            __('Plugin Activation Error', 'wp-site-migration'),
            ['back_link' => true]
        );
    }
    
    // Create database tables
    WSM\Includes\Database::create_tables();
    
    // Set default options
    WSM\Includes\Options::set_defaults();
    
    // Flush rewrite rules
    flush_rewrite_rules();
});

/**
 * Deactivation hook
 */
register_deactivation_hook(__FILE__, function() {
    // Clear scheduled hooks
    wp_clear_scheduled_hook('wsm_cleanup_temp_files');
    
    // Flush rewrite rules
    flush_rewrite_rules();
});

/**
 * Uninstall hook
 */
register_uninstall_hook(__FILE__, function() {
    // Remove database tables
    WSM\Includes\Database::drop_tables();
    
    // Remove options
    WSM\Includes\Options::remove_all();
    
    // Remove transients
    WSM\Includes\Transients::remove_all();
});
