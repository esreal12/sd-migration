<?php
/**
 * Database Class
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
 * Database utility class
 */
class Database {
    
    /**
     * Create plugin database tables
     */
    public static function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Migration jobs table
        $table_name = $wpdb->prefix . 'wsm_migrations';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            migration_id varchar(36) NOT NULL,
            source_url varchar(255) NOT NULL,
            destination_url varchar(255) NOT NULL,
            status varchar(20) NOT NULL DEFAULT 'pending',
            progress int(3) NOT NULL DEFAULT 0,
            total_steps int(3) NOT NULL DEFAULT 0,
            current_step varchar(50) DEFAULT NULL,
            error_message text DEFAULT NULL,
            migration_data longtext DEFAULT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            completed_at datetime DEFAULT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY migration_id (migration_id),
            KEY status (status),
            KEY created_at (created_at)
        ) $charset_collate;";
        
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
        
        // Migration logs table
        $logs_table = $wpdb->prefix . 'wsm_migration_logs';
        
        $sql_logs = "CREATE TABLE $logs_table (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            migration_id varchar(36) NOT NULL,
            level varchar(20) NOT NULL,
            message text NOT NULL,
            context longtext DEFAULT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY migration_id (migration_id),
            KEY level (level),
            KEY created_at (created_at)
        ) $charset_collate;";
        
        dbDelta($sql_logs);
    }
    
    /**
     * Drop plugin database tables
     */
    public static function drop_tables() {
        global $wpdb;
        
        $tables = [
            $wpdb->prefix . 'wsm_migrations',
            $wpdb->prefix . 'wsm_migration_logs'
        ];
        
        foreach ($tables as $table) {
            $wpdb->query("DROP TABLE IF EXISTS $table");
        }
    }
    
    /**
     * Get migration by ID
     *
     * @param string $migration_id
     * @return object|null
     */
    public static function get_migration($migration_id) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'wsm_migrations';
        
        return $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM $table_name WHERE migration_id = %s",
                $migration_id
            )
        );
    }
    
    /**
     * Create new migration record
     *
     * @param array $data
     * @return string Migration ID
     */
    public static function create_migration($data) {
        global $wpdb;
        
        $migration_id = wp_generate_uuid4();
        
        $table_name = $wpdb->prefix . 'wsm_migrations';
        
        $wpdb->insert(
            $table_name,
            [
                'migration_id' => $migration_id,
                'source_url' => $data['source_url'],
                'destination_url' => $data['destination_url'],
                'status' => 'pending',
                'migration_data' => wp_json_encode($data)
            ],
            [
                '%s', '%s', '%s', '%s', '%s'
            ]
        );
        
        return $migration_id;
    }
    
    /**
     * Update migration status
     *
     * @param string $migration_id
     * @param string $status
     * @param array $additional_data
     */
    public static function update_migration_status($migration_id, $status, $additional_data = []) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'wsm_migrations';
        
        $update_data = array_merge([
            'status' => $status,
            'updated_at' => current_time('mysql')
        ], $additional_data);
        
        if ($status === 'completed') {
            $update_data['completed_at'] = current_time('mysql');
        }
        
        $wpdb->update(
            $table_name,
            $update_data,
            ['migration_id' => $migration_id],
            null,
            ['%s']
        );
    }
    
    /**
     * Get migration logs
     *
     * @param string $migration_id
     * @param int $limit
     * @return array
     */
    public static function get_migration_logs($migration_id, $limit = 100) {
        global $wpdb;
        
        $logs_table = $wpdb->prefix . 'wsm_migration_logs';
        
        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $logs_table WHERE migration_id = %s ORDER BY created_at DESC LIMIT %d",
                $migration_id,
                $limit
            )
        );
    }
    
    /**
     * Add migration log entry
     *
     * @param string $migration_id
     * @param string $level
     * @param string $message
     * @param array $context
     */
    public static function add_migration_log($migration_id, $level, $message, $context = []) {
        global $wpdb;
        
        $logs_table = $wpdb->prefix . 'wsm_migration_logs';
        
        $wpdb->insert(
            $logs_table,
            [
                'migration_id' => $migration_id,
                'level' => $level,
                'message' => $message,
                'context' => wp_json_encode($context)
            ],
            ['%s', '%s', '%s', '%s']
        );
    }
    
    /**
     * Get recent migrations
     *
     * @param int $limit
     * @return array
     */
    public static function get_recent_migrations($limit = 10) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'wsm_migrations';
        
        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $table_name ORDER BY created_at DESC LIMIT %d",
                $limit
            )
        );
    }
}
