# WordPress Site Migration Plugin - Installation Guide

## 📋 Requirements

### Minimum Requirements
- **WordPress**: 6.0 or higher
- **PHP**: 8.0 or higher
- **MySQL**: 5.7 or higher
- **Memory**: 256MB minimum (512MB recommended)
- **Disk Space**: 100MB for plugin + migration files

### Recommended Requirements
- **WordPress**: 6.4 or higher
- **PHP**: 8.1 or higher
- **MySQL**: 8.0 or higher
- **Memory**: 512MB or higher
- **Disk Space**: 1GB or more for large migrations

## 🚀 Installation

### Method 1: WordPress Admin (Recommended)

1. **Download the plugin**
   - Download the latest release from GitHub
   - Or install directly from WordPress.org (when available)

2. **Upload to WordPress**
   - Go to `Plugins > Add New > Upload Plugin`
   - Choose the plugin ZIP file
   - Click "Install Now"

3. **Activate the plugin**
   - Click "Activate Plugin" after installation
   - The plugin will be available under `Tools > Site Migration`

### Method 2: Manual Installation

1. **Download and extract**
   ```bash
   # Clone the repository
   git clone https://github.com/esreal/sd-migration.git
   
   # Or download and extract the ZIP file
   unzip wp-site-migration.zip
   ```

2. **Upload to WordPress**
   ```bash
   # Copy to WordPress plugins directory
   cp -r wp-site-migration /path/to/wordpress/wp-content/plugins/
   ```

3. **Activate via WordPress Admin**
   - Go to `Plugins > Installed Plugins`
   - Find "WordPress Site Migration"
   - Click "Activate"

### Method 3: WP-CLI

```bash
# Install via WP-CLI
wp plugin install /path/to/wp-site-migration.zip --activate

# Or if installed from directory
wp plugin install /path/to/wp-site-migration --activate
```

## ⚙️ Configuration

### Initial Setup

1. **Access the plugin**
   - Go to `Tools > Site Migration` in WordPress admin
   - Or navigate to `wp-admin/admin.php?page=wp-site-migration`

2. **Configure settings**
   - Go to `Settings` tab
   - Adjust memory limits and timeouts as needed
   - Enable/disable logging and rollback features

### Server Configuration

#### PHP Configuration

Add to your `php.ini` or `.htaccess`:

```ini
# Memory and execution time
memory_limit = 512M
max_execution_time = 300
max_input_time = 300

# File upload limits
upload_max_filesize = 100M
post_max_size = 100M

# MySQL settings
mysqli.default_socket = /path/to/mysql.sock
```

#### WordPress Configuration

Add to `wp-config.php`:

```php
// Increase memory limit
define('WP_MEMORY_LIMIT', '512M');

// Enable debugging (optional)
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);

// Increase max execution time
ini_set('max_execution_time', 300);
```

#### Web Server Configuration

##### Apache (.htaccess)

```apache
# Increase timeout
Timeout 300

# Enable compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>
```

##### Nginx

```nginx
# Increase timeout
proxy_read_timeout 300;
proxy_connect_timeout 300;
proxy_send_timeout 300;

# Enable compression
gzip on;
gzip_vary on;
gzip_min_length 1024;
gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;
```

## 🔧 Development Setup

### Prerequisites

- Node.js 16.0+
- Composer
- Git

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/esreal/sd-migration.git
   cd sd-migration
   ```

2. **Install dependencies**
   ```bash
   # PHP dependencies
   composer install
   
   # Node.js dependencies
   npm install
   ```

3. **Build assets**
   ```bash
   # Development build
   npm run dev
   
   # Production build
   npm run build
   ```

4. **Run code quality checks**
   ```bash
   # PHP
   composer run cs
   composer run cs:fix
   
   # JavaScript/TypeScript
   npm run lint
   npm run lint:fix
   
   # SCSS
   npm run stylelint
   npm run stylelint:fix
   ```

## 🧪 Testing

### Unit Tests

```bash
# Run PHP tests
composer run test

# Run JavaScript tests
npm test
```

### Manual Testing

1. **Test migration process**
   - Create a test WordPress site
   - Install the plugin
   - Perform a test migration
   - Verify all data is migrated correctly

2. **Test error handling**
   - Test with invalid URLs
   - Test with insufficient permissions
   - Test with large files
   - Test network interruptions

## 🚨 Troubleshooting

### Common Issues

#### Memory Limit Errors

**Error**: `Fatal error: Allowed memory size exhausted`

**Solution**:
```php
// In wp-config.php
define('WP_MEMORY_LIMIT', '512M');

// In php.ini
memory_limit = 512M
```

#### Execution Time Errors

**Error**: `Maximum execution time exceeded`

**Solution**:
```php
// In wp-config.php
ini_set('max_execution_time', 300);

// In php.ini
max_execution_time = 300
```

#### Database Connection Errors

**Error**: `Error establishing database connection`

**Solution**:
- Verify database credentials
- Check database server status
- Ensure database user has proper permissions
- Check network connectivity

#### File Permission Errors

**Error**: `Permission denied` or `Cannot create directory`

**Solution**:
```bash
# Set proper permissions
chmod 755 /path/to/wordpress/wp-content/
chmod 755 /path/to/wordpress/wp-content/uploads/
chown -R www-data:www-data /path/to/wordpress/wp-content/
```

#### Large File Upload Errors

**Error**: `File too large` or `Upload failed`

**Solution**:
```ini
# In php.ini
upload_max_filesize = 100M
post_max_size = 100M
max_file_uploads = 20
```

### Debug Mode

Enable debug mode for detailed error information:

```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

// Check logs
tail -f /path/to/wordpress/wp-content/debug.log
```

### Plugin Logs

Check plugin-specific logs:

```bash
# Check migration logs
tail -f /path/to/wordpress/wp-content/uploads/wsm-logs/migration.log

# Check error logs
grep "WSM" /path/to/wordpress/wp-content/debug.log
```

## 📞 Support

### Getting Help

1. **Check Documentation**
   - README.md for overview
   - CONTRIBUTING.md for development
   - GitHub Issues for known problems

2. **Report Issues**
   - GitHub Issues for bug reports
   - Include error messages and logs
   - Provide system information

3. **Community Support**
   - GitHub Discussions for questions
   - WordPress.org support forums
   - Stack Overflow with `wordpress-site-migration` tag

### System Information

When reporting issues, include:

- WordPress version
- PHP version
- MySQL version
- Plugin version
- Server information
- Error messages
- Debug logs

## 🔄 Updates

### Automatic Updates

The plugin supports automatic updates through WordPress:

1. Go to `Dashboard > Updates`
2. Check for plugin updates
3. Click "Update Now" when available

### Manual Updates

1. Download the latest version
2. Deactivate the current plugin
3. Replace the plugin files
4. Reactivate the plugin

### Backup Before Updates

Always backup your site before updating:

```bash
# Database backup
wp db export backup-$(date +%Y%m%d).sql

# Files backup
tar -czf backup-$(date +%Y%m%d).tar.gz /path/to/wordpress/
```

## 🗑️ Uninstallation

### Complete Removal

1. **Deactivate the plugin**
   - Go to `Plugins > Installed Plugins`
   - Click "Deactivate" for the plugin

2. **Remove plugin files**
   ```bash
   rm -rf /path/to/wordpress/wp-content/plugins/wp-site-migration/
   ```

3. **Clean up database** (optional)
   ```sql
   -- Remove plugin tables
   DROP TABLE IF EXISTS wp_wsm_migrations;
   DROP TABLE IF EXISTS wp_wsm_migration_logs;
   
   -- Remove plugin options
   DELETE FROM wp_options WHERE option_name LIKE 'wsm_%';
   DELETE FROM wp_options WHERE option_name LIKE '_transient_wsm_%';
   ```

4. **Clean up files** (optional)
   ```bash
   # Remove temporary files
   rm -rf /path/to/wordpress/wp-content/uploads/wsm-temp/
   rm -rf /path/to/wordpress/wp-content/uploads/wsm-logs/
   ```

## ✅ Verification

After installation, verify everything is working:

1. **Check plugin status**
   - Go to `Plugins > Installed Plugins`
   - Ensure plugin is active
   - Check for any error messages

2. **Test admin interface**
   - Go to `Tools > Site Migration`
   - Verify all pages load correctly
   - Test connection validation

3. **Check file permissions**
   - Ensure uploads directory is writable
   - Check plugin directory permissions

4. **Test basic functionality**
   - Run a test migration
   - Check logs are being created
   - Verify database tables exist

## 🎉 Success!

If everything is working correctly, you should see:

- Plugin listed as active in WordPress admin
- "Site Migration" menu item under Tools
- No error messages in debug logs
- All admin pages loading properly

You're now ready to start migrating WordPress sites! 🚀
