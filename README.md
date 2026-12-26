# Mini E-Commerce Management System

A Laravel 12 e-commerce management system with an Admin Panel and REST APIs for customers.

## Features

### Admin Panel
- Admin authentication and dashboard
- Category and product management
- Product variant management
- Inventory management
- Order management

### Customer APIs
- Registration and login using Laravel Sanctum
- Product listing and details
- Address management
- Cart management
- Order placement and cancellation
- Mock online payment
- Payment history and refund status

## Technologies
- Laravel 12
- PHP 8.2
- MySQL
- Blade, Bootstrap 5, jQuery and AJAX
- Laravel Sanctum
- Postman

## Installation

```bash
git clone https://github.com/Rutuja6969/ecommerce-management.git
cd ecommerce-management
composer install
```

Copy `.env.example` to `.env` and configure the MySQL database.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_management
DB_USERNAME=root
DB_PASSWORD=
```

Create the database in MySQL before running migrations.

```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Admin Panel

URL: http://127.0.0.1:8000/login

Email: admin@example.com

Password: Admin@123

Customer: customer1@example.com / Customer@123

## API Authentication

Use the token received from the login API.

Headers:

```text
Accept: application/json
Authorization: Bearer YOUR_TOKEN
```

## Testing

```bash
php artisan test
```