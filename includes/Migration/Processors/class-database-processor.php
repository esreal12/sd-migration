<?php
/**
 * Database Processor Class
 *
 * @package WSM
 * @since 1.0.0
 */

namespace WSM\Migration\Processors;

use WSM\Utils\Logger;
use WSM\Utils\Database;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Database Processor class
 */
class Database_Processor {
    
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
     * Export database from source
     *
     * @param string $source_url
     * @param string $migration_id
     * @throws \Exception
     */
    public function export($source_url, $migration_id) {
        $this->logger->info('Starting database export', [
            'source_url' => $source_url,
            'migration_id' => $migration_id
        ]);
        
        try {
            // Get database credentials from source
            $db_config = $this->get_database_config($source_url);
            
            // Create database dump
            $dump_file = $this->create_database_dump($db_config, $migration_id);
            
            // Store dump file path in migration data
            $this->store_dump_file($migration_id, $dump_file);
            
            $this->logger->info('Database export completed', [
                'migration_id' => $migration_id,
                'dump_file' => $dump_file
            ]);
            
        } catch (\Exception $e) {
            $this->logger->error('Database export failed', [
                'migration_id' => $migration_id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    /**
     * Import database to destination
     *
     * @param string $destination_url
     * @param string $migration_id
     * @throws \Exception
     */
    public function import($destination_url, $migration_id) {
        $this->logger->info('Starting database import', [
            'destination_url' => $destination_url,
            'migration_id' => $migration_id
        ]);
        
        try {
            // Get dump file path
            $dump_file = $this->get_dump_file($migration_id);
            
            if (!$dump_file || !file_exists($dump_file)) {
                throw new \Exception('Database dump file not found');
            }
            
            // Get destination database config
            $db_config = $this->get_database_config($destination_url);
            
            // Import database dump
            $this->import_database_dump($dump_file, $db_config);
            
            $this->logger->info('Database import completed', [
                'migration_id' => $migration_id
            ]);
            
        } catch (\Exception $e) {
            $this->logger->error('Database import failed', [
                'migration_id' => $migration_id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    /**
     * Get database configuration from URL
     *
     * @param string $url
     * @return array
     * @throws \Exception
     */
    private function get_database_config($url) {
        // This is a simplified version
        // In a real implementation, you would need to securely retrieve
        // database credentials from the source site
        
        $upload_dir = wp_upload_dir();
        $config_file = $upload_dir['basedir'] . '/wsm-temp/db-config.json';
        
        if (!file_exists($config_file)) {
            throw new \Exception('Database configuration not found');
        }
        
        $config = json_decode(file_get_contents($config_file), true);
        
        if (!$config) {
            throw new \Exception('Invalid database configuration');
        }
        
        return $config;
    }
    
    /**
     * Create database dump
     *
     * @param array $db_config
     * @param string $migration_id
     * @return string Dump file path
     * @throws \Exception
     */
    private function create_database_dump($db_config, $migration_id) {
        $upload_dir = wp_upload_dir();
        $temp_dir = $upload_dir['basedir'] . '/wsm-temp/' . $migration_id;
        
        if (!file_exists($temp_dir)) {
            wp_mkdir_p($temp_dir);
        }
        
        $dump_file = $temp_dir . '/database.sql';
        
        // Use mysqldump to create database dump
        $command = sprintf(
            'mysqldump --host=%s --user=%s --password=%s %s > %s',
            escapeshellarg($db_config['host']),
            escapeshellarg($db_config['username']),
            escapeshellarg($db_config['password']),
            escapeshellarg($db_config['database']),
            escapeshellarg($dump_file)
        );
        
        $output = [];
        $return_code = 0;
        exec($command, $output, $return_code);
        
        if ($return_code !== 0) {
            throw new \Exception('Failed to create database dump: ' . implode("\n", $output));
        }
        
        if (!file_exists($dump_file) || filesize($dump_file) === 0) {
            throw new \Exception('Database dump file is empty or not created');
        }
        
        return $dump_file;
    }
    
    /**
     * Import database dump
     *
     * @param string $dump_file
     * @param array $db_config
     * @throws \Exception
     */
    private function import_database_dump($dump_file, $db_config) {
        // Use mysql to import database dump
        $command = sprintf(
            'mysql --host=%s --user=%s --password=%s %s < %s',
            escapeshellarg($db_config['host']),
            escapeshellarg($db_config['username']),
            escapeshellarg($db_config['password']),
            escapeshellarg($db_config['database']),
            escapeshellarg($dump_file)
        );
        
        $output = [];
        $return_code = 0;
        exec($command, $output, $return_code);
        
        if ($return_code !== 0) {
            throw new \Exception('Failed to import database dump: ' . implode("\n", $output));
        }
    }
    
    /**
     * Store dump file path in migration data
     *
     * @param string $migration_id
     * @param string $dump_file
     */
    private function store_dump_file($migration_id, $dump_file) {
        $migration = Database::get_migration($migration_id);
        $migration_data = json_decode($migration->migration_data, true);
        $migration_data['dump_file'] = $dump_file;
        
        Database::update_migration_status($migration_id, 'running', [
            'migration_data' => wp_json_encode($migration_data)
        ]);
    }
    
    /**
     * Get dump file path from migration data
     *
     * @param string $migration_id
     * @return string|null
     */
    private function get_dump_file($migration_id) {
        $migration = Database::get_migration($migration_id);
        $migration_data = json_decode($migration->migration_data, true);
        
        return $migration_data['dump_file'] ?? null;
    }
}
