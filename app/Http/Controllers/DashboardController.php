<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\BookingApproval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard based on user role.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } else {
            return $this->approverDashboard();
        }
    }

    /**
     * Admin Dashboard with statistics and charts.
     */
    private function adminDashboard()
    {
        // Overall Statistics
        $stats = [
            'total_vehicles' => Vehicle::count(),
            'total_drivers' => Driver::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'approved_bookings' => Booking::where('status', 'approved')->count(),
            'completed_bookings' => Booking::where('status', 'completed')->count(),
            'rejected_bookings' => Booking::where('status', 'rejected')->count(),
        ];

        // Vehicle Usage Statistics (for chart)
        $vehicleUsage = Booking::select('vehicle_id', DB::raw('COUNT(*) as booking_count'))
            ->with('vehicle:id,license_plate,type')
            ->groupBy('vehicle_id')
            ->orderBy('booking_count', 'desc')
            ->limit(10)
            ->get();

        // Booking Status Distribution (for pie chart)
        $statusDistribution = Booking::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        // Monthly Booking Trends (last 6 months)
        // Database agnostic approach - use Eloquent
        $monthlyBookings = Booking::where('start_datetime', '>=', now()->subMonths(6))
            ->get()
            ->groupBy(function($booking) {
                return date('Y-m', strtotime($booking->start_datetime));
            })
            ->map(function($group, $key) {
                list($year, $month) = explode('-', $key);
                return (object) [
                    'year' => $year,
                    'month' => $month,
                    'count' => $group->count()
                ];
            })
            ->sortBy('year')
            ->values();

        // Recent Bookings
        $recentBookings = Booking::with(['vehicle', 'driver'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Vehicle Type Distribution
        $vehicleTypes = Vehicle::select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->get();

        // Vehicle Ownership Distribution
        $vehicleOwnership = Vehicle::select('ownership', DB::raw('COUNT(*) as count'))
            ->groupBy('ownership')
            ->get();

        return view('dashboard', compact(
            'stats',
            'vehicleUsage',
            'statusDistribution',
            'monthlyBookings',
            'recentBookings',
            'vehicleTypes',
            'vehicleOwnership'
        ));
    }

    /**
     * Approver Dashboard with pending approvals.
     */
    private function approverDashboard()
    {
        $user = Auth::user();

        // Statistics for approver
        $stats = [
            'pending_approvals' => BookingApproval::where('approver_id', $user->id)
                ->where('status', 'pending')
                ->count(),
            'approved_count' => BookingApproval::where('approver_id', $user->id)
                ->where('status', 'approved')
                ->count(),
            'rejected_count' => BookingApproval::where('approver_id', $user->id)
                ->where('status', 'rejected')
                ->count(),
        ];

        // Pending Approvals
        $pendingApprovals = BookingApproval::with(['booking.vehicle', 'booking.driver'])
            ->where('approver_id', $user->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent Approval History
        $recentApprovals = BookingApproval::with(['booking.vehicle', 'booking.driver'])
            ->where('approver_id', $user->id)
            ->whereIn('status', ['approved', 'rejected'])
            ->orderBy('approved_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'pendingApprovals', 'recentApprovals'));
    }
}
