# Task 4.2: Booking System with Multi-Level Approval Workflow

## Objective
Implement the core booking system with a sophisticated multi-level approval workflow, allowing admins to create bookings and approvers to review them through defined approval levels.

## Complexity: Very Large

## Prerequisites
- Vehicle and driver management implemented (Task 4.1)
- Authorization system functional

## Implementation Steps

### 1. Create Booking Controllers
- [ ] Create BookingController:
  ```bash
  php artisan make:controller BookingController --resource
  ```
  - Handle all booking CRUD operations
  - Implement approval workflow logic
  - Add status management

- [ ] Create ApprovalController:
  ```bash
  php artisan make:controller ApprovalController
  ```
  - Handle approval/rejection actions
  - Manage approval workflow progression
  - Add approval notes functionality

### 2. Create Booking Management Views

#### Admin Views:
- [ ] Create booking listing (`resources/views/admin/bookings/index.blade.php`):
  - Table with all bookings and their status
  - Filter by status, date range, vehicle
  - Search functionality
  - Action buttons (View, Edit, Cancel)

- [ ] Create booking form (`resources/views/admin/bookings/create.blade.php`):
  - Vehicle selection dropdown
  - Driver assignment dropdown
  - Date range picker (start/end dates)
  - Purpose/description field
  - Location fields (start/end)
  - Submit for approval button

- [ ] Create booking detail view (`resources/views/admin/bookings/show.blade.php`):
  - Complete booking information
  - Approval history timeline
  - Current approval status
  - Action buttons based on status

#### Approver Views:
- [ ] Create approval dashboard (`resources/views/approver/pending-approvals.blade.php`):
  - List of pending approvals for the user
  - Booking details summary
  - Approve/Reject buttons
  - Notes input field

### 3. Implement Booking Controller Logic

- [ ] Index method:
  - Fetch bookings based on user role
  - Admins see all bookings
  - Implement filtering and search
  - Add pagination support

- [ ] Create/Store methods:
  - Validate booking data
  - Check vehicle/driver availability
  - Create booking record
  - Initialize approval workflow
  - Send notifications to approvers

- [ ] Show method:
  - Display booking details
  - Show approval history
  - Calculate current approval level
  - Show available actions

- [ ] Update method:
  - Allow editing of pending bookings only
  - Re-validate availability
  - Reset approval workflow if needed

- [ ] Cancel/Destroy method:
  - Cancel bookings with proper status
  - Notify relevant parties
  - Update vehicle/driver availability

### 4. Implement Approval Workflow Logic

- [ ] Create ApprovalService (`app/Services/ApprovalService.php`):
  ```php
  public function initializeApprovalWorkflow(Booking $booking): void
  public function processApproval(Booking $booking, User $approver, string $action, ?string $notes): bool
  public function getNextApprovalLevel(Booking $booking): ?ApprovalLevel
  public function canUserApprove(Booking $booking, User $user): bool
  public function completeApprovalWorkflow(Booking $booking): void
  ```

### 5. Create Approval Controller Logic
- [ ] Approve method:
  - Validate user can approve at current level
  - Update approval record
  - Progress to next level or complete
  - Send notifications
  - Update booking status

- [ ] Reject method:
  - Record rejection with notes
  - Update booking status to rejected
  - Notify admin and relevant parties
  - Stop approval workflow

- [ ] Index method (for approvers):
  - Show pending approvals for the user
  - Filter by approval level
  - Include booking details

### 6. Create Form Request Classes
- [ ] Create BookingRequest:
  ```bash
  php artisan make:request StoreBookingRequest
  php artisan make:request UpdateBookingRequest
  ```
  - Validation rules for booking data
  - Date validation (start date < end date)
  - Vehicle/driver availability validation

- [ ] Create ApprovalRequest:
  ```bash
  php artisan make:request ProcessApprovalRequest
  ```
  - Validation for approval actions
  - Required notes for rejections
  - Status validation

### 7. Implement Business Logic Methods

- [ ] Add methods to Booking model:
  ```php
  public function getCurrentApprovalLevel(): ?ApprovalLevel
  public function needsApproval(): bool
  public function canBeApprovedBy(User $user): bool
  public function approve(User $approver, ?string $notes = null): bool
  public function reject(User $approver, string $notes): bool
  public function isFullyApproved(): bool
  public function getApprovalProgress(): int
  ```

- [ ] Add methods to User model:
  ```php
  public function getPendingApprovals(): Collection
  public function canApproveLevel(int $level): bool
  public function getApprovableBookings(): Collection
  ```

### 8. Create Notification System
- [ ] Create booking approval notifications:
  ```bash
  php artisan make:notification BookingApprovalRequired
  php artisan make:notification BookingApproved  
  php artisan make:notification BookingRejected
  ```

- [ ] Implement notification logic:
  - Notify approvers when approval needed
  - Notify admins when booking approved/rejected
  - Email notifications for important events

### 9. Add Advanced Booking Features

- [ ] Conflict detection:
  - Check vehicle availability for date range
  - Check driver availability for date range
  - Prevent double booking
  - Show alternative suggestions

- [ ] Booking modification workflow:
  - Allow edits only for pending bookings
  - Reset approval workflow for significant changes
  - Track modification history

- [ ] Bulk approval features:
  - Allow approvers to approve multiple bookings
  - Batch approval actions
  - Bulk rejection with common notes

### 10. Implement Status Tracking
- [ ] Booking status flow:
  - Pending → In Approval → Approved → Completed
  - Pending → In Approval → Rejected
  - Approved → Cancelled (with proper authorization)

- [ ] Approval level progression:
  - Level 1 → Level 2 → ... → Fully Approved
  - Track which level each booking is at
  - Handle skipped levels if needed

## Booking Form Fields:
- Vehicle (dropdown, required)
- Driver (dropdown, required)
- Start Date/Time (required)
- End Date/Time (required)
- Start Location (required)
- End Location (required)
- Purpose/Description (required)
- Special Instructions (optional)

## Approval Workflow:
1. Admin creates booking → Status: Pending
2. System determines required approval levels
3. Booking sent to Level 1 approvers
4. Level 1 approval → Progress to Level 2
5. Level 2 approval → Status: Approved
6. Any rejection → Status: Rejected

## Acceptance Criteria
- [ ] Admins can create bookings successfully
- [ ] Vehicle/driver availability is properly checked
- [ ] Multi-level approval workflow functions correctly
- [ ] Approvers receive notifications for pending approvals
- [ ] Approval/rejection actions work properly
- [ ] Booking status updates correctly throughout workflow
- [ ] Conflict detection prevents double bookings
- [ ] Only authorized users can perform actions
- [ ] Approval history is properly tracked

## Verification Steps
1. Login as admin and create a new booking
2. Verify vehicle/driver availability checking works
3. Login as Level 1 approver and approve the booking
4. Login as Level 2 approver and complete approval
5. Test rejection workflow with notes
6. Verify notifications are sent appropriately
7. Test conflict detection with overlapping bookings
8. Check that booking status updates correctly
9. Verify unauthorized users cannot access functions

## Expected Output
- Complete booking creation and management system
- Working multi-level approval workflow
- Proper conflict detection and prevention
- Notification system for approval events
- Status tracking throughout booking lifecycle
- Role-based access to booking functions

## Dependencies
- Task 4.1 (Vehicle and Driver Management)

## Time Estimate
10-12 hours

## Notes
- This is the most complex feature - break into smaller chunks if needed
- Focus on approval workflow logic - it's critical
- Test thoroughly with various scenarios
- Consider edge cases in approval flow
- Plan for future workflow customization