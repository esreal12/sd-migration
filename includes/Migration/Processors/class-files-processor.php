<?php
/**
 * Files Processor Class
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
 * Files Processor class
 */
class Files_Processor {
    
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
     * Export files from source
     *
     * @param string $source_url
     * @param string $migration_id
     * @throws \Exception
     */
    public function export($source_url, $migration_id) {
        $this->logger->info('Starting files export', [
            'source_url' => $source_url,
            'migration_id' => $migration_id
        ]);
        
        try {
            // Create files archive
            $archive_file = $this->create_files_archive($source_url, $migration_id);
            
            // Store archive file path in migration data
            $this->store_archive_file($migration_id, $archive_file);
            
            $this->logger->info('Files export completed', [
                'migration_id' => $migration_id,
                'archive_file' => $archive_file
            ]);
            
        } catch (\Exception $e) {
            $this->logger->error('Files export failed', [
                'migration_id' => $migration_id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    /**
     * Import files to destination
     *
     * @param string $destination_url
     * @param string $migration_id
     * @throws \Exception
     */
    public function import($destination_url, $migration_id) {
        $this->logger->info('Starting files import', [
            'destination_url' => $destination_url,
            'migration_id' => $migration_id
        ]);
        
        try {
            // Get archive file path
            $archive_file = $this->get_archive_file($migration_id);
            
            if (!$archive_file || !file_exists($archive_file)) {
                throw new \Exception('Files archive not found');
            }
            
            // Extract files archive
            $this->extract_files_archive($archive_file, $destination_url);
            
            $this->logger->info('Files import completed', [
                'migration_id' => $migration_id
            ]);
            
        } catch (\Exception $e) {
            $this->logger->error('Files import failed', [
                'migration_id' => $migration_id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    /**
     * Create files archive
     *
     * @param string $source_url
     * @param string $migration_id
     * @return string Archive file path
     * @throws \Exception
     */
    private function create_files_archive($source_url, $migration_id) {
        $upload_dir = wp_upload_dir();
        $temp_dir = $upload_dir['basedir'] . '/wsm-temp/' . $migration_id;
        
        if (!file_exists($temp_dir)) {
            wp_mkdir_p($temp_dir);
        }
        
        $archive_file = $temp_dir . '/files.zip';
        
        // Get files to include in archive
        $files_to_include = $this->get_files_to_include($source_url);
        
        // Create ZIP archive
        $zip = new \ZipArchive();
        $result = $zip->open($archive_file, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        
        if ($result !== TRUE) {
            throw new \Exception('Failed to create ZIP archive');
        }
        
        foreach ($files_to_include as $file) {
            if (file_exists($file)) {
                $relative_path = str_replace(ABSPATH, '', $file);
                $zip->addFile($file, $relative_path);
            }
        }
        
        $zip->close();
        
        if (!file_exists($archive_file) || filesize($archive_file) === 0) {
            throw new \Exception('Files archive is empty or not created');
        }
        
        return $archive_file;
    }
    
    /**
     * Get files to include in archive
     *
     * @param string $source_url
     * @return array
     */
    private function get_files_to_include($source_url) {
        $files = [];
        
        // Include wp-content directory
        $wp_content_dir = WP_CONTENT_DIR;
        if (is_dir($wp_content_dir)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($wp_content_dir, \RecursiveDirectoryIterator::SKIP_DOTS)
            );
            
            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $files[] = $file->getPathname();
                }
            }
        }
        
        // Include wp-config.php
        $wp_config = ABSPATH . 'wp-config.php';
        if (file_exists($wp_config)) {
            $files[] = $wp_config;
        }
        
        // Include .htaccess
        $htaccess = ABSPATH . '.htaccess';
        if (file_exists($htaccess)) {
            $files[] = $htaccess;
        }
        
        return $files;
    }
    
    /**
     * Extract files archive
     *
     * @param string $archive_file
     * @param string $destination_url
     * @throws \Exception
     */
    private function extract_files_archive($archive_file, $destination_url) {
        $zip = new \ZipArchive();
        $result = $zip->open($archive_file);
        
        if ($result !== TRUE) {
            throw new \Exception('Failed to open ZIP archive');
        }
        
        // Extract to temporary directory first
        $upload_dir = wp_upload_dir();
        $extract_dir = $upload_dir['basedir'] . '/wsm-temp/extract-' . uniqid();
        
        if (!wp_mkdir_p($extract_dir)) {
            throw new \Exception('Failed to create extraction directory');
        }
        
        $zip->extractTo($extract_dir);
        $zip->close();
        
        // Move files to destination
        $this->move_files_to_destination($extract_dir, $destination_url);
        
        // Clean up temporary directory
        $this->remove_directory($extract_dir);
    }
    
    /**
     * Move files to destination
     *
     * @param string $source_dir
     * @param string $destination_url
     * @throws \Exception
     */
    private function move_files_to_destination($source_dir, $destination_url) {
        // This is a simplified version
        // In a real implementation, you would need to handle
        // file permissions and proper destination paths
        
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source_dir, \RecursiveDirectoryIterator::SKIP_DOTS)
        );
        
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $relative_path = str_replace($source_dir . '/', '', $file->getPathname());
                $destination_path = ABSPATH . $relative_path;
                
                $destination_dir = dirname($destination_path);
                if (!file_exists($destination_dir)) {
                    wp_mkdir_p($destination_dir);
                }
                
                if (!copy($file->getPathname(), $destination_path)) {
                    $this->logger->warning('Failed to copy file', [
                        'source' => $file->getPathname(),
                        'destination' => $destination_path
                    ]);
                }
            }
        }
    }
    
    /**
     * Store archive file path in migration data
     *
     * @param string $migration_id
     * @param string $archive_file
     */
    private function store_archive_file($migration_id, $archive_file) {
        $migration = Database::get_migration($migration_id);
        $migration_data = json_decode($migration->migration_data, true);
        $migration_data['archive_file'] = $archive_file;
        
        Database::update_migration_status($migration_id, 'running', [
            'migration_data' => wp_json_encode($migration_data)
        ]);
    }
    
    /**
     * Get archive file path from migration data
     *
     * @param string $migration_id
     * @return string|null
     */
    private function get_archive_file($migration_id) {
        $migration = Database::get_migration($migration_id);
        $migration_data = json_decode($migration->migration_data, true);
        
        return $migration_data['archive_file'] ?? null;
    }
    
    /**
     * Remove directory recursively
     *
     * @param string $dir
     */
    private function remove_directory($dir) {
        if (!is_dir($dir)) {
            return;
        }
        
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        
        foreach ($iterator as $file) {
            if ($file->isDir()) {
                rmdir($file->getPathname());
            } else {
                unlink($file->getPathname());
            }
        }
        
        rmdir($dir);
    }
}
