<?php
/**
 * Main Plugin Class
 *
 * @package WSM
 * @since 1.0.0
 */

namespace WSM\Core;

use WSM\Admin\Admin;
use WSM\Api\Rest_Api;
use WSM\Migration\Migration_Manager;
use WSM\Utils\Logger;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main plugin class
 */
class Plugin {
    
    /**
     * Plugin instance
     *
     * @var Plugin
     */
    private static $instance = null;
    
    /**
     * Admin instance
     *
     * @var Admin
     */
    public $admin;
    
    /**
     * REST API instance
     *
     * @var Rest_Api
     */
    public $rest_api;
    
    /**
     * Migration Manager instance
     *
     * @var Migration_Manager
     */
    public $migration_manager;
    
    /**
     * Logger instance
     *
     * @var Logger
     */
    public $logger;
    
    /**
     * Get plugin instance
     *
     * @return Plugin
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
        $this->init_components();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action('init', [$this, 'load_textdomain']);
        add_action('init', [$this, 'init_components']);
        add_action('rest_api_init', [$this, 'init_rest_api']);
        add_action('admin_init', [$this, 'init_admin']);
        
        // Activation and deactivation hooks
        register_activation_hook(WSM_PLUGIN_FILE, [$this, 'activate']);
        register_deactivation_hook(WSM_PLUGIN_FILE, [$this, 'deactivate']);
    }
    
    /**
     * Load text domain
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'wp-site-migration',
            false,
            dirname(WSM_PLUGIN_BASENAME) . '/languages'
        );
    }
    
    /**
     * Initialize components
     */
    public function init_components() {
        // Initialize logger
        $this->logger = new Logger();
        
        // Initialize migration manager
        $this->migration_manager = new Migration_Manager();
        
        // Initialize admin if in admin area
        if (is_admin()) {
            $this->admin = new Admin();
        }
    }
    
    /**
     * Initialize REST API
     */
    public function init_rest_api() {
        $this->rest_api = new Rest_Api();
    }
    
    /**
     * Initialize admin
     */
    public function init_admin() {
        if (!$this->admin) {
            $this->admin = new Admin();
        }
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        // Create database tables
        \WSM\Utils\Database::create_tables();
        
        // Set default options
        \WSM\Utils\Options::set_defaults();
        
        // Schedule cleanup task
        if (!wp_next_scheduled('wsm_cleanup_temp_files')) {
            wp_schedule_event(time(), 'daily', 'wsm_cleanup_temp_files');
        }
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Clear scheduled hooks
        wp_clear_scheduled_hook('wsm_cleanup_temp_files');
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Get plugin version
     *
     * @return string
     */
    public function get_version() {
        return WSM_VERSION;
    }
    
    /**
     * Get plugin directory path
     *
     * @return string
     */
    public function get_plugin_dir() {
        return WSM_PLUGIN_DIR;
    }
    
    /**
     * Get plugin URL
     *
     * @return string
     */
    public function get_plugin_url() {
        return WSM_PLUGIN_URL;
    }
}
