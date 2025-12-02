# Task 2.1: Database Schema Design and Migration Files

## Objective
Design the complete database schema and create all necessary migration files for the vehicle booking system with proper relationships and constraints.

## Complexity: Large

## Prerequisites
- Laravel project setup complete (Tasks 1.1, 1.2)
- Database connection established

## Database Schema Design

### Core Tables Required:
1. **users** (extend default Laravel users table)
2. **roles** (Admin, Approver)
3. **vehicles** (company vehicles)
4. **drivers** (available drivers)
5. **bookings** (main booking records)
6. **booking_approvals** (approval workflow)
7. **approval_levels** (defines approval hierarchy)

## Implementation Steps

### 1. Create User Role System Migrations
- [ ] Create roles table migration:
  ```bash
  php artisan make:migration create_roles_table
  ```
  - Fields: id, name, description, created_at, updated_at
  - Default roles: 'admin', 'approver'

- [ ] Create user_roles pivot table:
  ```bash
  php artisan make:migration create_user_roles_table
  ```
  - Fields: id, user_id, role_id, assigned_at, assigned_by

### 2. Create Vehicle Management Migrations
- [ ] Create vehicles table:
  ```bash
  php artisan make:migration create_vehicles_table
  ```
  - Fields: id, name, license_plate, type, capacity, fuel_type, status, created_at, updated_at
  - Indexes: license_plate (unique), status

- [ ] Create drivers table:
  ```bash
  php artisan make:migration create_drivers_table
  ```
  - Fields: id, name, license_number, phone, email, status, created_at, updated_at
  - Indexes: license_number (unique)

### 3. Create Booking System Migrations
- [ ] Create approval_levels table:
  ```bash
  php artisan make:migration create_approval_levels_table
  ```
  - Fields: id, name, level_order, description, is_active, created_at, updated_at
  - Indexes: level_order

- [ ] Create bookings table:
  ```bash
  php artisan make:migration create_bookings_table
  ```
  - Fields: id, admin_id, vehicle_id, driver_id, purpose, start_date, end_date, start_location, end_location, status, created_at, updated_at
  - Foreign keys: admin_id, vehicle_id, driver_id
  - Indexes: status, start_date, admin_id

- [ ] Create booking_approvals table:
  ```bash
  php artisan make:migration create_booking_approvals_table
  ```
  - Fields: id, booking_id, approval_level_id, approver_id, status, notes, approved_at, created_at, updated_at
  - Foreign keys: booking_id, approval_level_id, approver_id
  - Indexes: booking_id, status

### 4. Extend Users Table
- [ ] Create migration to extend users table:
  ```bash
  php artisan make:migration add_additional_fields_to_users_table
  ```
  - Add fields: phone, department, is_active
  - Add indexes as needed

### 5. Define Migration Constraints
- [ ] Add proper foreign key constraints
- [ ] Define cascade rules for deletions
- [ ] Add check constraints where appropriate
- [ ] Set up proper indexing for performance

### 6. Create Enum Classes
- [ ] Create booking status enum: `app/Enums/BookingStatus.php`
  - Values: pending, approved, rejected, completed, cancelled
- [ ] Create vehicle status enum: `app/Enums/VehicleStatus.php`
  - Values: available, in_use, maintenance, retired
- [ ] Create approval status enum: `app/Enums/ApprovalStatus.php`
  - Values: pending, approved, rejected

## Acceptance Criteria
- [ ] All migration files created without syntax errors
- [ ] Database schema properly designed with relationships
- [ ] Foreign key constraints properly defined
- [ ] Indexes created for performance optimization
- [ ] Enum classes created for status management
- [ ] Migration files can run successfully (`php artisan migrate`)

## Verification Steps
1. Run `php artisan migrate:status` - should show all migrations ready
2. Run `php artisan migrate --dry-run` to check for issues
3. Verify schema design by reviewing migration files
4. Check that all foreign key relationships are properly defined
5. Confirm enum classes are properly structured

## Expected Output
- Complete set of migration files
- Well-designed database schema
- Proper relationships and constraints
- Enum classes for status management
- Database ready for model creation

## Dependencies
- Tasks 1.1, 1.2 (Setup Complete)

## Time Estimate
4-6 hours

## Notes
- Follow Laravel naming conventions
- Ensure referential integrity
- Plan for future scalability
- Consider soft deletes where appropriate