# Task 2.3: Database Seeders and Test Data

## Objective
Create comprehensive database seeders to populate the system with initial data including roles, users, vehicles, drivers, and approval levels for development and testing.

## Complexity: Medium

## Prerequisites
- Models created (Task 2.2)
- Migrations ready to run

## Implementation Steps

### 1. Run Migrations
- [ ] Execute migrations: `php artisan migrate`
- [ ] Verify all tables created successfully
- [ ] Check foreign key constraints are working

### 2. Create Base Seeders
- [ ] Create RoleSeeder:
  ```bash
  php artisan make:seeder RoleSeeder
  ```
  - Seed 'admin' and 'approver' roles
  - Add role descriptions

- [ ] Create ApprovalLevelSeeder:
  ```bash
  php artisan make:seeder ApprovalLevelSeeder
  ```
  - Create at least 2 approval levels (Level 1, Level 2)
  - Set proper ordering (level_order)

### 3. Create User Seeders
- [ ] Create UserSeeder:
  ```bash
  php artisan make:seeder UserSeeder
  ```
  - Create admin users with credentials:
    - Admin: admin@company.com / password123
    - Admin2: admin2@company.com / password123
  - Create approver users:
    - Approver1: approver1@company.com / password123
    - Approver2: approver2@company.com / password123
    - Approver3: approver3@company.com / password123
  - Assign appropriate roles to each user

### 4. Create Vehicle and Driver Seeders
- [ ] Create VehicleSeeder:
  ```bash
  php artisan make:seeder VehicleSeeder
  ```
  - Create variety of vehicles:
    - Mining trucks (3-4 units)
    - Company cars (2-3 units)
    - Utility vehicles (2-3 units)
  - Set realistic license plates and specifications

- [ ] Create DriverSeeder:
  ```bash
  php artisan make:seeder DriverSeeder
  ```
  - Create 5-8 drivers with unique license numbers
  - Add realistic contact information
  - Set all as active initially

### 5. Create Sample Booking Data
- [ ] Create BookingSeeder:
  ```bash
  php artisan make:seeder BookingSeeder
  ```
  - Create bookings in various states:
    - Pending approval (3-4 bookings)
    - Approved bookings (5-6 bookings)
    - Completed bookings (8-10 bookings)
    - Rejected bookings (2-3 bookings)
  - Span across different date ranges for reporting
  - Include different vehicles and drivers

- [ ] Create BookingApprovalSeeder:
  ```bash
  php artisan make:seeder BookingApprovalSeeder
  ```
  - Create approval records for existing bookings
  - Show various approval workflows
  - Include approvals and rejections with notes

### 6. Update DatabaseSeeder
- [ ] Update DatabaseSeeder.php to call all seeders in correct order:
  ```php
  $this->call([
      RoleSeeder::class,
      ApprovalLevelSeeder::class,
      UserSeeder::class,
      VehicleSeeder::class,
      DriverSeeder::class,
      BookingSeeder::class,
      BookingApprovalSeeder::class,
  ]);
  ```

### 7. Create Factory Files (Optional but Recommended)
- [ ] Create UserFactory (extend existing)
- [ ] Create VehicleFactory
- [ ] Create DriverFactory
- [ ] Create BookingFactory
- [ ] Use factories in seeders for more realistic data

### 8. Create Seeder Documentation
- [ ] Document all seeded credentials in `docs/test-credentials.md`
- [ ] List all test users with their roles
- [ ] Provide sample booking scenarios
- [ ] Document vehicle and driver test data

## Test Data Requirements

### User Credentials:
```
Admin Users:
- admin@company.com / password123 (Primary Admin)
- admin2@company.com / password123 (Secondary Admin)

Approver Users:
- approver1@company.com / password123 (Level 1 Approver)
- approver2@company.com / password123 (Level 2 Approver)
- approver3@company.com / password123 (Multi-level Approver)
```

### Sample Vehicles:
- Mining Truck MT-001 (Heavy Duty)
- Mining Truck MT-002 (Heavy Duty)
- Company Car CC-001 (Sedan)
- Utility Van UV-001 (Cargo)

### Approval Levels:
- Level 1: Supervisor Approval
- Level 2: Manager Approval

## Acceptance Criteria
- [ ] All seeders run successfully without errors
- [ ] Test users created with documented credentials
- [ ] Vehicles and drivers properly seeded
- [ ] Sample bookings cover various scenarios
- [ ] Approval workflow data is realistic
- [ ] Database populated with meaningful test data
- [ ] Credentials documented for easy access

## Verification Steps
1. Run `php artisan db:seed` successfully
2. Verify users can login with seeded credentials
3. Check that relationships work correctly
4. Confirm vehicles and drivers appear in system
5. Validate booking data shows various statuses
6. Test approval workflow with seeded data

## Expected Output
- Fully populated database with test data
- Working credentials for all user types
- Realistic booking scenarios for testing
- Complete approval workflow examples
- Documentation of all test credentials

## Dependencies
- Task 2.2 (Eloquent Models with Relationships)

## Time Estimate
3-4 hours

## Notes
- Use realistic data for better testing
- Ensure passwords are hashed properly
- Create diverse booking scenarios
- Document all credentials clearly
- Consider using Faker for more realistic data