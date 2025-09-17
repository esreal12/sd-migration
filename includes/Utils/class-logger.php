<?php
/**
 * Logger Class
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
 * Logger class for migration operations
 */
class Logger {
    
    /**
     * Log levels
     */
    const LEVEL_DEBUG = 'debug';
    const LEVEL_INFO = 'info';
    const LEVEL_WARNING = 'warning';
    const LEVEL_ERROR = 'error';
    const LEVEL_CRITICAL = 'critical';
    
    /**
     * Log file path
     *
     * @var string
     */
    private $log_file;
    
    /**
     * Constructor
     */
    public function __construct() {
        $upload_dir = wp_upload_dir();
        $this->log_file = $upload_dir['basedir'] . '/wsm-logs/migration.log';
        
        // Create log directory if it doesn't exist
        $log_dir = dirname($this->log_file);
        if (!file_exists($log_dir)) {
            wp_mkdir_p($log_dir);
        }
    }
    
    /**
     * Log a message
     *
     * @param string $message Log message
     * @param string $level Log level
     * @param array $context Additional context
     */
    public function log($message, $level = self::LEVEL_INFO, $context = []) {
        $timestamp = current_time('Y-m-d H:i:s');
        $context_string = !empty($context) ? ' ' . wp_json_encode($context) : '';
        $log_entry = "[{$timestamp}] [{$level}] {$message}{$context_string}" . PHP_EOL;
        
        // Write to file
        error_log($log_entry, 3, $this->log_file);
        
        // Also log to WordPress debug log if enabled
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log("WSM: {$message}" . $context_string);
        }
    }
    
    /**
     * Log debug message
     *
     * @param string $message
     * @param array $context
     */
    public function debug($message, $context = []) {
        $this->log($message, self::LEVEL_DEBUG, $context);
    }
    
    /**
     * Log info message
     *
     * @param string $message
     * @param array $context
     */
    public function info($message, $context = []) {
        $this->log($message, self::LEVEL_INFO, $context);
    }
    
    /**
     * Log warning message
     *
     * @param string $message
     * @param array $context
     */
    public function warning($message, $context = []) {
        $this->log($message, self::LEVEL_WARNING, $context);
    }
    
    /**
     * Log error message
     *
     * @param string $message
     * @param array $context
     */
    public function error($message, $context = []) {
        $this->log($message, self::LEVEL_ERROR, $context);
    }
    
    /**
     * Log critical message
     *
     * @param string $message
     * @param array $context
     */
    public function critical($message, $context = []) {
        $this->log($message, self::LEVEL_CRITICAL, $context);
    }
    
    /**
     * Get log file path
     *
     * @return string
     */
    public function get_log_file() {
        return $this->log_file;
    }
    
    /**
     * Get recent log entries
     *
     * @param int $lines Number of lines to retrieve
     * @return array
     */
    public function get_recent_logs($lines = 100) {
        if (!file_exists($this->log_file)) {
            return [];
        }
        
        $file = new \SplFileObject($this->log_file);
        $file->seek(PHP_INT_MAX);
        $total_lines = $file->key();
        
        $start_line = max(0, $total_lines - $lines);
        $file->seek($start_line);
        
        $logs = [];
        while (!$file->eof()) {
            $line = trim($file->fgets());
            if (!empty($line)) {
                $logs[] = $line;
            }
        }
        
        return $logs;
    }
    
    /**
     * Clear log file
     */
    public function clear_logs() {
        if (file_exists($this->log_file)) {
            file_put_contents($this->log_file, '');
        }
    }
}
