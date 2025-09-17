<?php
/**
 * REST API Class
 *
 * @package WSM
 * @since 1.0.0
 */

namespace WSM\Api;

use WSM\Migration\Migration_Manager;
use WSM\Utils\Logger;
use WSM\Utils\Database;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * REST API class
 */
class Rest_Api {
    
    /**
     * Namespace
     */
    const NAMESPACE = 'wsm/v1';
    
    /**
     * Migration Manager instance
     *
     * @var Migration_Manager
     */
    private $migration_manager;
    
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
        $this->migration_manager = new Migration_Manager();
        $this->logger = new Logger();
        $this->init_routes();
    }
    
    /**
     * Initialize REST API routes
     */
    private function init_routes() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }
    
    /**
     * Register REST API routes
     */
    public function register_routes() {
        // Test connection endpoint
        register_rest_route(self::NAMESPACE, '/test-connection', [
            'methods' => 'POST',
            'callback' => [$this, 'test_connection'],
            'permission_callback' => [$this, 'check_permissions'],
            'args' => [
                'url' => [
                    'required' => true,
                    'type' => 'string',
                    'format' => 'uri'
                ],
                'type' => [
                    'required' => true,
                    'type' => 'string',
                    'enum' => ['source', 'destination']
                ]
            ]
        ]);
        
        // Start migration endpoint
        register_rest_route(self::NAMESPACE, '/migrate', [
            'methods' => 'POST',
            'callback' => [$this, 'start_migration'],
            'permission_callback' => [$this, 'check_permissions'],
            'args' => [
                'source_url' => [
                    'required' => true,
                    'type' => 'string',
                    'format' => 'uri'
                ],
                'destination_url' => [
                    'required' => true,
                    'type' => 'string',
                    'format' => 'uri'
                ],
                'options' => [
                    'required' => false,
                    'type' => 'object',
                    'default' => []
                ]
            ]
        ]);
        
        // Get migration status
        register_rest_route(self::NAMESPACE, '/migration/(?P<id>[a-f0-9-]+)', [
            'methods' => 'GET',
            'callback' => [$this, 'get_migration_status'],
            'permission_callback' => [$this, 'check_permissions']
        ]);
        
        // Get migration logs
        register_rest_route(self::NAMESPACE, '/migration/(?P<id>[a-f0-9-]+)/logs', [
            'methods' => 'GET',
            'callback' => [$this, 'get_migration_logs'],
            'permission_callback' => [$this, 'check_permissions']
        ]);
        
        // Cancel migration
        register_rest_route(self::NAMESPACE, '/migration/(?P<id>[a-f0-9-]+)/cancel', [
            'methods' => 'POST',
            'callback' => [$this, 'cancel_migration'],
            'permission_callback' => [$this, 'check_permissions']
        ]);
        
        // Get recent migrations
        register_rest_route(self::NAMESPACE, '/migrations', [
            'methods' => 'GET',
            'callback' => [$this, 'get_recent_migrations'],
            'permission_callback' => [$this, 'check_permissions'],
            'args' => [
                'limit' => [
                    'type' => 'integer',
                    'default' => 10,
                    'minimum' => 1,
                    'maximum' => 100
                ]
            ]
        ]);
    }
    
    /**
     * Check user permissions
     *
     * @return bool
     */
    public function check_permissions() {
        return current_user_can('manage_options');
    }
    
    /**
     * Test connection endpoint
     *
     * @param \WP_REST_Request $request
     * @return \WP_REST_Response
     */
    public function test_connection($request) {
        $url = $request->get_param('url');
        $type = $request->get_param('type');
        
        try {
            $result = $this->migration_manager->test_connection($url, $type);
            
            return new \WP_REST_Response([
                'success' => true,
                'data' => $result
            ], 200);
            
        } catch (\Exception $e) {
            $this->logger->error('Connection test failed', [
                'url' => $url,
                'type' => $type,
                'error' => $e->getMessage()
            ]);
            
            return new \WP_REST_Response([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
    
    /**
     * Start migration endpoint
     *
     * @param \WP_REST_Request $request
     * @return \WP_REST_Response
     */
    public function start_migration($request) {
        $source_url = $request->get_param('source_url');
        $destination_url = $request->get_param('destination_url');
        $options = $request->get_param('options');
        
        try {
            $migration_id = $this->migration_manager->start_migration($source_url, $destination_url, $options);
            
            return new \WP_REST_Response([
                'success' => true,
                'data' => [
                    'migration_id' => $migration_id,
                    'status' => 'started'
                ]
            ], 200);
            
        } catch (\Exception $e) {
            $this->logger->error('Migration start failed', [
                'source_url' => $source_url,
                'destination_url' => $destination_url,
                'error' => $e->getMessage()
            ]);
            
            return new \WP_REST_Response([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
    
    /**
     * Get migration status
     *
     * @param \WP_REST_Request $request
     * @return \WP_REST_Response
     */
    public function get_migration_status($request) {
        $migration_id = $request->get_param('id');
        
        $migration = Database::get_migration($migration_id);
        
        if (!$migration) {
            return new \WP_REST_Response([
                'success' => false,
                'message' => __('Migration not found', 'wp-site-migration')
            ], 404);
        }
        
        return new \WP_REST_Response([
            'success' => true,
            'data' => $migration
        ], 200);
    }
    
    /**
     * Get migration logs
     *
     * @param \WP_REST_Request $request
     * @return \WP_REST_Response
     */
    public function get_migration_logs($request) {
        $migration_id = $request->get_param('id');
        
        $logs = Database::get_migration_logs($migration_id);
        
        return new \WP_REST_Response([
            'success' => true,
            'data' => $logs
        ], 200);
    }
    
    /**
     * Cancel migration
     *
     * @param \WP_REST_Request $request
     * @return \WP_REST_Response
     */
    public function cancel_migration($request) {
        $migration_id = $request->get_param('id');
        
        try {
            $this->migration_manager->cancel_migration($migration_id);
            
            return new \WP_REST_Response([
                'success' => true,
                'message' => __('Migration cancelled successfully', 'wp-site-migration')
            ], 200);
            
        } catch (\Exception $e) {
            return new \WP_REST_Response([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
    
    /**
     * Get recent migrations
     *
     * @param \WP_REST_Request $request
     * @return \WP_REST_Response
     */
    public function get_recent_migrations($request) {
        $limit = $request->get_param('limit');
        
        $migrations = Database::get_recent_migrations($limit);
        
        return new \WP_REST_Response([
            'success' => true,
            'data' => $migrations
        ], 200);
    }
}
