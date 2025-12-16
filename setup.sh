#!/bin/bash

# Farmers Portal Setup Script

echo "================================"
echo "Farmers Portal Setup"
echo "================================"
echo ""

# Check if composer is installed
if ! command -v composer &> /dev/null; then
    echo "Error: Composer is not installed. Please install Composer first."
    exit 1
fi

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "Error: PHP is not installed. Please install PHP 8.1 or higher."
    exit 1
fi

echo "Installing Composer dependencies..."
composer install --no-interaction

echo ""
echo "Setting up environment file..."
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
    echo "Environment file created. Please configure your database settings in .env"
else
    echo ".env file already exists"
fi

echo ""
echo "Database Setup:"
echo "Please ensure you have created a MySQL database and configured it in .env file"
echo ""
read -p "Have you configured the database in .env? (y/n): " -n 1 -r
echo ""

if [[ $REPLY =~ ^[Yy]$ ]]; then
    echo "Running migrations..."
    php artisan migrate:fresh --seed
    
    if [ $? -eq 0 ]; then
        echo ""
        echo "Creating storage link..."
        php artisan storage:link
        
        echo ""
        echo "================================"
        echo "Setup completed successfully!"
        echo "================================"
        echo ""
        echo "Demo Accounts:"
        echo "  Admin:    admin@example.com / password"
        echo "  Seller:   seller@example.com / password"
        echo "  Customer: customer@example.com / password"
        echo ""
        echo "Start the development server with:"
        echo "  php artisan serve"
        echo ""
    else
        echo ""
        echo "Error: Migration failed. Please check your database configuration."
        exit 1
    fi
else
    echo ""
    echo "Please configure your database in .env file and run this script again."
    echo "Or manually run:"
    echo "  php artisan migrate:fresh --seed"
    echo "  php artisan storage:link"
fi
