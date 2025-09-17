#!/bin/bash

# WordPress Site Migration Plugin - Installation Script
# =====================================================

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Functions
print_header() {
    echo -e "${BLUE}================================${NC}"
    echo -e "${BLUE}WordPress Site Migration Plugin${NC}"
    echo -e "${BLUE}Installation Script${NC}"
    echo -e "${BLUE}================================${NC}"
    echo
}

print_success() {
    echo -e "${GREEN}✓${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}⚠${NC} $1"
}

print_error() {
    echo -e "${RED}✗${NC} $1"
}

print_info() {
    echo -e "${BLUE}ℹ${NC} $1"
}

# Check if running from correct directory
if [ ! -f "wp-site-migration.php" ]; then
    print_error "Please run this script from the plugin root directory"
    exit 1
fi

print_header

# Check system requirements
print_info "Checking system requirements..."

# Check PHP version
if command -v php &> /dev/null; then
    PHP_VERSION=$(php -r "echo PHP_VERSION;")
    PHP_MAJOR=$(echo $PHP_VERSION | cut -d. -f1)
    PHP_MINOR=$(echo $PHP_VERSION | cut -d. -f2)
    
    if [ $PHP_MAJOR -ge 8 ] || ([ $PHP_MAJOR -eq 7 ] && [ $PHP_MINOR -ge 4 ]); then
        print_success "PHP version: $PHP_VERSION"
    else
        print_error "PHP 7.4+ required, found: $PHP_VERSION"
        exit 1
    fi
else
    print_error "PHP not found. Please install PHP 7.4 or higher."
    exit 1
fi

# Check Node.js version
if command -v node &> /dev/null; then
    NODE_VERSION=$(node --version | cut -d'v' -f2)
    NODE_MAJOR=$(echo $NODE_VERSION | cut -d. -f1)
    
    if [ $NODE_MAJOR -ge 16 ]; then
        print_success "Node.js version: $NODE_VERSION"
    else
        print_warning "Node.js 16+ recommended, found: $NODE_VERSION"
    fi
else
    print_warning "Node.js not found. Some features may not work properly."
fi

# Check Composer
if command -v composer &> /dev/null; then
    COMPOSER_VERSION=$(composer --version | cut -d' ' -f3)
    print_success "Composer version: $COMPOSER_VERSION"
else
    print_warning "Composer not found. PHP dependencies will not be installed."
fi

echo

# Install PHP dependencies
if command -v composer &> /dev/null; then
    print_info "Installing PHP dependencies..."
    if composer install --no-dev --optimize-autoloader; then
        print_success "PHP dependencies installed"
    else
        print_error "Failed to install PHP dependencies"
        exit 1
    fi
else
    print_warning "Skipping PHP dependencies (Composer not found)"
fi

# Install Node.js dependencies
if command -v npm &> /dev/null; then
    print_info "Installing Node.js dependencies..."
    if npm install; then
        print_success "Node.js dependencies installed"
    else
        print_error "Failed to install Node.js dependencies"
        exit 1
    fi
else
    print_warning "Skipping Node.js dependencies (npm not found)"
fi

# Build assets
if command -v npm &> /dev/null; then
    print_info "Building assets..."
    if npm run build; then
        print_success "Assets built successfully"
    else
        print_error "Failed to build assets"
        exit 1
    fi
else
    print_warning "Skipping asset build (npm not found)"
fi

# Set permissions
print_info "Setting file permissions..."
chmod 755 wp-site-migration.php
chmod -R 755 includes/
chmod -R 755 admin/
chmod -R 755 templates/
chmod -R 755 assets/
chmod -R 755 languages/

if [ -d "dist" ]; then
    chmod -R 755 dist/
fi

print_success "File permissions set"

# Create necessary directories
print_info "Creating necessary directories..."
mkdir -p languages
mkdir -p assets/dist
print_success "Directories created"

# Verify installation
print_info "Verifying installation..."

# Check main plugin file
if [ -f "wp-site-migration.php" ]; then
    print_success "Main plugin file found"
else
    print_error "Main plugin file missing"
    exit 1
fi

# Check autoloader
if [ -f "includes/class-autoloader.php" ]; then
    print_success "Autoloader found"
else
    print_error "Autoloader missing"
    exit 1
fi

# Check core classes
CORE_CLASSES=(
    "includes/Core/class-plugin.php"
    "includes/Admin/class-admin.php"
    "includes/Api/class-rest-api.php"
    "includes/Migration/class-migration-manager.php"
    "includes/Utils/class-logger.php"
    "includes/Utils/class-database.php"
)

for class in "${CORE_CLASSES[@]}"; do
    if [ -f "$class" ]; then
        print_success "Core class found: $class"
    else
        print_error "Core class missing: $class"
        exit 1
    fi
done

# Check templates
TEMPLATES=(
    "templates/admin/main.php"
)

for template in "${TEMPLATES[@]}"; do
    if [ -f "$template" ]; then
        print_success "Template found: $template"
    else
        print_error "Template missing: $template"
        exit 1
    fi
done

# Check assets
if [ -d "assets/dist" ] && [ "$(ls -A assets/dist)" ]; then
    print_success "Built assets found"
else
    print_warning "Built assets not found. Run 'npm run build' to create them."
fi

echo
print_success "Installation completed successfully!"
echo
print_info "Next steps:"
echo "1. Upload the plugin to your WordPress site"
echo "2. Activate the plugin in WordPress admin"
echo "3. Go to Tools > Site Migration to start using it"
echo
print_info "For development:"
echo "1. Run 'npm run dev' for development mode"
echo "2. Run 'composer run cs' to check code style"
echo "3. Run 'npm run lint' to check JavaScript style"
echo
print_info "Documentation:"
echo "- README.md: Overview and features"
echo "- INSTALL.md: Detailed installation guide"
echo "- CONTRIBUTING.md: Development guidelines"
echo
print_success "Happy migrating! 🚀"
