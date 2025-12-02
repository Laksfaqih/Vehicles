# Task 2.2: Eloquent Models with Relationships

## Objective
Create all Eloquent models with proper relationships, attributes, and business logic to support the vehicle booking system functionality.

## Complexity: Large

## Prerequisites
- Database migrations created (Task 2.1)
- Schema design completed

## Implementation Steps

### 1. Create Base Models
- [ ] Create Role model:
  ```bash
  php artisan make:model Role
  ```
  - Define fillable attributes
  - Add relationship methods
  - Add scope methods for common queries

- [ ] Create Vehicle model:
  ```bash
  php artisan make:model Vehicle
  ```
  - Define fillable and guarded attributes
  - Add status management methods
  - Create scopes for available vehicles

- [ ] Create Driver model:
  ```bash
  php artisan make:model Driver
  ```
  - Define fillable attributes
  - Add validation rules
  - Create scopes for active drivers

### 2. Create Booking System Models
- [ ] Create ApprovalLevel model:
  ```bash
  php artisan make:model ApprovalLevel
  ```
  - Define ordering and hierarchy logic
  - Add methods for level management

- [ ] Create Booking model:
  ```bash
  php artisan make:model Booking
  ```
  - Define all relationships
  - Add status management methods
  - Create scopes for different booking states
  - Add date validation and formatting

- [ ] Create BookingApproval model:
  ```bash
  php artisan make:model BookingApproval
  ```
  - Define approval workflow logic
  - Add approval status methods
  - Create scopes for pending approvals

### 3. Extend User Model
- [ ] Update existing User model:
  - Add new fillable attributes (phone, department, is_active)
  - Define relationship with roles
  - Add role checking methods (isAdmin(), isApprover())
  - Create scopes for active users

### 4. Define Model Relationships

#### User Model Relationships:
- [ ] belongsToMany(Role::class) - user roles
- [ ] hasMany(Booking::class, 'admin_id') - bookings created
- [ ] hasMany(BookingApproval::class, 'approver_id') - approvals given

#### Role Model Relationships:
- [ ] belongsToMany(User::class) - users with this role

#### Vehicle Model Relationships:
- [ ] hasMany(Booking::class) - vehicle bookings

#### Driver Model Relationships:
- [ ] hasMany(Booking::class) - assigned bookings

#### Booking Model Relationships:
- [ ] belongsTo(User::class, 'admin_id') - created by admin
- [ ] belongsTo(Vehicle::class) - assigned vehicle
- [ ] belongsTo(Driver::class) - assigned driver
- [ ] hasMany(BookingApproval::class) - approval records

#### BookingApproval Model Relationships:
- [ ] belongsTo(Booking::class) - parent booking
- [ ] belongsTo(ApprovalLevel::class) - approval level
- [ ] belongsTo(User::class, 'approver_id') - approver

### 5. Add Model Attributes and Mutators
- [ ] Date casting for booking dates
- [ ] Enum casting for status fields
- [ ] Accessors for formatted dates
- [ ] Mutators for data normalization

### 6. Add Model Scopes
- [ ] Vehicle::available() - available vehicles
- [ ] Driver::active() - active drivers
- [ ] Booking::pending() - pending approvals
- [ ] Booking::byDateRange($start, $end) - date filtering
- [ ] User::admins() - users with admin role
- [ ] User::approvers() - users with approver role

### 7. Add Business Logic Methods
- [ ] Booking model:
  - `needsApproval()` - check if approval needed
  - `getCurrentApprovalLevel()` - get current approval step
  - `approve($approver, $level)` - approve booking
  - `reject($approver, $level, $notes)` - reject booking
  - `canBeApprovedBy($user)` - check approval permissions

- [ ] User model:
  - `hasRole($role)` - role checking
  - `canApprove($booking)` - approval permission check
  - `getPendingApprovals()` - get pending approvals

### 8. Add Model Validation
- [ ] Define validation rules in each model
- [ ] Add custom validation methods where needed
- [ ] Implement business rule validations

## Acceptance Criteria
- [ ] All models created with proper structure
- [ ] Relationships correctly defined and tested
- [ ] Business logic methods implemented
- [ ] Scopes working correctly
- [ ] Attributes and mutators functioning
- [ ] Models follow Laravel conventions
- [ ] No syntax errors in model files

## Verification Steps
1. Run `php artisan tinker` and test model relationships
2. Verify all relationships return expected results
3. Test scope methods work correctly
4. Confirm business logic methods function as expected
5. Check that enum casting works properly
6. Validate all fillable attributes are defined

## Expected Output
- Complete set of Eloquent models
- Properly defined relationships
- Working business logic methods
- Functional scopes and accessors
- Models ready for use in controllers

## Dependencies
- Task 2.1 (Database Schema Design and Migration Files)

## Time Estimate
5-7 hours

## Notes
- Use proper type hints in method signatures
- Follow PSR standards for code style
- Add comprehensive docblocks
- Consider using traits for common functionality
- Plan for caching where appropriate