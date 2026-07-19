#!/bin/bash

# LMS-Mini Deployment Script for Hostinger
# This script automates the deployment process for Hostinger hosting

set -e  # Exit on any error

echo "🚀 Starting LMS-Mini deployment for Hostinger..."

# Configuration
PROJECT_NAME="lms-mini"
BACKUP_DIR="backups"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if we're in the correct directory
if [ ! -f "artisan" ]; then
    print_error "artisan file not found. Please run this script from the Laravel project root."
    exit 1
fi

# Create backup directory if it doesn't exist
mkdir -p $BACKUP_DIR

print_status "Step 1: Creating backup..."
if [ -f ".env" ]; then
    cp .env "$BACKUP_DIR/.env_backup_$TIMESTAMP"
    print_status "Environment file backed up"
fi

print_status "Step 2: Setting up environment..."
# Copy production environment template if .env doesn't exist
if [ ! -f ".env" ]; then
    if [ -f ".env.production" ]; then
        cp .env.production .env
        print_warning "Copied .env.production to .env. Please update database credentials!"
    else
        print_error ".env file not found and no .env.production template available"
        exit 1
    fi
fi

print_status "Step 3: Installing/updating dependencies..."
# Install composer dependencies for production
if command -v composer &> /dev/null; then
    composer install --no-dev --optimize-autoloader --no-interaction
    print_status "Composer dependencies installed"
else
    print_error "Composer not found. Please install composer first."
    exit 1
fi

print_status "Step 4: Optimizing application..."
# Clear and cache configuration
php artisan config:clear
php artisan config:cache

# Clear and cache routes
php artisan route:clear
php artisan route:cache

# Clear and cache views
php artisan view:clear
php artisan view:cache

# Optimize autoloader
php artisan optimize

print_status "Step 5: Setting up storage..."
# Create storage link if it doesn't exist
if [ ! -L "public/storage" ]; then
    php artisan storage:link
    print_status "Storage link created"
fi

# Set proper permissions for storage and cache
chmod -R 775 storage
chmod -R 775 bootstrap/cache

print_status "Step 6: Database operations..."
# Run migrations
print_warning "Running database migrations. This may take a few minutes..."
php artisan migrate --force

# Ask if user wants to seed the database
read -p "Do you want to seed the database with sample data? (y/N): " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    print_status "Seeding database..."
    php artisan db:seed --force
    print_status "Database seeded successfully"
fi

print_status "Step 7: Security checks..."
# Generate app key if not set
if grep -q "APP_KEY=$" .env; then
    php artisan key:generate --force
    print_status "Application key generated"
fi

# Set proper file permissions
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod -R 775 storage bootstrap/cache

print_status "Step 8: Final optimizations..."
# Clear all caches one more time
php artisan optimize:clear
php artisan optimize

# Create deployment info file
cat > deployment_info.txt << EOF
Deployment Information
=====================
Date: $(date)
Version: $(git describe --tags --always 2>/dev/null || echo "Unknown")
Environment: Production
Hosting: Hostinger
PHP Version: $(php -v | head -n 1)

Post-deployment checklist:
- [ ] Update .env with correct database credentials
- [ ] Update .env with correct domain URL
- [ ] Configure SMTP email settings
- [ ] Test login functionality
- [ ] Verify file upload functionality
- [ ] Check all role-based dashboards
- [ ] Test database connectivity

Default credentials (change immediately):
- System Admin: admin@example.com / password
- Owner: owner@example.com / password
- Teacher: teacher@example.com / password
- Student: student@example.com / password
EOF

print_status "✅ Deployment completed successfully!"
echo
print_warning "Important next steps:"
echo "1. Update your .env file with correct database credentials"
echo "2. Update APP_URL in .env with your domain"
echo "3. Configure SMTP email settings"
echo "4. Change default passwords"
echo "5. Test the application thoroughly"
echo
print_status "Deployment info saved to: deployment_info.txt"
print_status "Backup created in: $BACKUP_DIR/"

# Display some useful information
echo
echo "📋 Quick Commands:"
echo "- View logs: tail -f storage/logs/laravel.log"
echo "- Clear cache: php artisan optimize:clear"
echo "- Run migrations: php artisan migrate"
echo "- Check routes: php artisan route:list"
echo
print_status "🎉 Your LMS-Mini application is ready!"

