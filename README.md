# Vehicle Booking System

A comprehensive web-based vehicle booking management system built with Laravel 12 for a mining company. Features multi-level approval workflow, real-time dashboards with charts, and Excel export capabilities.

## 🚀 Features

### Core Functionality
- **Vehicle Management**: Track passenger and cargo vehicles (company-owned and rental)
- **Driver Management**: Manage driver availability and assignments
- **Booking System**: Create, edit, and manage vehicle bookings with conflict detection
- **Multi-Level Approval Workflow**: 2-level approval system (Level 1 → Level 2 → Approved)
- **Role-Based Access Control**: Admin and Approver roles with different permissions

### Dashboard & Analytics
- **Admin Dashboard**:
  - Vehicle usage statistics with ApexCharts
  - Booking status distribution (pie chart)
  - Monthly booking trends (line chart)
  - Vehicle type and ownership distribution
  - Recent bookings overview
  
- **Approver Dashboard**:
  - Pending approvals count
  - Approval history with status tracking
  - Quick access to review bookings

### Reporting
- **Excel Export**: Generate detailed booking reports with filters
- **Automated Reports**: Scheduled report generation capability

## 📋 Requirements

- **PHP**: 8.4 or higher
- **MySQL**: 8.0 or higher (or SQLite for development/testing)
- **Composer**: Latest version
- **Node.js**: 18+ and NPM

## 🔑 Default Credentials

### Admin Accounts
- **Email**: admin@miningcompany.com
- **Password**: Admin123!

- **Email**: admin2@miningcompany.com  
- **Password**: Admin123!

### Approver Accounts
- **Email**: approver1@miningcompany.com
- **Password**: Approver123!

- **Email**: approver2@miningcompany.com
- **Password**: Approver123!

- **Email**: approver3@miningcompany.com
- **Password**: Approver123!

## 🛠️ Installation

### Step 1: Clone Repository
```bash
git clone <repository-url>
cd vehicle-booking-system
```

### Step 2: Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node dependencies and build assets
npm install
npm run build
```

### Step 3: Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Setup

#### Option A: MySQL (Recommended for Production)
```env
# Edit .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vehicle_booking_system
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database:
```bash
mysql -u root -p
CREATE DATABASE vehicle_booking_system;
exit;
```

#### Option B: SQLite (Good for Development)
```env
# Edit .env file
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite
```

Create the database file:
```bash
touch database/database.sqlite
```

### Step 5: Run Migrations and Seeders
```bash
# Run migrations and seed with test data
php artisan migrate:fresh --seed
```

This will create:
- 5 Users (2 Admins + 3 Approvers)
- 10 Vehicles (mixed passenger/cargo, company/rental)
- 8 Drivers
- Sample bookings with various statuses

### Step 6: Start Development Server
```bash
php artisan serve
```

Visit: `http://localhost:8000` or `http://127.0.0.1:8000`

## 📖 User Guide

### Admin Workflow

1. **Login** with admin credentials
2. **Dashboard** shows:
   - Statistics cards (vehicles, drivers, bookings)
   - 5 Interactive charts (ApexCharts)
   - Recent bookings table
3. **Manage Vehicles**: Add/Edit/Delete vehicles
4. **Manage Drivers**: Add/Edit/Delete drivers
5. **Create Bookings**:
   - Select vehicle and driver
   - Set date/time range
   - System validates conflicts automatically
   - Booking is created with "pending" status
   - Approval workflow is initiated automatically
6. **View Bookings**: Track all bookings and their approval status
7. **Export Reports**: Generate Excel reports with filters

### Approver Workflow

1. **Login** with approver credentials
2. **Dashboard** shows:
   - Pending approvals count
   - Pending approvals table (quick review)
   - Recent approval history
3. **Review Approvals**:
   - Click on pending booking
   - View booking details (vehicle, driver, dates, purpose)
   - Approve or Reject with optional notes
4. **Approval Levels**:
   - Level 1 approver must approve first
   - Level 2 approver approves after Level 1
   - Booking status changes to "approved" after all levels complete
   - Rejection at any level changes booking to "rejected"

## 🧪 Testing

The application includes a comprehensive test suite with 118+ tests.

### Run All Tests
```bash
php artisan test
```

### Run Specific Test Suites
```bash
# Unit tests only
php artisan test --testsuite=Unit

# Feature tests only
php artisan test --testsuite=Feature

# Run with coverage (requires PCOV or XDebug)
php artisan test --coverage
```

### Test Coverage
- **Unit Tests**: 90 tests covering all models
  - Vehicle, Driver, Booking, BookingApproval, User models
  - Relationships, scopes, business logic
  - Edge cases and validation
  
- **Feature Tests**: 28 tests
  - Authentication (Laravel Breeze)
  - Dashboard functionality
  - Authorization and access control
  
- **Total**: 118 tests with 263 assertions

Expected test execution time: ~2-3 seconds

## 📊 Technology Stack

### Backend
- **Laravel 12**: PHP framework
- **PHP 8.4**: Programming language
- **MySQL 8.0** / SQLite: Database
- **Laravel Breeze**: Authentication scaffolding
- **Laravel Excel**: Excel export functionality

### Frontend
- **Blade Templates**: Templating engine
- **Tailwind CSS 3**: Utility-first CSS framework
- **ApexCharts**: Interactive charts library
- **Alpine.js** (via Breeze): Minimal JavaScript framework
- **Vite**: Frontend build tool

### Development & Testing
- **PHPUnit**: Testing framework
- **Laravel Factories**: Test data generation
- **SQLite in-memory**: Fast test database

## 🗂️ Project Structure

```
vehicle-booking-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── BookingController.php
│   │   │   ├── ApprovalController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   ├── Models/
│   │   ├── Booking.php
│   │   ├── BookingApproval.php
│   │   ├── Driver.php
│   │   ├── User.php
│   │   └── Vehicle.php
│   └── Exports/
│       └── BookingsExport.php
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   ├── approver/
│   │   └── dashboard.blade.php
│   └── js/
├── routes/
│   └── web.php
├── tests/
│   ├── Unit/
│   └── Feature/
└── README.md
```

## 🔒 Security Features

- **Authentication**: Laravel Breeze with secure password hashing
- **Authorization**: Role-based middleware (Admin/Approver)
- **CSRF Protection**: All forms protected
- **SQL Injection Prevention**: Eloquent ORM with parameter binding
- **XSS Protection**: Blade template escaping
- **Password Validation**: Strong password requirements

## 🚀 Deployment

### Prerequisites
- VPS or shared hosting with PHP 8.4+
- MySQL database
- Composer installed on server
- Node.js (for asset compilation)

### Deployment Steps

1. **Upload Files**
   ```bash
   # Upload all files except vendor/, node_modules/, .env
   ```

2. **Server Configuration**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm install
   npm run build
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   
   # Edit .env for production
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com
   ```

4. **Database Migration**
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=UserSeeder
   ```

5. **File Permissions**
   ```bash
   chmod -R 755 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```

6. **Web Server Configuration**

   **Apache (.htaccess included)**:
   - Point document root to `/public`
   - Enable `mod_rewrite`

   **Nginx**:
   ```nginx
   server {
       listen 80;
       server_name yourdomain.com;
       root /path/to/vehicle-booking-system/public;

       add_header X-Frame-Options "SAMEORIGIN";
       add_header X-Content-Type-Options "nosniff";

       index index.php;

       charset utf-8;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
       }

       location ~ /\.(?!well-known).* {
           deny all;
       }
   }
   ```

7. **Optimization**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

8. **SSL Certificate** (Recommended)
   ```bash
   # Using Let's Encrypt
   certbot --nginx -d yourdomain.com
   ```

### Post-Deployment Checklist

- [ ] Environment set to production (`APP_ENV=production`)
- [ ] Debug mode disabled (`APP_DEBUG=false`)
- [ ] Correct APP_URL configured
- [ ] Database credentials updated
- [ ] File permissions set correctly
- [ ] SSL certificate installed
- [ ] Caching enabled (config, route, view)
- [ ] Test all major workflows
- [ ] Backup strategy implemented
- [ ] Monitoring tools configured

## 🐛 Troubleshooting

### Common Issues

**Issue**: "Class 'App\Models\...' not found"
```bash
Solution: composer dump-autoload
```

**Issue**: Charts not displaying
```bash
Solution: Check browser console. Ensure ApexCharts CDN is accessible.
Clear cache: php artisan cache:clear
```

**Issue**: Migration errors
```bash
Solution: php artisan migrate:fresh --seed
Note: This will delete all data!
```

**Issue**: 500 Error on production
```bash
Solution: 
1. Check storage/logs/laravel.log
2. Verify file permissions
3. Enable debug temporarily (APP_DEBUG=true)
4. Check PHP version (must be 8.4+)
```

**Issue**: Assets not loading (CSS/JS)
```bash
Solution:
npm run build
php artisan view:clear
```

## 📝 Development Notes

### Adding New Features

1. **Create Migration**:
   ```bash
   php artisan make:migration create_table_name
   ```

2. **Create Model with Factory**:
   ```bash
   php artisan make:model ModelName -mf
   ```

3. **Create Controller**:
   ```bash
   php artisan make:controller ControllerName
   ```

4. **Create Test**:
   ```bash
   php artisan make:test FeatureNameTest
   php artisan make:test ModelNameTest --unit
   ```

### Database Reset
```bash
# Complete reset with fresh seed data
php artisan migrate:fresh --seed

# Reset without seeding
php artisan migrate:fresh
```

### Clearing Caches
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Clear compiled
php artisan clear-compiled
```

## 📄 API Documentation

Currently, this application uses traditional web routes with Blade templates. If API endpoints are needed:

```bash
# Install Laravel Sanctum for API authentication
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📧 Support

For issues and questions:
- Create an issue in the repository
- Email: support@miningcompany.com

## 📜 License

This project is proprietary software developed for [Mining Company Name].

---

**Version**: 1.0.0  
**Last Updated**: December 2, 2025  
**Developed with**: Laravel 12 + PHP 8.4 + MySQL 8.0  
**Test Coverage**: 118 tests passing (263 assertions)
