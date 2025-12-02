# Task 1.1: Environment Setup and Laravel Installation

## Objective
Set up the development environment and create a new Laravel 11 project with all necessary dependencies.

## Complexity: Medium

## Prerequisites
- PHP 8.4 installed
- Composer available
- MySQL server running

## Implementation Steps

### 1. Verify Environment Requirements
- [ ] Confirm PHP 8.4 is installed (`php -v`)
- [ ] Verify Composer is available (`composer -v`)
- [ ] Check MySQL service is running
- [ ] Ensure Node.js and npm are installed for frontend assets

### 2. Create Laravel Project
- [ ] Run `composer create-project laravel/laravel vehicle-booking-system "^11.0"`
- [ ] Navigate to project directory
- [ ] Verify Laravel installation with `php artisan --version`

### 3. Configure Environment
- [ ] Copy `.env.example` to `.env`
- [ ] Generate application key with `php artisan key:generate`
- [ ] Configure database connection in `.env`:
  ```
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=vehicle_booking_system
  DB_USERNAME=root
  DB_PASSWORD=
  ```

### 4. Install Additional Dependencies
- [ ] Install Laravel Excel: `composer require maatwebsite/excel`
- [ ] Install Tailwind CSS via npm
- [ ] Install ApexCharts: `npm install apexcharts`

### 5. Basic Configuration
- [ ] Set application name in `.env`: `APP_NAME="Vehicle Booking System"`
- [ ] Configure timezone if needed: `APP_TIMEZONE=UTC`
- [ ] Set application URL: `APP_URL=http://localhost:8000`

## Acceptance Criteria
- [ ] Laravel 11 project successfully created
- [ ] All dependencies installed without errors
- [ ] Environment variables properly configured
- [ ] Application serves successfully on `php artisan serve`
- [ ] Database connection can be established

## Verification Steps
1. Run `php artisan serve` and verify application loads at http://localhost:8000
2. Run `php artisan migrate:status` to confirm database connection
3. Check that all required packages are listed in `composer.json`
4. Verify frontend assets can be compiled with `npm run dev`

## Expected Output
- Working Laravel 11 application
- Configured environment file
- All dependencies properly installed
- Basic project structure in place

## Dependencies
- None (initial task)

## Time Estimate
2-3 hours