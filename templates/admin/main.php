<?php
/**
 * Main Admin Template
 *
 * @package WSM
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap wsm-admin">
    <h1><?php esc_html_e('WordPress Site Migration', 'wp-site-migration'); ?></h1>
    
    <div class="wsm-migration-wizard" x-data="migrationWizard()">
        <!-- Progress Bar -->
        <div class="wsm-progress-bar" x-show="currentStep > 0">
            <div class="wsm-progress-fill" :style="`width: ${progress}%`"></div>
            <span class="wsm-progress-text" x-text="`${Math.round(progress)}%`"></span>
        </div>
        
        <!-- Step 1: Source Configuration -->
        <div class="wsm-step" x-show="currentStep === 1" x-transition>
            <h2><?php esc_html_e('Step 1: Source Site Configuration', 'wp-site-migration'); ?></h2>
            
            <div class="wsm-form-group">
                <label for="source-url"><?php esc_html_e('Source URL', 'wp-site-migration'); ?></label>
                <input 
                    type="url" 
                    id="source-url" 
                    x-model="sourceUrl" 
                    placeholder="https://source-site.com"
                    class="wsm-input"
                    required
                >
                <div class="wsm-help-text">
                    <?php esc_html_e('Enter the URL of the site you want to migrate from.', 'wp-site-migration'); ?>
                </div>
            </div>
            
            <div class="wsm-form-group">
                <label for="source-username"><?php esc_html_e('Username', 'wp-site-migration'); ?></label>
                <input 
                    type="text" 
                    id="source-username" 
                    x-model="sourceCredentials.username" 
                    class="wsm-input"
                    placeholder="<?php esc_attr_e('Admin username', 'wp-site-migration'); ?>"
                >
            </div>
            
            <div class="wsm-form-group">
                <label for="source-password"><?php esc_html_e('Password', 'wp-site-migration'); ?></label>
                <input 
                    type="password" 
                    id="source-password" 
                    x-model="sourceCredentials.password" 
                    class="wsm-input"
                    placeholder="<?php esc_attr_e('Admin password', 'wp-site-migration'); ?>"
                >
            </div>
            
            <div class="wsm-form-actions">
                <button 
                    type="button" 
                    @click="testSourceConnection()" 
                    :disabled="testingConnection || !sourceUrl"
                    class="wsm-btn wsm-btn-secondary"
                >
                    <span x-show="!testingConnection"><?php esc_html_e('Test Connection', 'wp-site-migration'); ?></span>
                    <span x-show="testingConnection"><?php esc_html_e('Testing...', 'wp-site-migration'); ?></span>
                </button>
                
                <button 
                    type="button" 
                    @click="nextStep()" 
                    :disabled="!sourceConnectionValid"
                    class="wsm-btn wsm-btn-primary"
                >
                    <?php esc_html_e('Next Step', 'wp-site-migration'); ?>
                </button>
            </div>
        </div>
        
        <!-- Step 2: Destination Configuration -->
        <div class="wsm-step" x-show="currentStep === 2" x-transition>
            <h2><?php esc_html_e('Step 2: Destination Site Configuration', 'wp-site-migration'); ?></h2>
            
            <div class="wsm-form-group">
                <label for="destination-url"><?php esc_html_e('Destination URL', 'wp-site-migration'); ?></label>
                <input 
                    type="url" 
                    id="destination-url" 
                    x-model="destinationUrl" 
                    placeholder="https://destination-site.com"
                    class="wsm-input"
                    required
                >
                <div class="wsm-help-text">
                    <?php esc_html_e('Enter the URL of the site you want to migrate to.', 'wp-site-migration'); ?>
                </div>
            </div>
            
            <div class="wsm-form-group">
                <label for="destination-username"><?php esc_html_e('Username', 'wp-site-migration'); ?></label>
                <input 
                    type="text" 
                    id="destination-username" 
                    x-model="destinationCredentials.username" 
                    class="wsm-input"
                    placeholder="<?php esc_attr_e('Admin username', 'wp-site-migration'); ?>"
                >
            </div>
            
            <div class="wsm-form-group">
                <label for="destination-password"><?php esc_html_e('Password', 'wp-site-migration'); ?></label>
                <input 
                    type="password" 
                    id="destination-password" 
                    x-model="destinationCredentials.password" 
                    class="wsm-input"
                    placeholder="<?php esc_attr_e('Admin password', 'wp-site-migration'); ?>"
                >
            </div>
            
            <div class="wsm-form-actions">
                <button 
                    type="button" 
                    @click="prevStep()" 
                    class="wsm-btn wsm-btn-secondary"
                >
                    <?php esc_html_e('Previous', 'wp-site-migration'); ?>
                </button>
                
                <button 
                    type="button" 
                    @click="testDestinationConnection()" 
                    :disabled="testingConnection || !destinationUrl"
                    class="wsm-btn wsm-btn-secondary"
                >
                    <span x-show="!testingConnection"><?php esc_html_e('Test Connection', 'wp-site-migration'); ?></span>
                    <span x-show="testingConnection"><?php esc_html_e('Testing...', 'wp-site-migration'); ?></span>
                </button>
                
                <button 
                    type="button" 
                    @click="nextStep()" 
                    :disabled="!destinationConnectionValid"
                    class="wsm-btn wsm-btn-primary"
                >
                    <?php esc_html_e('Next Step', 'wp-site-migration'); ?>
                </button>
            </div>
        </div>
        
        <!-- Step 3: Migration Options -->
        <div class="wsm-step" x-show="currentStep === 3" x-transition>
            <h2><?php esc_html_e('Step 3: Migration Options', 'wp-site-migration'); ?></h2>
            
            <div class="wsm-options-grid">
                <div class="wsm-option-card">
                    <h3><?php esc_html_e('Database', 'wp-site-migration'); ?></h3>
                    <label class="wsm-checkbox">
                        <input type="checkbox" x-model="options.includeDatabase" checked>
                        <span class="wsm-checkbox-text"><?php esc_html_e('Migrate database', 'wp-site-migration'); ?></span>
                    </label>
                </div>
                
                <div class="wsm-option-card">
                    <h3><?php esc_html_e('Files', 'wp-site-migration'); ?></h3>
                    <label class="wsm-checkbox">
                        <input type="checkbox" x-model="options.includeFiles" checked>
                        <span class="wsm-checkbox-text"><?php esc_html_e('Migrate files', 'wp-site-migration'); ?></span>
                    </label>
                </div>
                
                <div class="wsm-option-card">
                    <h3><?php esc_html_e('Users', 'wp-site-migration'); ?></h3>
                    <label class="wsm-checkbox">
                        <input type="checkbox" x-model="options.includeUsers" checked>
                        <span class="wsm-checkbox-text"><?php esc_html_e('Migrate users', 'wp-site-migration'); ?></span>
                    </label>
                </div>
                
                <div class="wsm-option-card">
                    <h3><?php esc_html_e('Settings', 'wp-site-migration'); ?></h3>
                    <label class="wsm-checkbox">
                        <input type="checkbox" x-model="options.includeSettings" checked>
                        <span class="wsm-checkbox-text"><?php esc_html_e('Migrate settings', 'wp-site-migration'); ?></span>
                    </label>
                </div>
            </div>
            
            <div class="wsm-form-actions">
                <button 
                    type="button" 
                    @click="prevStep()" 
                    class="wsm-btn wsm-btn-secondary"
                >
                    <?php esc_html_e('Previous', 'wp-site-migration'); ?>
                </button>
                
                <button 
                    type="button" 
                    @click="nextStep()" 
                    class="wsm-btn wsm-btn-primary"
                >
                    <?php esc_html_e('Next Step', 'wp-site-migration'); ?>
                </button>
            </div>
        </div>
        
        <!-- Step 4: Review & Start -->
        <div class="wsm-step" x-show="currentStep === 4" x-transition>
            <h2><?php esc_html_e('Step 4: Review & Start Migration', 'wp-site-migration'); ?></h2>
            
            <div class="wsm-review-summary">
                <div class="wsm-review-item">
                    <strong><?php esc_html_e('Source:', 'wp-site-migration'); ?></strong>
                    <span x-text="sourceUrl"></span>
                </div>
                <div class="wsm-review-item">
                    <strong><?php esc_html_e('Destination:', 'wp-site-migration'); ?></strong>
                    <span x-text="destinationUrl"></span>
                </div>
                <div class="wsm-review-item">
                    <strong><?php esc_html_e('Options:', 'wp-site-migration'); ?></strong>
                    <span x-text="getSelectedOptions()"></span>
                </div>
            </div>
            
            <div class="wsm-warning-box">
                <h4><?php esc_html_e('Important Notes:', 'wp-site-migration'); ?></h4>
                <ul>
                    <li><?php esc_html_e('This process may take several minutes depending on your site size.', 'wp-site-migration'); ?></li>
                    <li><?php esc_html_e('The destination site will be temporarily unavailable during migration.', 'wp-site-migration'); ?></li>
                    <li><?php esc_html_e('A backup will be created automatically before starting.', 'wp-site-migration'); ?></li>
                </ul>
            </div>
            
            <div class="wsm-form-actions">
                <button 
                    type="button" 
                    @click="prevStep()" 
                    class="wsm-btn wsm-btn-secondary"
                >
                    <?php esc_html_e('Previous', 'wp-site-migration'); ?>
                </button>
                
                <button 
                    type="button" 
                    @click="startMigration()" 
                    :disabled="migrationInProgress"
                    class="wsm-btn wsm-btn-primary wsm-btn-danger"
                >
                    <span x-show="!migrationInProgress"><?php esc_html_e('Start Migration', 'wp-site-migration'); ?></span>
                    <span x-show="migrationInProgress"><?php esc_html_e('Migration in Progress...', 'wp-site-migration'); ?></span>
                </button>
            </div>
        </div>
        
        <!-- Step 5: Migration Progress -->
        <div class="wsm-step" x-show="currentStep === 5" x-transition>
            <h2><?php esc_html_e('Migration in Progress', 'wp-site-migration'); ?></h2>
            
            <div class="wsm-migration-progress">
                <div class="wsm-progress-circle" :class="`wsm-progress-${migrationStatus}`">
                    <div class="wsm-progress-percentage" x-text="`${Math.round(migrationProgress)}%`"></div>
                </div>
                
                <div class="wsm-migration-status">
                    <h3 x-text="getStatusText()"></h3>
                    <p x-text="currentStepText"></p>
                </div>
            </div>
            
            <div class="wsm-migration-logs" x-show="migrationLogs.length > 0">
                <h4><?php esc_html_e('Migration Logs:', 'wp-site-migration'); ?></h4>
                <div class="wsm-log-container">
                    <div 
                        class="wsm-log-entry" 
                        :class="`wsm-log-${log.level}`"
                        x-for="log in migrationLogs" 
                        :key="log.id"
                    >
                        <span class="wsm-log-time" x-text="log.created_at"></span>
                        <span class="wsm-log-message" x-text="log.message"></span>
                    </div>
                </div>
            </div>
            
            <div class="wsm-form-actions" x-show="migrationStatus === 'completed' || migrationStatus === 'failed'">
                <button 
                    type="button" 
                    @click="resetWizard()" 
                    class="wsm-btn wsm-btn-primary"
                >
                    <?php esc_html_e('Start New Migration', 'wp-site-migration'); ?>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function migrationWizard() {
    return {
        currentStep: 1,
        progress: 0,
        sourceUrl: '',
        destinationUrl: '',
        sourceCredentials: { username: '', password: '' },
        destinationCredentials: { username: '', password: '' },
        sourceConnectionValid: false,
        destinationConnectionValid: false,
        testingConnection: false,
        migrationInProgress: false,
        migrationStatus: 'pending',
        migrationProgress: 0,
        migrationLogs: [],
        currentStepText: '',
        options: {
            includeDatabase: true,
            includeFiles: true,
            includeUsers: true,
            includeSettings: true
        },
        
        nextStep() {
            if (this.currentStep < 5) {
                this.currentStep++;
                this.updateProgress();
            }
        },
        
        prevStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
                this.updateProgress();
            }
        },
        
        updateProgress() {
            this.progress = (this.currentStep / 5) * 100;
        },
        
        async testSourceConnection() {
            this.testingConnection = true;
            try {
                const response = await fetch(wsmAdmin.restUrl + 'test-connection', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': wsmAdmin.nonce
                    },
                    body: JSON.stringify({
                        url: this.sourceUrl,
                        type: 'source'
                    })
                });
                
                const data = await response.json();
                this.sourceConnectionValid = data.success;
                
                if (!data.success) {
                    alert(data.message);
                }
            } catch (error) {
                console.error('Connection test failed:', error);
                alert('Connection test failed');
            } finally {
                this.testingConnection = false;
            }
        },
        
        async testDestinationConnection() {
            this.testingConnection = true;
            try {
                const response = await fetch(wsmAdmin.restUrl + 'test-connection', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': wsmAdmin.nonce
                    },
                    body: JSON.stringify({
                        url: this.destinationUrl,
                        type: 'destination'
                    })
                });
                
                const data = await response.json();
                this.destinationConnectionValid = data.success;
                
                if (!data.success) {
                    alert(data.message);
                }
            } catch (error) {
                console.error('Connection test failed:', error);
                alert('Connection test failed');
            } finally {
                this.testingConnection = false;
            }
        },
        
        async startMigration() {
            if (!confirm(wsmAdmin.strings.confirmMigration)) {
                return;
            }
            
            this.migrationInProgress = true;
            this.currentStep = 5;
            this.migrationStatus = 'running';
            
            try {
                const response = await fetch(wsmAdmin.restUrl + 'migrate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': wsmAdmin.nonce
                    },
                    body: JSON.stringify({
                        source_url: this.sourceUrl,
                        destination_url: this.destinationUrl,
                        options: this.options
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.migrationId = data.data.migration_id;
                    this.pollMigrationStatus();
                } else {
                    alert(data.message);
                    this.migrationInProgress = false;
                }
            } catch (error) {
                console.error('Migration start failed:', error);
                alert('Migration start failed');
                this.migrationInProgress = false;
            }
        },
        
        async pollMigrationStatus() {
            if (!this.migrationId) return;
            
            try {
                const response = await fetch(wsmAdmin.restUrl + 'migration/' + this.migrationId, {
                    headers: {
                        'X-WP-Nonce': wsmAdmin.nonce
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    const migration = data.data;
                    this.migrationStatus = migration.status;
                    this.migrationProgress = migration.progress;
                    this.currentStepText = migration.current_step || '';
                    
                    if (migration.status === 'running') {
                        setTimeout(() => this.pollMigrationStatus(), 2000);
                    } else {
                        this.migrationInProgress = false;
                        this.loadMigrationLogs();
                    }
                }
            } catch (error) {
                console.error('Status check failed:', error);
            }
        },
        
        async loadMigrationLogs() {
            if (!this.migrationId) return;
            
            try {
                const response = await fetch(wsmAdmin.restUrl + 'migration/' + this.migrationId + '/logs', {
                    headers: {
                        'X-WP-Nonce': wsmAdmin.nonce
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.migrationLogs = data.data.reverse();
                }
            } catch (error) {
                console.error('Logs load failed:', error);
            }
        },
        
        getSelectedOptions() {
            const selected = [];
            if (this.options.includeDatabase) selected.push('Database');
            if (this.options.includeFiles) selected.push('Files');
            if (this.options.includeUsers) selected.push('Users');
            if (this.options.includeSettings) selected.push('Settings');
            return selected.join(', ');
        },
        
        getStatusText() {
            const statusMap = {
                'pending': '<?php esc_html_e('Pending', 'wp-site-migration'); ?>',
                'running': '<?php esc_html_e('Running', 'wp-site-migration'); ?>',
                'completed': '<?php esc_html_e('Completed', 'wp-site-migration'); ?>',
                'failed': '<?php esc_html_e('Failed', 'wp-site-migration'); ?>',
                'cancelled': '<?php esc_html_e('Cancelled', 'wp-site-migration'); ?>'
            };
            return statusMap[this.migrationStatus] || this.migrationStatus;
        },
        
        resetWizard() {
            this.currentStep = 1;
            this.progress = 0;
            this.sourceUrl = '';
            this.destinationUrl = '';
            this.sourceCredentials = { username: '', password: '' };
            this.destinationCredentials = { username: '', password: '' };
            this.sourceConnectionValid = false;
            this.destinationConnectionValid = false;
            this.migrationInProgress = false;
            this.migrationStatus = 'pending';
            this.migrationProgress = 0;
            this.migrationLogs = [];
            this.currentStepText = '';
            this.migrationId = null;
        }
    }
}
</script>
