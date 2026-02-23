



## About HRMS

This is a comprehensive, user-friendly, and efficient HRMS (Human Resource Management System) built using Laravel and MySQL, designed to brilliantly handle employee operations and interactions within an organization. The system gracefully supports three distinct user roles: Admin, HR, and Employee, each with their own specialized features.

------------------------------------------------------------------------

## 🎯 Purpose

This project was developed to demonstrate:

-   Laravel MVC architecture
-   Authentication & authorization handling
-   Relational database design
-   Clean CRUD implementation
-   Real-world HR workflow logic

------------------------------------------------------------------------

## 🧱 Tech Stack

-   PHP 8.x
-   Laravel Framework
-   MySQL
-   Blade Templates
-   Bootstrap / CSS
-   Vite
-   Composer & NPM

------------------------------------------------------------------------

## ✨ Core Features

-   🔐 Authentication System (Login / Logout)
-   👥 Employee Management (Add / Edit / Delete / View)
-   📅 Attendance Management
-   🏖 Leave Management
-   🧾 Payroll Handling (If implemented)
-   📊 Dashboard Overview
-   🗂 Database-driven role logic

------------------------------------------------------------------------

## 🖼 Screenshots

Application UI Screenshots are available inside:

    /Snap

------------------------------------------------------------------------

## ⚙️ Installation Guide

### 1️⃣ Extract Project

``` bash
cd HRMS
```

------------------------------------------------------------------------

### 2️⃣ Install Dependencies

``` bash
composer install
npm install
npm run build
```

------------------------------------------------------------------------

### 3️⃣ Configure Environment

If `.env` does not exist:

``` bash
cp .env.example .env
php artisan key:generate
```

Update database configuration:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=your_database_name
    DB_USERNAME=your_username
    DB_PASSWORD=your_password

------------------------------------------------------------------------

### 4️⃣ Database Setup

This project includes SQL dump files:

-   `hrmgmt_system.sql`
-   `laravel_db.sql`

Import one of them into MySQL.

OR run migrations if applicable:

``` bash
php artisan migrate
```

------------------------------------------------------------------------

### 5️⃣ Run Application

``` bash
php artisan serve
```

Visit:

    http://127.0.0.1:8000

------------------------------------------------------------------------

## 🚀 Production Deployment Notes

Before deployment:

-   Set `APP_ENV=production`
-   Set `APP_DEBUG=false`

Run:

``` bash
php artisan config:cache
php artisan route:cache
php artisan optimize
```

Set permissions:

``` bash
chmod -R 775 storage bootstrap/cache
```
------------------------------------------------------------------------

## 🧠 What This Project Demonstrates

-   Structured Laravel project setup
-   Practical HR domain logic
-   SQL database handling
-   End-to-end CRUD workflow
-   Clean routing and controller usage

------------------------------------------------------------------------

### Admin Panel

The admin logs in with hardcoded credentials. 

ADMIN:
link: http://127.0.0.1:8080/
User name: admin
Password: admin


HR:
link: http://127.0.0.1:8080/hr/login
email: Lucy@gmail.com
name: Lucy


Employee:
link: http://127.0.0.1:8080
email: divi100@gmail.com
Password: Divi@100

------------------------------------------------------------------------

## 👨‍💻 Author

Deepika R


------------------------------------------------------------------------