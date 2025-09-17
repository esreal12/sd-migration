<?php
/**
 * Autoloader for WordPress Site Migration Plugin
 *
 * @package WSM
 * @since 1.0.0
 */

namespace WSM\Includes;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Autoloader class
 */
class Autoloader {
    
    /**
     * Namespace prefix
     */
    private const NAMESPACE_PREFIX = 'WSM\\';
    
    /**
     * Base directory for the namespace prefix
     */
    private const BASE_DIR = WSM_PLUGIN_DIR . 'includes/';
    
    /**
     * Initialize the autoloader
     */
    public static function init() {
        spl_autoload_register([__CLASS__, 'load']);
    }
    
    /**
     * Load the class file for the given class name
     *
     * @param string $class_name The fully-qualified class name
     */
    public static function load($class_name) {
        // Check if the class uses our namespace prefix
        $prefix_length = strlen(self::NAMESPACE_PREFIX);
        if (strncmp(self::NAMESPACE_PREFIX, $class_name, $prefix_length) !== 0) {
            return;
        }
        
        // Get the relative class name
        $relative_class = substr($class_name, $prefix_length);
        
        // Replace the namespace prefix with the base directory
        $file = self::BASE_DIR . str_replace('\\', '/', $relative_class) . '.php';
        
        // If the file exists, require it
        if (file_exists($file)) {
            require_once $file;
        }
    }
}
