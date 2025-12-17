#!/usr/bin/bash
# Billing System Verification Script
# This script checks if all components are properly installed and configured

echo "================================"
echo "Billing System Verification"
echo "================================"
echo ""

# Check PHP
echo "✓ Checking PHP..."
if command -v php &> /dev/null; then
    PHP_VERSION=$(php -v | grep -oP 'PHP \K[^-]*' | head -1)
    echo "  PHP Version: $PHP_VERSION"
else
    echo "  ✗ PHP not found"
    exit 1
fi

echo ""

# Check if we're in the right directory
echo "✓ Checking project structure..."
if [ -f "composer.json" ] && [ -f "artisan" ]; then
    echo "  ✓ Project files found"
else
    echo "  ✗ Not in billing project directory"
    exit 1
fi

echo ""

# Check composer dependencies
echo "✓ Checking Composer dependencies..."
if [ -d "vendor" ]; then
    echo "  ✓ vendor/ directory exists"
else
    echo "  ⚠ vendor/ not found - running: composer install"
    composer install
fi

echo ""

# Check .env file
echo "✓ Checking .env configuration..."
if [ -f ".env" ]; then
    echo "  ✓ .env file exists"
else
    echo "  ✗ .env file not found - copying from .env.example"
    if [ -f ".env.example" ]; then
        cp .env.example .env
        echo "  ✓ .env created"
    else
        echo "  ✗ .env.example not found"
        exit 1
    fi
fi

echo ""

# Check app key
echo "✓ Checking APP_KEY..."
if grep -q "APP_KEY=base64:" .env; then
    echo "  ✓ APP_KEY is set"
else
    echo "  ⚠ APP_KEY not set - generating..."
    php artisan key:generate
fi

echo ""

# Check database configuration
echo "✓ Checking database configuration..."
if grep -q "DB_CONNECTION=mysql" .env; then
    echo "  ✓ MySQL configured"
else
    echo "  ⚠ Non-MySQL database configured"
fi

DB_HOST=$(grep "DB_HOST=" .env | cut -d '=' -f 2)
DB_NAME=$(grep "DB_DATABASE=" .env | cut -d '=' -f 2)
echo "  Database Host: $DB_HOST"
echo "  Database Name: $DB_NAME"

echo ""

# Check Laravel files
echo "✓ Checking Laravel structure..."
REQUIRED_DIRS=("app" "database" "routes" "resources" "storage" "public")
for dir in "${REQUIRED_DIRS[@]}"; do
    if [ -d "$dir" ]; then
        echo "  ✓ $dir/"
    else
        echo "  ✗ $dir/ missing"
    fi
done

echo ""

# Check migrations
echo "✓ Checking database migrations..."
MIGRATION_COUNT=$(ls -1 database/migrations/*.php 2>/dev/null | wc -l)
echo "  Found $MIGRATION_COUNT migration files"

if [ $MIGRATION_COUNT -lt 8 ]; then
    echo "  ⚠ Expected at least 8 migrations"
else
    echo "  ✓ Migrations look good"
fi

echo ""

# Check models
echo "✓ Checking models..."
MODELS=("User" "Invoice" "Payment" "Department" "Customer" "AuditLog" "Setting")
for model in "${MODELS[@]}"; do
    if [ -f "app/Models/$model.php" ]; then
        echo "  ✓ $model model exists"
    else
        echo "  ✗ $model model missing"
    fi
done

echo ""

# Check controllers
echo "✓ Checking controllers..."
CONTROLLERS=("AuthController" "InvoiceController" "PaymentController" "UserController" "AdminSettingsController" "ReportController")
for controller in "${CONTROLLERS[@]}"; do
    if [ -f "app/Http/Controllers/$controller.php" ]; then
        echo "  ✓ $controller exists"
    else
        echo "  ✗ $controller missing"
    fi
done

echo ""

# Check views
echo "✓ Checking views..."
VIEW_DIRS=("auth" "invoices" "payments" "users" "admin/settings")
for dir in "${VIEW_DIRS[@]}"; do
    if [ -d "resources/views/$dir" ]; then
        FILE_COUNT=$(ls -1 "resources/views/$dir"/*.blade.php 2>/dev/null | wc -l)
        echo "  ✓ $dir/ ($FILE_COUNT files)"
    else
        echo "  ⚠ $dir/ not found"
    fi
done

echo ""

# Check policies
echo "✓ Checking policies..."
POLICIES=("InvoicePolicy" "PaymentPolicy" "UserPolicy" "SettingPolicy")
for policy in "${POLICIES[@]}"; do
    if [ -f "app/Policies/$policy.php" ]; then
        echo "  ✓ $policy exists"
    else
        echo "  ✗ $policy missing"
    fi
done

echo ""

# Check documentation
echo "✓ Checking documentation..."
DOCS=("README.md" "GETTING_STARTED.md" "COMPLETE_GUIDE.md" "SYSTEM_STATUS.md" "ADMIN_FEATURES.md")
for doc in "${DOCS[@]}"; do
    if [ -f "$doc" ]; then
        echo "  ✓ $doc"
    else
        echo "  ⚠ $doc missing"
    fi
done

echo ""
echo "================================"
echo "✓ Verification Complete!"
echo "================================"
echo ""
echo "Next steps:"
echo "  1. Update .env with your database credentials"
echo "  2. Run: php artisan migrate --seed"
echo "  3. Run: php artisan serve"
echo "  4. Visit: http://localhost:8000"
echo "  5. Login with: admin@example.com / password"
echo ""
