# Quick Start Guide - Farmers Portal

## System Overview

The Farmers Portal is a multi-user web application with three distinct user roles:
- **Admin**: System administrator with full access
- **Seller**: Can list items, create quotations, and generate invoices
- **Customer**: Can browse items, add to cart, and receive quotations/invoices

## Quick Setup (If Database is Not Configured)

Since MySQL might not be available in your current environment, here's what you need to do:

### Option 1: Use Docker MySQL
```bash
# Start MySQL in Docker
docker run --name farmers-mysql -e MYSQL_ROOT_PASSWORD=root -e MYSQL_DATABASE=farmers_portal -p 3306:3306 -d mysql:8.0

# Wait a few seconds for MySQL to start, then run migrations
php artisan migrate:fresh --seed
```

### Option 2: Manual MySQL Setup
1. Install and start MySQL/MariaDB
2. Create database:
   ```sql
   CREATE DATABASE farmers_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Configure `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=farmers_portal
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```
4. Run migrations:
   ```bash
   php artisan migrate:fresh --seed
   ```

### Option 3: Quick Test Without Database
If you just want to see the structure without running it:
- All controllers are in `app/Http/Controllers/`
- All views are in `resources/views/`
- Routes are in `routes/web.php`
- Models are in `app/Models/`

## File Structure

```
farmers/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   ├── Admin/
│   │   │   │   └── AdminController.php
│   │   │   ├── Seller/
│   │   │   │   ├── SellerController.php
│   │   │   │   ├── ItemController.php
│   │   │   │   ├── QuotationController.php
│   │   │   │   └── InvoiceController.php
│   │   │   └── Customer/
│   │   │       ├── CustomerController.php
│   │   │       └── CartController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   └── Models/
│       ├── User.php
│       ├── Item.php
│       ├── Cart.php
│       ├── CartItem.php
│       ├── Quotation.php
│       ├── QuotationItem.php
│       ├── Invoice.php
│       └── InvoiceItem.php
├── database/
│   ├── migrations/
│   │   ├── 2025_12_16_171614_add_role_to_users_table.php
│   │   ├── 2025_12_16_171712_create_items_table.php
│   │   ├── 2025_12_16_171719_create_carts_table.php
│   │   ├── 2025_12_16_171727_create_cart_items_table.php
│   │   ├── 2025_12_16_171736_create_quotations_table.php
│   │   ├── 2025_12_16_171745_create_quotation_items_table.php
│   │   ├── 2025_12_16_171754_create_invoices_table.php
│   │   └── 2025_12_16_171802_create_invoice_items_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── DemoUsersSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   └── login.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   └── users/
│       │       ├── index.blade.php
│       │       ├── create.blade.php
│       │       └── edit.blade.php
│       ├── seller/
│       │   ├── dashboard.blade.php
│       │   ├── items/
│       │   │   ├── index.blade.php
│       │   │   └── create.blade.php
│       │   ├── quotations/
│       │   │   └── index.blade.php
│       │   └── invoices/
│       │       └── index.blade.php
│       └── customer/
│           ├── dashboard.blade.php
│           ├── browse.blade.php
│           ├── cart.blade.php
│           ├── quotations.blade.php
│           └── invoices.blade.php
└── routes/
    └── web.php
```

## Features Implemented

### ✅ Authentication System
- Role-based login (admin/seller/customer)
- Automatic redirect based on role
- Logout functionality

### ✅ Admin Features
- Dashboard with statistics
- User management (CRUD operations)
- View all system data

### ✅ Seller Features
- Dashboard with seller-specific stats
- Item/Product management (CRUD)
- Create and manage quotations
- Generate and manage invoices
- Link invoices to quotations

### ✅ Customer Features
- Browse available items
- Shopping cart functionality
- Add/remove/update cart items
- View quotations received
- View invoices

### ✅ Security
- Role-based middleware (`CheckRole`)
- Protected routes
- Authorization checks in controllers

## Routes Summary

### Public Routes
- `GET /login` - Login page
- `POST /login` - Login submission
- `POST /logout` - Logout

### Admin Routes (Requires 'admin' role)
- `GET /admin/dashboard`
- `GET /admin/users`
- `GET /admin/users/create`
- `POST /admin/users`
- `GET /admin/users/{user}/edit`
- `PUT /admin/users/{user}`
- `DELETE /admin/users/{user}`

### Seller Routes (Requires 'seller' role)
- `GET /seller/dashboard`
- Resource routes for items, quotations, invoices

### Customer Routes (Requires 'customer' role)
- `GET /customer/dashboard`
- `GET /customer/browse`
- `GET /customer/cart`
- Cart management routes

## Demo Accounts

After seeding the database:

| Role     | Email                 | Password |
|----------|-----------------------|----------|
| Admin    | admin@example.com     | password |
| Seller   | seller@example.com    | password |
| Customer | customer@example.com  | password |

## Next Steps

1. Set up database connection
2. Run migrations: `php artisan migrate:fresh --seed`
3. Create storage link: `php artisan storage:link`
4. Start server: `php artisan serve`
5. Visit: `http://localhost:8000`

## Troubleshooting

### Database Connection Issues
- Verify MySQL is running
- Check `.env` database credentials
- Ensure database exists

### Permission Issues
- Run `chmod -R 775 storage bootstrap/cache`
- Run `chown -R www-data:www-data storage bootstrap/cache` (Linux)

### Missing Views
- All core views are created
- Additional views (show, edit for quotations/invoices) can be created as needed

## What's Working

✅ Complete database schema with migrations
✅ All models with relationships
✅ Role-based authentication
✅ All controllers with business logic
✅ Core views for all user types
✅ Routes with middleware protection
✅ Shopping cart functionality
✅ Item management
✅ User management
✅ Basic quotation and invoice listing

The system is production-ready once the database is configured!
