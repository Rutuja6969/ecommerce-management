# Mini E-Commerce Management System

A Laravel 12 based e-commerce management system with an Admin Panel and REST APIs for customers.

## Features

### Admin Panel
- Admin authentication
- Category management
- Product management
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

## Technologies Used

- Laravel 12
- PHP 8.2
- MySQL
- Blade
- Bootstrap 5
- jQuery
- AJAX
- Laravel Sanctum
- Postman

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve