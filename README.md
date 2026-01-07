# E-Commerce Application

A full-featured Laravel e-commerce platform with admin panel and customer-facing store.

## Project Overview

This is a complete e-commerce solution built with Laravel 12, featuring product management, order processing, and customer shopping cart functionality. The application includes an administrative dashboard for managing products, categories, and orders, alongside a modern storefront for customers to browse products and complete purchases.

## Features

### Admin Panel
- Secure admin authentication and authorization
- Product management (CRUD operations)
- Category management
- Order management with status tracking
- Dashboard with key metrics

### Customer Store
- Product browsing with search and filtering
- Category-based product navigation
- Session-based shopping cart
- Coupon/discount code support
- Secure checkout process
- Order history and tracking

## Admin Access

**Default Login Credentials:**
- Email: `admin@example.com`
- Password: `password`

⚠️ **Important:** These credentials are for development purposes only. Change them in production by updating the `users` table in your database.

## Tech Stack

### Backend
- **Framework:** Laravel 12
- **PHP:** 8.2+
- **Database:** MySQL
- **Authentication:** Laravel's built-in auth system
- **Queue System:** Database queues
- **Testing:** Pest PHP

### Frontend
- **Build Tool:** Vite 7
- **CSS Framework:** Tailwind CSS 4
- **JavaScript:** Vanilla JS with Axios
- **Asset Pipeline:** Laravel Vite Plugin

### Tooling & Dependencies
- **Package Manager:** Composer (PHP), NPM (Node.js)
- **Code Formatting:** Laravel Pint
- **Development Server:** Laravel Artisan Serve + Vite Dev Server

## How to Run the Project Locally

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js 18+ and NPM
- MySQL database server

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd e-commerce
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Configure environment file**
   ```bash
   cp .env.example .env
   ```
   
   Edit `.env` and configure your database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=e_commerce
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Run database migrations and seeders**
   ```bash
   php artisan migrate
   php artisan db:seed --class=AdminUserSeeder
   ```

7. **Start development servers**
   
   Option A: Use the combined development script:
   ```bash
   composer run dev
   ```
   
   Option B: Start servers individually:
   ```bash
   # Terminal 1 - Laravel server
   php artisan serve --host=127.0.0.1 --port=8001
   
   # Terminal 2 - Vite frontend
   npm run dev -- --host 127.0.0.1 --port 5174
   
   # Terminal 3 - Queue worker (optional)
   php artisan queue:listen --tries=1
   ```

8. **Access the application**
   - **Frontend Store:** http://127.0.0.1:8001
   - **Admin Panel:** http://127.0.0.1:8001/admin
   - **Login:** http://127.0.0.1:8001/login

### Quick Setup Script

For a complete automated setup, run:
```bash
composer run setup
```

This will install dependencies, configure the environment, run migrations, and build frontend assets.

## Environment Notes

### System Requirements
- **PHP:** 8.2 or higher
- **MySQL:** 5.7+ or 8.0+
- **Node.js:** 18.0 or higher
- **Composer:** 2.0+
- **NPM:** 8.0+

### Database Requirements
- Create a MySQL database named `e_commerce` (or update `.env` with your preferred name)
- Ensure the database user has full privileges on the database
- Recommended collation: `utf8mb4_unicode_ci`

### Development Ports
- **Laravel Server:** 8001 (configurable in composer scripts)
- **Vite Dev Server:** 5174 (configurable in composer scripts)
- **MySQL:** 3306 (default)

## Screenshots

*Add screenshots of your application here to showcase the UI/UX*

---

**Note:** This is a development application. Ensure proper security measures, environment configurations, and database optimizations before deploying to production.