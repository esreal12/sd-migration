<?php
/**
 * Admin Class
 *
 * @package WSM
 * @since 1.0.0
 */

namespace WSM\Admin;

use WSM\Utils\Logger;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Admin class
 */
class Admin {
    
    /**
     * Logger instance
     *
     * @var Logger
     */
    private $logger;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->logger = new Logger();
        $this->init_hooks();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('admin_init', [$this, 'init_settings']);
        add_action('admin_notices', [$this, 'display_notices']);
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Site Migration', 'wp-site-migration'),
            __('Site Migration', 'wp-site-migration'),
            'manage_options',
            'wp-site-migration',
            [$this, 'admin_page'],
            'dashicons-migrate',
            30
        );
        
        add_submenu_page(
            'wp-site-migration',
            __('New Migration', 'wp-site-migration'),
            __('New Migration', 'wp-site-migration'),
            'manage_options',
            'wp-site-migration',
            [$this, 'admin_page']
        );
        
        add_submenu_page(
            'wp-site-migration',
            __('Migration History', 'wp-site-migration'),
            __('History', 'wp-site-migration'),
            'manage_options',
            'wp-site-migration-history',
            [$this, 'history_page']
        );
        
        add_submenu_page(
            'wp-site-migration',
            __('Settings', 'wp-site-migration'),
            __('Settings', 'wp-site-migration'),
            'manage_options',
            'wp-site-migration-settings',
            [$this, 'settings_page']
        );
    }
    
    /**
     * Enqueue admin scripts and styles
     *
     * @param string $hook Current admin page hook
     */
    public function enqueue_scripts($hook) {
        if (strpos($hook, 'wp-site-migration') === false) {
            return;
        }
        
        wp_enqueue_script(
            'wsm-admin',
            WSM_PLUGIN_URL . 'dist/js/admin.js',
            ['jquery', 'wp-api'],
            WSM_VERSION,
            true
        );
        
        wp_enqueue_style(
            'wsm-admin',
            WSM_PLUGIN_URL . 'dist/css/styles.css',
            [],
            WSM_VERSION
        );
        
        // Localize script
        wp_localize_script('wsm-admin', 'wsmAdmin', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'restUrl' => rest_url('wsm/v1/'),
            'nonce' => wp_create_nonce('wsm_nonce'),
            'strings' => [
                'confirmMigration' => __('Are you sure you want to start this migration?', 'wp-site-migration'),
                'migrationStarted' => __('Migration started successfully!', 'wp-site-migration'),
                'migrationError' => __('An error occurred during migration.', 'wp-site-migration'),
                'testingConnection' => __('Testing connection...', 'wp-site-migration'),
                'connectionSuccess' => __('Connection successful!', 'wp-site-migration'),
                'connectionError' => __('Connection failed. Please check your settings.', 'wp-site-migration'),
            ]
        ]);
    }
    
    /**
     * Initialize settings
     */
    public function init_settings() {
        register_setting('wsm_settings', 'wsm_options');
        
        add_settings_section(
            'wsm_general',
            __('General Settings', 'wp-site-migration'),
            [$this, 'general_section_callback'],
            'wsm_settings'
        );
        
        add_settings_field(
            'max_execution_time',
            __('Max Execution Time (seconds)', 'wp-site-migration'),
            [$this, 'max_execution_time_callback'],
            'wsm_settings',
            'wsm_general'
        );
        
        add_settings_field(
            'memory_limit',
            __('Memory Limit (MB)', 'wp-site-migration'),
            [$this, 'memory_limit_callback'],
            'wsm_settings',
            'wsm_general'
        );
    }
    
    /**
     * Display admin notices
     */
    public function display_notices() {
        $notices = get_transient('wsm_admin_notices');
        
        if ($notices) {
            foreach ($notices as $notice) {
                printf(
                    '<div class="notice notice-%s is-dismissible"><p>%s</p></div>',
                    esc_attr($notice['type']),
                    esc_html($notice['message'])
                );
            }
            delete_transient('wsm_admin_notices');
        }
    }
    
    /**
     * Main admin page
     */
    public function admin_page() {
        include WSM_PLUGIN_DIR . 'templates/admin/main.php';
    }
    
    /**
     * History page
     */
    public function history_page() {
        include WSM_PLUGIN_DIR . 'templates/admin/history.php';
    }
    
    /**
     * Settings page
     */
    public function settings_page() {
        include WSM_PLUGIN_DIR . 'templates/admin/settings.php';
    }
    
    /**
     * General section callback
     */
    public function general_section_callback() {
        echo '<p>' . __('Configure general migration settings.', 'wp-site-migration') . '</p>';
    }
    
    /**
     * Max execution time callback
     */
    public function max_execution_time_callback() {
        $options = get_option('wsm_options', []);
        $value = isset($options['max_execution_time']) ? $options['max_execution_time'] : 300;
        
        printf(
            '<input type="number" name="wsm_options[max_execution_time]" value="%s" min="30" max="3600" />',
            esc_attr($value)
        );
    }
    
    /**
     * Memory limit callback
     */
    public function memory_limit_callback() {
        $options = get_option('wsm_options', []);
        $value = isset($options['memory_limit']) ? $options['memory_limit'] : 256;
        
        printf(
            '<input type="number" name="wsm_options[memory_limit]" value="%s" min="128" max="2048" />',
            esc_attr($value)
        );
    }
}
