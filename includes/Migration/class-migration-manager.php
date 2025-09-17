<?php
/**
 * Migration Manager Class
 *
 * @package WSM
 * @since 1.0.0
 */

namespace WSM\Migration;

use WSM\Utils\Logger;
use WSM\Utils\Database;
use WSM\Migration\Processors\Database_Processor;
use WSM\Migration\Processors\Files_Processor;
use WSM\Migration\Validators\Connection_Validator;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Migration Manager class
 */
class Migration_Manager {
    
    /**
     * Logger instance
     *
     * @var Logger
     */
    private $logger;
    
    /**
     * Database processor
     *
     * @var Database_Processor
     */
    private $database_processor;
    
    /**
     * Files processor
     *
     * @var Files_Processor
     */
    private $files_processor;
    
    /**
     * Connection validator
     *
     * @var Connection_Validator
     */
    private $connection_validator;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->logger = new Logger();
        $this->database_processor = new Database_Processor();
        $this->files_processor = new Files_Processor();
        $this->connection_validator = new Connection_Validator();
    }
    
    /**
     * Test connection to a URL
     *
     * @param string $url
     * @param string $type
     * @return array
     * @throws \Exception
     */
    public function test_connection($url, $type) {
        $this->logger->info("Testing {$type} connection", ['url' => $url]);
        
        $result = $this->connection_validator->validate($url, $type);
        
        if (!$result['success']) {
            throw new \Exception($result['message']);
        }
        
        $this->logger->info("Connection test successful", [
            'url' => $url,
            'type' => $type,
            'details' => $result['data']
        ]);
        
        return $result['data'];
    }
    
    /**
     * Start migration process
     *
     * @param string $source_url
     * @param string $destination_url
     * @param array $options
     * @return string Migration ID
     * @throws \Exception
     */
    public function start_migration($source_url, $destination_url, $options = []) {
        $this->logger->info('Starting migration process', [
            'source_url' => $source_url,
            'destination_url' => $destination_url,
            'options' => $options
        ]);
        
        // Validate connections
        $this->test_connection($source_url, 'source');
        $this->test_connection($destination_url, 'destination');
        
        // Create migration record
        $migration_data = [
            'source_url' => $source_url,
            'destination_url' => $destination_url,
            'options' => $options,
            'total_steps' => $this->get_total_steps()
        ];
        
        $migration_id = Database::create_migration($migration_data);
        
        // Start background migration process
        $this->schedule_migration($migration_id);
        
        $this->logger->info('Migration scheduled successfully', [
            'migration_id' => $migration_id
        ]);
        
        return $migration_id;
    }
    
    /**
     * Process migration
     *
     * @param string $migration_id
     */
    public function process_migration($migration_id) {
        $migration = Database::get_migration($migration_id);
        
        if (!$migration) {
            $this->logger->error('Migration not found', ['migration_id' => $migration_id]);
            return;
        }
        
        try {
            $this->logger->info('Starting migration process', ['migration_id' => $migration_id]);
            
            // Update status to running
            Database::update_migration_status($migration_id, 'running');
            
            $migration_data = json_decode($migration->migration_data, true);
            $current_step = 0;
            
            // Step 1: Export database
            $this->update_progress($migration_id, ++$current_step, 'exporting_database');
            $this->database_processor->export($migration_data['source_url'], $migration_id);
            
            // Step 2: Export files
            $this->update_progress($migration_id, ++$current_step, 'exporting_files');
            $this->files_processor->export($migration_data['source_url'], $migration_id);
            
            // Step 3: Import database
            $this->update_progress($migration_id, ++$current_step, 'importing_database');
            $this->database_processor->import($migration_data['destination_url'], $migration_id);
            
            // Step 4: Import files
            $this->update_progress($migration_id, ++$current_step, 'importing_files');
            $this->files_processor->import($migration_data['destination_url'], $migration_id);
            
            // Step 5: Update URLs
            $this->update_progress($migration_id, ++$current_step, 'updating_urls');
            $this->update_urls($migration_data['destination_url'], $migration_id);
            
            // Step 6: Verify migration
            $this->update_progress($migration_id, ++$current_step, 'verifying_migration');
            $this->verify_migration($migration_data['destination_url'], $migration_id);
            
            // Complete migration
            Database::update_migration_status($migration_id, 'completed', [
                'progress' => 100,
                'current_step' => 'completed'
            ]);
            
            $this->logger->info('Migration completed successfully', ['migration_id' => $migration_id]);
            
        } catch (\Exception $e) {
            $this->logger->error('Migration failed', [
                'migration_id' => $migration_id,
                'error' => $e->getMessage()
            ]);
            
            Database::update_migration_status($migration_id, 'failed', [
                'error_message' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Cancel migration
     *
     * @param string $migration_id
     * @throws \Exception
     */
    public function cancel_migration($migration_id) {
        $migration = Database::get_migration($migration_id);
        
        if (!$migration) {
            throw new \Exception(__('Migration not found', 'wp-site-migration'));
        }
        
        if (in_array($migration->status, ['completed', 'failed', 'cancelled'])) {
            throw new \Exception(__('Migration cannot be cancelled', 'wp-site-migration'));
        }
        
        Database::update_migration_status($migration_id, 'cancelled');
        
        $this->logger->info('Migration cancelled', ['migration_id' => $migration_id]);
    }
    
    /**
     * Schedule migration for background processing
     *
     * @param string $migration_id
     */
    private function schedule_migration($migration_id) {
        // Use WordPress cron for background processing
        wp_schedule_single_event(time(), 'wsm_process_migration', [$migration_id]);
    }
    
    /**
     * Update migration progress
     *
     * @param string $migration_id
     * @param int $step
     * @param string $step_name
     */
    private function update_progress($migration_id, $step, $step_name) {
        $progress = ($step / $this->get_total_steps()) * 100;
        
        Database::update_migration_status($migration_id, 'running', [
            'progress' => $progress,
            'current_step' => $step_name
        ]);
        
        $this->logger->info("Migration step: {$step_name}", [
            'migration_id' => $migration_id,
            'step' => $step,
            'progress' => $progress
        ]);
    }
    
    /**
     * Update URLs in database
     *
     * @param string $destination_url
     * @param string $migration_id
     */
    private function update_urls($destination_url, $migration_id) {
        // This would contain the logic to update URLs in the database
        // Implementation depends on the specific migration requirements
        $this->logger->info('Updating URLs', [
            'destination_url' => $destination_url,
            'migration_id' => $migration_id
        ]);
    }
    
    /**
     * Verify migration
     *
     * @param string $destination_url
     * @param string $migration_id
     */
    private function verify_migration($destination_url, $migration_id) {
        // This would contain verification logic
        $this->logger->info('Verifying migration', [
            'destination_url' => $destination_url,
            'migration_id' => $migration_id
        ]);
    }
    
    /**
     * Get total migration steps
     *
     * @return int
     */
    private function get_total_steps() {
        return 6; // export_db, export_files, import_db, import_files, update_urls, verify
    }
}
