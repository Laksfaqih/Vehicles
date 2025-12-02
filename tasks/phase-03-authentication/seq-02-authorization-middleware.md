# Task 3.2: Role-Based Authorization and Middleware

## Objective
Implement comprehensive role-based authorization system with custom middleware to control access to different parts of the application based on user roles.

## Complexity: Medium

## Prerequisites
- Authentication system implemented (Task 3.1)
- User roles properly seeded

## Implementation Steps

### 1. Create Role-Based Middleware
- [ ] Create admin middleware:
  ```bash
  php artisan make:middleware AdminMiddleware
  ```
  - Check if user has admin role
  - Redirect non-admins to appropriate page
  - Handle unauthorized access gracefully

- [ ] Create approver middleware:
  ```bash
  php artisan make:middleware ApproverMiddleware
  ```
  - Check if user has approver role
  - Allow access to approval features
  - Handle role verification

- [ ] Create combined role middleware:
  ```bash
  php artisan make:middleware RoleMiddleware
  ```
  - Accept multiple roles as parameters
  - Check user against allowed roles
  - Flexible role checking system

### 2. Register Middleware
- [ ] Register middleware in `app/Http/Kernel.php`:
  ```php
  protected $routeMiddleware = [
      // ... existing middleware
      'admin' => \App\Http\Middleware\AdminMiddleware::class,
      'approver' => \App\Http\Middleware\ApproverMiddleware::class,
      'role' => \App\Http\Middleware\RoleMiddleware::class,
  ];
  ```

### 3. Create Authorization Service
- [ ] Create `AuthorizationService` in `app/Services/`:
  - Centralized permission checking
  - Role-based feature access
  - Permission caching for performance
  - Methods like:
    ```php
    public function canCreateBooking(User $user): bool
    public function canApproveBooking(User $user, Booking $booking): bool
    public function canViewReports(User $user): bool
    public function canManageUsers(User $user): bool
    ```

### 4. Implement Policy Classes
- [ ] Create BookingPolicy:
  ```bash
  php artisan make:policy BookingPolicy --model=Booking
  ```
  - Define create, view, update, delete permissions
  - Implement approval-specific permissions
  - Handle admin override permissions

- [ ] Create VehiclePolicy:
  ```bash
  php artisan make:policy VehiclePolicy --model=Vehicle
  ```
  - Vehicle management permissions
  - Admin-only access controls

- [ ] Create UserPolicy:
  ```bash
  php artisan make:policy UserPolicy --model=User
  ```
  - User management permissions
  - Self-profile editing permissions

### 5. Register Policies
- [ ] Register policies in `AuthServiceProvider`:
  ```php
  protected $policies = [
      Booking::class => BookingPolicy::class,
      Vehicle::class => VehiclePolicy::class,
      User::class => UserPolicy::class,
  ];
  ```

### 6. Create Permission Helper Traits
- [ ] Create `HasPermissions` trait:
  - Add to User model
  - Centralize permission methods
  - Cache permission results

### 7. Implement Route Protection
- [ ] Apply middleware to route groups in `routes/web.php`:
  ```php
  // Admin-only routes
  Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
      // Admin dashboard and features
  });

  // Approver-only routes  
  Route::middleware(['auth', 'approver'])->prefix('approver')->group(function () {
      // Approver dashboard and features
  });

  // Mixed role routes
  Route::middleware(['auth', 'role:admin,approver'])->group(function () {
      // Shared features
  });
  ```

### 8. Add View-Level Authorization
- [ ] Create Blade directives for permissions:
  ```php
  // In AppServiceProvider boot method
  Blade::directive('admin', function () {
      return "<?php if(auth()->user()?->isAdmin()): ?>";
  });
  
  Blade::directive('endadmin', function () {
      return "<?php endif; ?>";
  });
  ```

- [ ] Use `@can` and `@cannot` directives in views:
  ```blade
  @can('create', App\Models\Booking::class)
      <a href="{{ route('bookings.create') }}">Create Booking</a>
  @endcan
  ```

### 9. Add Authorization Exceptions
- [ ] Create custom exception for unauthorized access:
  ```bash
  php artisan make:exception UnauthorizedException
  ```
- [ ] Handle authorization exceptions in `Handler.php`
- [ ] Return appropriate error responses

### 10. Implement Permission-Based Navigation
- [ ] Create navigation components that adapt to user roles
- [ ] Hide/show menu items based on permissions
- [ ] Implement dynamic navigation menus

## Authorization Rules

### Admin Permissions:
- Create, read, update bookings
- Manage vehicles and drivers
- View all reports and analytics
- Manage user accounts
- Access system settings

### Approver Permissions:
- View assigned bookings for approval
- Approve/reject bookings at their level
- View limited reports (their approvals)
- Update their own profile

### Shared Permissions:
- View dashboard (role-specific content)
- Update own profile
- Logout functionality

## Acceptance Criteria
- [ ] Middleware correctly restricts access by role
- [ ] Policies properly authorize actions
- [ ] Unauthorized access returns appropriate errors
- [ ] View-level authorization hides restricted content
- [ ] Navigation adapts to user permissions
- [ ] All protected routes require proper authorization
- [ ] Error handling works for unauthorized access

## Verification Steps
1. Login as admin → should access all admin features
2. Login as approver → should only access approver features  
3. Try direct URL access to restricted pages → should be blocked
4. Check that navigation shows appropriate options per role
5. Verify policy authorization in controllers works
6. Test view-level authorization directives
7. Confirm error handling for unauthorized access

## Expected Output
- Complete role-based authorization system
- Working middleware protection
- Functional policy authorization
- Adaptive user interface based on permissions
- Proper error handling for unauthorized access

## Dependencies
- Task 3.1 (Authentication System Implementation)

## Time Estimate
4-5 hours

## Notes
- Follow principle of least privilege
- Cache authorization results where appropriate
- Provide clear error messages for denied access
- Consider audit logging for authorization events
- Plan for future role expansion