# Task 4.3: Dashboard Views and Navigation

## Objective
Create role-specific dashboard views with appropriate navigation systems, providing users with quick access to relevant features and key information based on their roles.

## Complexity: Medium

## Prerequisites
- Booking system implemented (Task 4.2)
- Authentication and authorization working

## Implementation Steps

### 1. Create Base Layout Templates
- [ ] Create main application layout (`resources/views/layouts/app.blade.php`):
  - Include Tailwind CSS
  - Add responsive navigation
  - Include JavaScript libraries (ApexCharts)
  - Add CSRF tokens and meta tags

- [ ] Create navigation component (`resources/views/components/navigation.blade.php`):
  - Role-based menu items
  - User profile dropdown
  - Logout functionality
  - Mobile-responsive design

### 2. Create Admin Dashboard
- [ ] Create admin dashboard view (`resources/views/admin/dashboard.blade.php`):
  - Welcome message with user name
  - Quick stats cards:
    - Total vehicles
    - Active bookings
    - Pending approvals
    - Today's bookings
  - Recent bookings table
  - Quick action buttons:
    - Create New Booking
    - Manage Vehicles
    - View Reports

- [ ] Create admin navigation menu:
  - Dashboard (home)
  - Bookings Management
    - All Bookings
    - Create Booking
    - Booking Reports
  - Vehicle Management
    - All Vehicles
    - Add Vehicle
  - Driver Management
    - All Drivers
    - Add Driver
  - Reports & Analytics
  - User Management (future feature)

### 3. Create Approver Dashboard
- [ ] Create approver dashboard view (`resources/views/approver/dashboard.blade.php`):
  - Welcome message with role info
  - Approval stats cards:
    - Pending approvals
    - Approvals this month
    - Rejected bookings
    - Approval rate
  - Pending approvals table
  - Recent activity timeline
  - Quick action buttons:
    - View Pending Approvals
    - Approval History

- [ ] Create approver navigation menu:
  - Dashboard (home)
  - Pending Approvals
  - Approval History
  - Profile Settings

### 4. Implement Dashboard Controllers
- [ ] Create AdminDashboardController:
  ```bash
  php artisan make:controller AdminDashboardController
  ```
  - Calculate dashboard statistics
  - Fetch recent bookings
  - Get pending approval counts
  - Prepare dashboard data

- [ ] Create ApproverDashboardController:
  ```bash
  php artisan make:controller ApproverDashboardController
  ```
  - Get pending approvals for user
  - Calculate approval statistics
  - Fetch recent approval activity
  - Prepare approver-specific data

### 5. Create Dashboard Components

- [ ] Create statistics card component (`resources/views/components/stat-card.blade.php`):
  - Reusable card for displaying numbers
  - Icon support
  - Color variations
  - Trend indicators (optional)

- [ ] Create quick actions component (`resources/views/components/quick-actions.blade.php`):
  - Grid of action buttons
  - Role-based action visibility
  - Consistent styling

- [ ] Create recent activity component (`resources/views/components/recent-activity.blade.php`):
  - Timeline or table format
  - Configurable item limit
  - Date formatting

### 6. Implement Dashboard Logic

- [ ] AdminDashboardController methods:
  ```php
  public function index(): View
  private function getVehicleStats(): array
  private function getBookingStats(): array  
  private function getRecentBookings(): Collection
  private function getPendingApprovals(): int
  ```

- [ ] ApproverDashboardController methods:
  ```php
  public function index(): View
  private function getPendingApprovals(User $user): Collection
  private function getApprovalStats(User $user): array
  private function getRecentActivity(User $user): Collection
  ```

### 7. Create Responsive Navigation
- [ ] Implement mobile-responsive navigation:
  - Hamburger menu for mobile
  - Collapsible sidebar for desktop
  - Touch-friendly menu items
  - Proper accessibility attributes

- [ ] Add navigation state management:
  - Active page highlighting
  - Breadcrumb navigation
  - User context display
  - Role indicator

### 8. Add Dashboard Widgets
- [ ] Create booking status overview widget:
  - Pie chart showing booking statuses
  - Clickable segments for filtering
  - Real-time updates

- [ ] Create vehicle utilization widget:
  - Bar chart showing vehicle usage
  - Time period selector
  - Export functionality

- [ ] Create approval workflow widget:
  - Progress indicators for pending approvals
  - Level-wise breakdown
  - Quick approve/reject actions

### 9. Implement Search and Filters
- [ ] Add global search functionality:
  - Search across bookings
  - Vehicle and driver search
  - Quick result display
  - Keyboard shortcuts

- [ ] Create filter components:
  - Date range pickers
  - Status filters
  - Multi-select dropdowns
  - Clear all filters option

### 10. Add User Profile Features
- [ ] Create profile dropdown:
  - User information display
  - Role indicator
  - Quick settings access
  - Logout option

- [ ] Implement profile editing:
  - Update personal information
  - Change password
  - Notification preferences
  - Profile picture upload (optional)

## Dashboard Statistics Requirements:

### Admin Dashboard Stats:
- Total Vehicles (with availability breakdown)
- Total Active Bookings
- Pending Approvals Count
- Today's Scheduled Bookings
- This Month's Completed Bookings

### Approver Dashboard Stats:
- Pending Approvals (assigned to user)
- Approvals This Month
- Rejected Bookings Count
- Average Approval Time
- Approval Rate Percentage

## Acceptance Criteria
- [ ] Role-specific dashboards load correctly
- [ ] Navigation menus show appropriate options per role
- [ ] Dashboard statistics display accurate data
- [ ] Mobile responsive design works properly
- [ ] Quick actions lead to correct pages
- [ ] User profile functionality works
- [ ] Search and filter features function correctly
- [ ] All dashboard components render properly

## Verification Steps
1. Login as admin → verify admin dashboard loads with correct stats
2. Check admin navigation shows all admin menu items
3. Login as approver → verify approver dashboard shows pending approvals
4. Test navigation responsiveness on mobile/tablet
5. Verify quick action buttons navigate correctly
6. Test search functionality works across different entities
7. Check profile dropdown and settings work
8. Confirm role-based navigation hiding works correctly

## Expected Output
- Complete role-based dashboard system
- Responsive navigation with proper role restrictions
- Working statistics and data displays
- Functional search and filter capabilities
- User-friendly interface with consistent design
- Mobile-responsive layouts

## Dependencies
- Task 4.2 (Booking System with Multi-Level Approval Workflow)

## Time Estimate
5-7 hours

## Notes
- Focus on user experience and intuitive design
- Ensure consistent styling throughout
- Test on different screen sizes
- Consider loading states for dashboard data
- Plan for future dashboard customization features