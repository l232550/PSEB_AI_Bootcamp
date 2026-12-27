# Car Sale & Purchase Management System

A simple, fully responsive Car Sale & Purchase Management System built with **Core PHP**, **MySQL**, **Bootstrap 5**, and vanilla JavaScript.

## Features

- Secure admin authentication (login / logout / sessions)
- Dashboard with key statistics and recent activity
- Car inventory management (add, edit, delete, view, image upload)
- Purchase management (record cars bought from sellers)
- Sales management (record car sales + automatic sold status)
- Customer management with search
- Search & filters on cars (brand, model, year, price, condition, status)
- Reports: Sales, Purchases, Profit / Loss with date filters
- Dealership settings
- Pagination for large datasets
- Responsive layout for desktop, tablet, and mobile
- Prepared statements, XSS protection, password hashing, image validation

## Requirements

- PHP 7.4+ (8.x recommended)
- MySQL 5.7+ / MariaDB 10.3+
- Apache with `mod_rewrite` enabled (for `.htaccess`)
- PHP extensions: `pdo_mysql`, `fileinfo`, `gd` (for images)

## Installation

1. **Copy the project** into your web server root (e.g., `htdocs/car-sale-purchase`).
2. **Create the database** by importing `database/car_management.sql` via phpMyAdmin or CLI: