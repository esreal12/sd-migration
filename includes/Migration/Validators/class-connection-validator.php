<?php
/**
 * Connection Validator Class
 *
 * @package WSM
 * @since 1.0.0
 */

namespace WSM\Migration\Validators;

use WSM\Utils\Logger;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Connection Validator class
 */
class Connection_Validator {
    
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
    }
    
    /**
     * Validate connection to a URL
     *
     * @param string $url
     * @param string $type
     * @return array
     */
    public function validate($url, $type) {
        $this->logger->debug("Validating {$type} connection", ['url' => $url]);
        
        // Basic URL validation
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return [
                'success' => false,
                'message' => __('Invalid URL format', 'wp-site-migration')
            ];
        }
        
        // Check if URL is accessible
        $response = $this->test_http_connection($url);
        if (!$response['success']) {
            return $response;
        }
        
        // Check WordPress installation
        $wp_check = $this->check_wordpress_installation($url);
        if (!$wp_check['success']) {
            return $wp_check;
        }
        
        // Check permissions and requirements
        $permissions = $this->check_permissions($url, $type);
        if (!$permissions['success']) {
            return $permissions;
        }
        
        return [
            'success' => true,
            'data' => [
                'url' => $url,
                'type' => $type,
                'wordpress_version' => $wp_check['data']['version'],
                'php_version' => $wp_check['data']['php_version'],
                'server_info' => $response['data']['server_info']
            ]
        ];
    }
    
    /**
     * Test HTTP connection
     *
     * @param string $url
     * @return array
     */
    private function test_http_connection($url) {
        $args = [
            'timeout' => 30,
            'sslverify' => false,
            'user-agent' => 'WordPress Site Migration Plugin'
        ];
        
        $response = wp_remote_get($url, $args);
        
        if (is_wp_error($response)) {
            return [
                'success' => false,
                'message' => sprintf(
                    __('Connection failed: %s', 'wp-site-migration'),
                    $response->get_error_message()
                )
            ];
        }
        
        $status_code = wp_remote_retrieve_response_code($response);
        if ($status_code !== 200) {
            return [
                'success' => false,
                'message' => sprintf(
                    __('HTTP error: %d', 'wp-site-migration'),
                    $status_code
                )
            ];
        }
        
        return [
            'success' => true,
            'data' => [
                'status_code' => $status_code,
                'server_info' => wp_remote_retrieve_header($response, 'server')
            ]
        ];
    }
    
    /**
     * Check WordPress installation
     *
     * @param string $url
     * @return array
     */
    private function check_wordpress_installation($url) {
        $api_url = trailingslashit($url) . 'wp-json/wp/v2/';
        
        $args = [
            'timeout' => 30,
            'sslverify' => false
        ];
        
        $response = wp_remote_get($api_url, $args);
        
        if (is_wp_error($response)) {
            return [
                'success' => false,
                'message' => __('WordPress REST API not accessible', 'wp-site-migration')
            ];
        }
        
        $status_code = wp_remote_retrieve_response_code($response);
        if ($status_code !== 200) {
            return [
                'success' => false,
                'message' => __('WordPress installation not found or REST API disabled', 'wp-site-migration')
            ];
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (!$data || !isset($data['name'])) {
            return [
                'success' => false,
                'message' => __('Invalid WordPress installation', 'wp-site-migration')
            ];
        }
        
        // Get WordPress version
        $version_response = wp_remote_get($api_url . '?context=help', $args);
        $version_data = [];
        
        if (!is_wp_error($version_response)) {
            $version_body = wp_remote_retrieve_body($version_response);
            $version_data = json_decode($version_body, true);
        }
        
        return [
            'success' => true,
            'data' => [
                'version' => $version_data['version'] ?? 'Unknown',
                'php_version' => $version_data['php_version'] ?? 'Unknown',
                'site_name' => $data['name']
            ]
        ];
    }
    
    /**
     * Check permissions and requirements
     *
     * @param string $url
     * @param string $type
     * @return array
     */
    private function check_permissions($url, $type) {
        // For source sites, check if we can access the database
        if ($type === 'source') {
            return $this->check_source_permissions($url);
        }
        
        // For destination sites, check if we can write
        if ($type === 'destination') {
            return $this->check_destination_permissions($url);
        }
        
        return ['success' => true];
    }
    
    /**
     * Check source site permissions
     *
     * @param string $url
     * @return array
     */
    private function check_source_permissions($url) {
        // Check if we can access wp-config.php
        $config_url = trailingslashit($url) . 'wp-config.php';
        
        $response = wp_remote_get($config_url, [
            'timeout' => 10,
            'sslverify' => false
        ]);
        
        if (!is_wp_error($response)) {
            $status_code = wp_remote_retrieve_response_code($response);
            if ($status_code === 200) {
                return [
                    'success' => false,
                    'message' => __('wp-config.php is publicly accessible. This is a security risk.', 'wp-site-migration')
                ];
            }
        }
        
        return ['success' => true];
    }
    
    /**
     * Check destination site permissions
     *
     * @param string $url
     * @return array
     */
    private function check_destination_permissions($url) {
        // This would contain checks for write permissions
        // For now, we'll assume it's accessible
        return ['success' => true];
    }
}
