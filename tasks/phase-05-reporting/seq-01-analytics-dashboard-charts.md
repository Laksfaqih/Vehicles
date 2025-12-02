# Task 5.1: Analytics Dashboard with Charts

## Objective
Implement a comprehensive analytics dashboard using ApexCharts to visualize vehicle usage patterns, booking trends, and approval workflow metrics.

## Complexity: Large

## Prerequisites
- Dashboard views implemented (Task 4.3)
- ApexCharts library installed
- Sufficient test data available

## Implementation Steps

### 1. Install and Configure ApexCharts
- [ ] Verify ApexCharts is installed: `npm list apexcharts`
- [ ] Import ApexCharts in main JavaScript file
- [ ] Configure Tailwind CSS integration
- [ ] Set up chart theming and colors

### 2. Create Analytics Service
- [ ] Create AnalyticsService (`app/Services/AnalyticsService.php`):
  ```php
  public function getVehicleUsageData(string $period = 'month'): array
  public function getBookingTrendsData(string $period = 'month'): array
  public function getApprovalMetrics(string $period = 'month'): array
  public function getVehicleUtilizationRate(): array
  public function getPopularRoutes(): array
  public function getDriverPerformance(): array
  ```

### 3. Create Charts Component Structure
- [ ] Create base chart component (`resources/views/components/charts/base-chart.blade.php`):
  - Reusable chart container
  - Loading states
  - Error handling
  - Responsive design

- [ ] Create specific chart components:
  - `vehicle-usage-chart.blade.php`
  - `booking-trends-chart.blade.php`
  - `approval-metrics-chart.blade.php`
  - `utilization-chart.blade.php`

### 4. Implement Vehicle Usage Analytics

- [ ] Create vehicle usage chart:
  - Bar chart showing usage by vehicle
  - Time period filtering (week, month, quarter)
  - Drill-down to specific vehicle details
  - Color coding by vehicle status

- [ ] Implement vehicle utilization chart:
  - Donut chart showing utilization rates
  - Percentage breakdown (In Use, Available, Maintenance)
  - Interactive tooltips with details
  - Real-time updates

- [ ] Add vehicle performance metrics:
  - Most requested vehicles
  - Average usage duration
  - Peak usage times
  - Maintenance frequency

### 5. Create Booking Trends Analytics

- [ ] Implement booking trends chart:
  - Line chart showing booking volume over time
  - Multiple metrics (created, approved, completed)
  - Date range selection
  - Trend analysis indicators

- [ ] Create booking status distribution:
  - Pie chart showing status breakdown
  - Interactive segments
  - Real-time data updates
  - Export functionality

- [ ] Add seasonal analysis:
  - Monthly booking patterns
  - Day-of-week trends
  - Holiday impact analysis
  - Forecasting indicators

### 6. Implement Approval Workflow Analytics

- [ ] Create approval metrics dashboard:
  - Average approval time by level
  - Approval vs rejection rates
  - Bottleneck identification
  - Approver performance metrics

- [ ] Implement approval timeline chart:
  - Gantt-style chart showing approval flow
  - Level-by-level breakdown
  - Time spent at each level
  - Workflow efficiency metrics

- [ ] Add approver performance analytics:
  - Response time analysis
  - Approval success rates
  - Workload distribution
  - Performance comparisons

### 7. Create Analytics Controllers

- [ ] Create AnalyticsController:
  ```bash
  php artisan make:controller AnalyticsController
  ```
  - Handle chart data requests
  - Implement AJAX endpoints
  - Add caching for performance
  - Support date filtering

- [ ] Create ReportsController:
  ```bash
  php artisan make:controller ReportsController  
  ```
  - Generate detailed reports
  - Handle export requests
  - Manage report templates
  - Schedule periodic reports

### 8. Implement Chart Data Endpoints

- [ ] Create API routes for chart data:
  ```php
  Route::get('/api/analytics/vehicle-usage', [AnalyticsController::class, 'vehicleUsage']);
  Route::get('/api/analytics/booking-trends', [AnalyticsController::class, 'bookingTrends']);
  Route::get('/api/analytics/approval-metrics', [AnalyticsController::class, 'approvalMetrics']);
  ```

- [ ] Implement controller methods:
  ```php
  public function vehicleUsage(Request $request): JsonResponse
  public function bookingTrends(Request $request): JsonResponse  
  public function approvalMetrics(Request $request): JsonResponse
  ```

### 9. Add Advanced Chart Features

- [ ] Implement interactive features:
  - Zoom and pan functionality
  - Data point selection
  - Cross-chart filtering
  - Real-time updates

- [ ] Add chart customization:
  - Theme switching (light/dark)
  - Color palette selection
  - Chart type switching
  - Layout customization

- [ ] Create chart export features:
  - PNG/SVG export
  - PDF report generation
  - Data export to Excel/CSV
  - Scheduled report delivery

### 10. Create Analytics Dashboard Page

- [ ] Create main analytics view (`resources/views/admin/analytics.blade.php`):
  - Grid layout for multiple charts
  - Filter panel for date ranges
  - Export options
  - Refresh controls

- [ ] Implement dashboard filters:
  - Date range picker
  - Vehicle type filter
  - Department/user filter
  - Status filter

- [ ] Add dashboard controls:
  - Auto-refresh toggle
  - Chart layout options
  - Full-screen chart view
  - Print-friendly layout

## Chart Types and Data:

### Vehicle Usage Charts:
- **Bar Chart**: Usage hours by vehicle per month
- **Donut Chart**: Vehicle utilization rates
- **Heat Map**: Usage patterns by day/hour
- **Timeline**: Vehicle assignment schedule

### Booking Trends Charts:
- **Line Chart**: Booking volume trends
- **Area Chart**: Cumulative bookings over time
- **Bar Chart**: Bookings by purpose/department
- **Pie Chart**: Booking status distribution

### Approval Metrics Charts:
- **Funnel Chart**: Approval workflow progression
- **Bar Chart**: Average approval times by level
- **Gauge Chart**: Overall approval efficiency
- **Timeline**: Approval bottleneck analysis

## Acceptance Criteria
- [ ] All charts render correctly with sample data
- [ ] Interactive features work (tooltips, zoom, pan)
- [ ] Date filtering updates charts dynamically
- [ ] Charts are responsive across devices
- [ ] Export functionality works for all chart types
- [ ] Performance is acceptable with large datasets
- [ ] Charts update automatically with new data
- [ ] Error handling works when data is unavailable

## Verification Steps
1. Access analytics dashboard as admin user
2. Verify all charts load with meaningful data
3. Test date range filtering across charts
4. Try interactive features (click, hover, zoom)
5. Test export functionality for each chart type
6. Verify responsive design on mobile devices
7. Check performance with large datasets
8. Confirm error handling for empty/invalid data
9. Test real-time updates when data changes

## Expected Output
- Complete analytics dashboard with multiple chart types
- Interactive and responsive chart components
- Working filter and export functionality
- Performance-optimized data loading
- Professional-looking data visualizations
- Real-time data updates

## Dependencies
- Task 4.3 (Dashboard Views and Navigation)

## Time Estimate
6-8 hours

## Notes
- Focus on meaningful metrics for business users
- Ensure charts are accessible (proper contrast, labels)
- Optimize for performance with large datasets
- Consider caching chart data for better UX
- Plan for future metric additions