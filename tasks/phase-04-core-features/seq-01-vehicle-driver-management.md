# Task 4.1: Vehicle and Driver Management

## Objective
Implement comprehensive vehicle and driver management features for admins, including CRUD operations, status management, and assignment capabilities.

## Complexity: Large

## Prerequisites
- Authorization system implemented (Task 3.2)
- Models and relationships established

## Implementation Steps

### 1. Create Vehicle Management Controllers
- [ ] Create VehicleController:
  ```bash
  php artisan make:controller VehicleController --resource
  ```
  - Implement all CRUD methods
  - Add status update functionality
  - Include bulk actions support

### 2. Create Driver Management Controllers  
- [ ] Create DriverController:
  ```bash
  php artisan make:controller DriverController --resource
  ```
  - Implement all CRUD methods
  - Add license validation
  - Include availability management

### 3. Create Vehicle Management Views
- [ ] Create vehicle listing page (`resources/views/admin/vehicles/index.blade.php`):
  - Responsive table with vehicle details
  - Status indicators (available, in-use, maintenance)
  - Search and filter functionality
  - Pagination support
  - Action buttons (Edit, Delete, Change Status)

- [ ] Create vehicle form pages:
  - `create.blade.php` - Add new vehicle form
  - `edit.blade.php` - Edit vehicle form  
  - `show.blade.php` - Vehicle detail view

### 4. Create Driver Management Views
- [ ] Create driver listing page (`resources/views/admin/drivers/index.blade.php`):
  - Table with driver information
  - Status indicators (active, inactive)
  - Search by name, license number
  - Contact information display
  - Action buttons

- [ ] Create driver form pages:
  - `create.blade.php` - Add new driver form
  - `edit.blade.php` - Edit driver form
  - `show.blade.php` - Driver detail view with assignment history

### 5. Implement Vehicle Controller Logic
- [ ] Index method:
  - Fetch all vehicles with pagination
  - Implement search functionality
  - Add filtering by status/type
  - Include sorting options

- [ ] Store method:
  - Validate vehicle data
  - Check license plate uniqueness
  - Save vehicle with proper status
  - Redirect with success message

- [ ] Update method:
  - Validate input data
  - Update vehicle information
  - Handle status changes
  - Log status change history

- [ ] Destroy method:
  - Check if vehicle is currently assigned
  - Soft delete or hard delete based on business rules
  - Handle dependencies properly

### 6. Implement Driver Controller Logic  
- [ ] Index method:
  - Fetch drivers with pagination
  - Implement search functionality
  - Add status filtering
  - Include contact information

- [ ] Store method:
  - Validate driver data
  - Check license number uniqueness
  - Validate contact information
  - Save with proper status

- [ ] Update method:
  - Validate input data
  - Update driver information
  - Handle status changes
  - Maintain assignment history

### 7. Create Form Request Classes
- [ ] Create VehicleRequest:
  ```bash
  php artisan make:request StoreVehicleRequest
  php artisan make:request UpdateVehicleRequest
  ```
  - Validation rules for vehicle data
  - Custom validation messages
  - License plate format validation

- [ ] Create DriverRequest:
  ```bash
  php artisan make:request StoreDriverRequest  
  php artisan make:request UpdateDriverRequest
  ```
  - Validation rules for driver data
  - License number format validation
  - Contact information validation

### 8. Add Advanced Features
- [ ] Vehicle availability checker:
  - Check if vehicle is available for specific dates
  - Handle maintenance schedules
  - Show current assignment status

- [ ] Driver availability checker:
  - Check driver availability for date ranges
  - Handle driver schedules
  - Show current assignments

- [ ] Bulk operations:
  - Change status for multiple vehicles
  - Update multiple driver statuses
  - Export vehicle/driver lists

### 9. Implement Status Management
- [ ] Vehicle status workflow:
  - Available → In Use → Available
  - Available → Maintenance → Available
  - Status change logging
  - Notification on status changes

- [ ] Driver status management:
  - Active/Inactive toggle
  - Availability scheduling
  - Assignment tracking

### 10. Add Data Export Features
- [ ] Export vehicle list to Excel
- [ ] Export driver list to Excel
- [ ] Include filtering in exports
- [ ] Add export date ranges

## Vehicle Form Fields:
- Name (required)
- License Plate (required, unique)
- Type (Truck, Car, Van, etc.)
- Capacity (passengers/cargo)
- Fuel Type (Gasoline, Diesel, Electric)
- Status (Available, In Use, Maintenance, Retired)

## Driver Form Fields:
- Name (required)
- License Number (required, unique)
- Phone (required)
- Email (optional)
- Status (Active, Inactive)

## Acceptance Criteria
- [ ] Vehicle CRUD operations work correctly
- [ ] Driver CRUD operations work correctly
- [ ] Form validations prevent invalid data
- [ ] Search and filtering functions properly
- [ ] Status management works as expected
- [ ] Pagination handles large datasets
- [ ] Export functionality works
- [ ] Only admins can access management features

## Verification Steps
1. Login as admin and access vehicle management
2. Create, edit, and delete vehicles successfully
3. Test vehicle status changes work properly
4. Verify driver CRUD operations
5. Test search and filter functionality
6. Check form validations prevent invalid data
7. Confirm pagination works with many records
8. Test export functionality
9. Verify non-admins cannot access these features

## Expected Output
- Complete vehicle management system
- Full driver management capabilities  
- Working search, filter, and pagination
- Proper form validation and error handling
- Export functionality for data management
- Admin-only access control

## Dependencies
- Task 3.2 (Role-Based Authorization and Middleware)

## Time Estimate
6-8 hours

## Notes
- Use consistent UI/UX patterns
- Implement proper error handling
- Add loading states for better UX
- Consider soft deletes for data integrity
- Plan for future vehicle tracking features