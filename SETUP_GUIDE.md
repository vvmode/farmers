# Farmers Portal - Web Application

A comprehensive web portal for farmers with role-based access for Admin, Seller, and Customer users.

## Features

### Admin Features
- Dashboard with system statistics
- User management (create, edit, delete users)
- View all sellers, customers, items, and invoices
- Role-based access control

### Seller Features
- Dashboard with seller statistics
- Item management (add, edit, delete items)
- Create and manage quotations
- Generate and manage invoices
- Track sales and customer interactions

### Customer Features
- Browse available items from sellers
- Add items to shopping cart
- View and manage shopping cart
- Receive quotations from sellers
- View invoices

## Installation & Setup

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL/MariaDB database
- Node.js & NPM (for frontend assets)

### Setup Instructions

1. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Configure Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configure Database**
   Edit `.env` file and set your database credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=farmers_portal
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

4. **Create Database**
   ```bash
   # Create the database manually using MySQL client or run:
   mysql -u root -p -e "CREATE DATABASE farmers_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

5. **Run Migrations & Seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Create Storage Link**
   ```bash
   php artisan storage:link
   ```

7. **Build Frontend Assets**
   ```bash
   npm run build
   # OR for development
   npm run dev
   ```

8. **Start Development Server**
   ```bash
   php artisan serve
   ```

9. **Access the Application**
   Open your browser and visit: `http://localhost:8000`

## Demo Accounts

After running the seeder, you can login with:

- **Admin Account**
  - Email: admin@example.com
  - Password: password

- **Seller Account**
  - Email: seller@example.com
  - Password: password

- **Customer Account**
  - Email: customer@example.com
  - Password: password

## Project Structure

### Models
- `User` - Handles authentication and role management
- `Item` - Products listed by sellers
- `Cart` / `CartItem` - Shopping cart functionality
- `Quotation` / `QuotationItem` - Price quotations
- `Invoice` / `InvoiceItem` - Billing and invoices

### Controllers
- **Auth/LoginController** - Authentication and role-based redirects
- **Admin/AdminController** - Admin dashboard and user management
- **Seller/SellerController** - Seller dashboard
- **Seller/ItemController** - Product management
- **Seller/QuotationController** - Quotation management
- **Seller/InvoiceController** - Invoice management
- **Customer/CustomerController** - Customer dashboard
- **Customer/CartController** - Shopping cart operations

### Middleware
- `CheckRole` - Role-based access control middleware

### Routes
All routes are defined in `routes/web.php` with appropriate middleware protection.

## Database Schema

### Users Table
- id, name, email, password, role (admin/seller/customer), timestamps

### Items Table
- id, seller_id, name, description, price, stock, image, is_active, timestamps

### Carts Table
- id, customer_id, timestamps

### Cart Items Table
- id, cart_id, item_id, quantity, price, timestamps

### Quotations Table
- id, seller_id, customer_id, quotation_number, subtotal, tax, total, status, notes, timestamps

### Quotation Items Table
- id, quotation_id, item_id, quantity, unit_price, total_price, timestamps

### Invoices Table
- id, seller_id, customer_id, quotation_id, invoice_number, subtotal, tax, total, status, notes, timestamps

### Invoice Items Table
- id, invoice_id, item_id, quantity, unit_price, total_price, timestamps

## Usage

### Admin Workflow
1. Login as admin
2. Manage users (create sellers and customers)
3. View system statistics

### Seller Workflow
1. Login as seller
2. Add items/products
3. Create quotations for customers
4. Generate invoices from quotations or directly

### Customer Workflow
1. Login as customer
2. Browse available items
3. Add items to cart
4. Review quotations from sellers
5. View and pay invoices

## Technologies Used
- **Backend**: Laravel 10.x
- **Frontend**: Blade Templates with custom CSS
- **Database**: MySQL/MariaDB
- **Authentication**: Laravel's built-in authentication

## License
This is an open-source project for educational and commercial use.
