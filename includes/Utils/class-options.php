<?php
/**
 * Options Class
 *
 * @package WSM
 * @since 1.0.0
 */

namespace WSM\Utils;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Options utility class
 */
class Options {
    
    /**
     * Set default options
     */
    public static function set_defaults() {
        $defaults = [
            'max_execution_time' => 300,
            'memory_limit' => 256,
            'enable_logging' => true,
            'log_retention_days' => 30,
            'enable_rollback' => true,
            'compression_level' => 6,
            'chunk_size' => 1024 * 1024, // 1MB
            'timeout' => 30,
            'retry_attempts' => 3
        ];
        
        $existing_options = get_option('wsm_options', []);
        $options = array_merge($defaults, $existing_options);
        
        update_option('wsm_options', $options);
    }
    
    /**
     * Get option value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get($key, $default = null) {
        $options = get_option('wsm_options', []);
        return isset($options[$key]) ? $options[$key] : $default;
    }
    
    /**
     * Set option value
     *
     * @param string $key
     * @param mixed $value
     */
    public static function set($key, $value) {
        $options = get_option('wsm_options', []);
        $options[$key] = $value;
        update_option('wsm_options', $options);
    }
    
    /**
     * Remove all options
     */
    public static function remove_all() {
        delete_option('wsm_options');
    }
}
