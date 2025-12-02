# Task 3.1: Authentication System Implementation

## Objective
Implement a comprehensive authentication system using Laravel's built-in authentication features with role-based access control for Admin and Approver users.

## Complexity: Medium

## Prerequisites
- Database with users and roles tables (Task 2.3)
- Models with relationships (Task 2.2)

## Implementation Steps

### 1. Install Laravel Authentication Scaffolding
- [ ] Install Laravel Breeze or use built-in auth:
  ```bash
  composer require laravel/breeze --dev
  php artisan breeze:install blade
  npm install && npm run build
  ```
- [ ] Publish authentication views if needed
- [ ] Configure authentication routes

### 2. Customize Authentication Views
- [ ] Update login form in `resources/views/auth/login.blade.php`:
  - Add company branding
  - Customize styling with Tailwind CSS
  - Add "Remember Me" functionality
  - Include password visibility toggle

- [ ] Update registration form (if enabled):
  - Add additional fields (phone, department)
  - Customize validation messages
  - Add role selection (admin only can create users)

### 3. Extend Authentication Controllers
- [ ] Modify `LoginController` or `AuthenticatedSessionController`:
  - Add login attempt logging
  - Implement account lockout after failed attempts
  - Add remember me functionality
  - Redirect based on user role

- [ ] Create custom authentication middleware:
  ```bash
  php artisan make:middleware RoleMiddleware
  ```
  - Check user roles
  - Redirect unauthorized users
  - Handle role-based access

### 4. Update User Model for Authentication
- [ ] Add authentication-related methods to User model:
  ```php
  public function hasRole($role): bool
  public function isAdmin(): bool
  public function isApprover(): bool
  public function getRedirectRoute(): string
  ```

### 5. Configure Authentication Routes
- [ ] Update routes in `routes/web.php`:
  - Define login/logout routes
  - Add role-based redirects
  - Implement password reset if needed

### 6. Create Authentication Service
- [ ] Create `AuthService` class in `app/Services/`:
  - Handle user role assignments
  - Manage login attempts
  - Track user sessions
  - Handle role-based redirections

### 7. Implement Role-Based Redirects
- [ ] After login, redirect users based on role:
  - Admins → `/admin/dashboard`
  - Approvers → `/approver/dashboard`
  - Handle users with multiple roles

### 8. Add Authentication Middleware
- [ ] Apply authentication middleware to protected routes:
  - `auth` middleware for all authenticated routes
  - `role:admin` for admin-only routes
  - `role:approver` for approver-only routes

### 9. Create Password Security Features
- [ ] Implement password requirements:
  - Minimum 8 characters
  - Mix of uppercase, lowercase, numbers
  - Special character requirement
  - Password confirmation

- [ ] Add password reset functionality:
  - Email-based password reset
  - Secure token generation
  - Link expiration handling

### 10. Add Session Management
- [ ] Configure session settings in `config/session.php`:
  - Set appropriate timeout
  - Configure secure session handling
  - Add CSRF protection

## Authentication Flow Requirements

### Login Process:
1. User enters email and password
2. System validates credentials
3. Check if user is active
4. Verify user has appropriate role
5. Create authenticated session
6. Redirect to role-specific dashboard

### Logout Process:
1. Invalidate user session
2. Clear remember me token
3. Redirect to login page

### Role-Based Access:
- Admins can access all admin features
- Approvers can access approval-related features
- Shared features available to both roles

## Acceptance Criteria
- [ ] Users can successfully log in with seeded credentials
- [ ] Role-based redirection works correctly
- [ ] Authentication middleware prevents unauthorized access
- [ ] Password reset functionality works (if implemented)
- [ ] Session management is secure and functional
- [ ] Login/logout flows work smoothly
- [ ] CSRF protection is active
- [ ] Account lockout works after failed attempts

## Verification Steps
1. Test login with admin credentials → should redirect to admin dashboard
2. Test login with approver credentials → should redirect to approver dashboard
3. Try accessing protected routes without authentication → should redirect to login
4. Test logout functionality → should clear session and redirect
5. Verify password validation works correctly
6. Test "Remember Me" functionality if implemented
7. Check CSRF tokens are working properly

## Expected Output
- Working authentication system
- Role-based access control
- Secure login/logout functionality
- Protected routes with proper middleware
- User-friendly authentication interface

## Dependencies
- Task 2.3 (Database Seeders and Test Data)

## Time Estimate
4-5 hours

## Notes
- Use Laravel's built-in security features
- Follow security best practices
- Ensure HTTPS in production
- Log authentication events
- Consider two-factor authentication for future enhancement