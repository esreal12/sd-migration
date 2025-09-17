<?php
/**
 * Transients Class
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
 * Transients utility class
 */
class Transients {
    
    /**
     * Set transient with prefix
     *
     * @param string $key
     * @param mixed $value
     * @param int $expiration
     */
    public static function set($key, $value, $expiration = 0) {
        set_transient('wsm_' . $key, $value, $expiration);
    }
    
    /**
     * Get transient with prefix
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get($key, $default = false) {
        return get_transient('wsm_' . $key) ?: $default;
    }
    
    /**
     * Delete transient with prefix
     *
     * @param string $key
     */
    public static function delete($key) {
        delete_transient('wsm_' . $key);
    }
    
    /**
     * Remove all plugin transients
     */
    public static function remove_all() {
        global $wpdb;
        
        $wpdb->query(
            "DELETE FROM {$wpdb->options} 
             WHERE option_name LIKE '_transient_wsm_%' 
             OR option_name LIKE '_transient_timeout_wsm_%'"
        );
    }
}
