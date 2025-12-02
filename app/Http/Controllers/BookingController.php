<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingApproval;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\User;
use App\Exports\BookingsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Booking::with(['vehicle', 'driver', 'admin']);

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%")
                  ->orWhereHas('driver', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vehicles = Vehicle::available()->get();
        $drivers = Driver::available()->get();
        $approvers = User::where('role', 'approver')->where('is_active', true)->get();

        return view('admin.bookings.create', compact('vehicles', 'drivers', 'approvers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'purpose' => 'required|string|max:1000',
            'start_datetime' => 'required|date|after:now',
            'end_datetime' => 'required|date|after:start_datetime',
            'destination' => 'required|string|max:255',
            'approver_level_1' => 'required|exists:users,id',
            'approver_level_2' => 'required|exists:users,id',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check vehicle availability
        $conflict = Booking::where('vehicle_id', $request->vehicle_id)
            ->where('status', '!=', 'rejected')
            ->where('status', '!=', 'cancelled')
            ->where(function($query) use ($request) {
                $query->whereBetween('start_datetime', [$request->start_datetime, $request->end_datetime])
                      ->orWhereBetween('end_datetime', [$request->start_datetime, $request->end_datetime])
                      ->orWhere(function($q) use ($request) {
                          $q->where('start_datetime', '<=', $request->start_datetime)
                            ->where('end_datetime', '>=', $request->end_datetime);
                      });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['vehicle_id' => 'Vehicle is already booked for the selected time period.'])->withInput();
        }

        DB::beginTransaction();
        try {
            // Generate booking number
            $today = Carbon::today();
            $lastBooking = Booking::whereDate('created_at', $today)->latest()->first();
            $sequence = $lastBooking ? intval(substr($lastBooking->booking_number, -4)) + 1 : 1;
            $bookingNumber = 'BK-' . $today->format('Ymd') . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

            // Create booking
            $booking = Booking::create([
                'booking_number' => $bookingNumber,
                'admin_id' => Auth::id(),
                'vehicle_id' => $request->vehicle_id,
                'driver_id' => $request->driver_id,
                'purpose' => $request->purpose,
                'start_datetime' => $request->start_datetime,
                'end_datetime' => $request->end_datetime,
                'destination' => $request->destination,
                'status' => 'pending',
                'current_approval_level' => 0,
                'required_approval_levels' => 2,
                'notes' => $request->notes,
            ]);

            // Create approval level 1
            BookingApproval::create([
                'booking_id' => $booking->id,
                'approver_id' => $request->approver_level_1,
                'approval_level' => 1,
                'status' => 'pending',
            ]);

            // Create approval level 2
            BookingApproval::create([
                'booking_id' => $booking->id,
                'approver_id' => $request->approver_level_2,
                'approval_level' => 2,
                'status' => 'pending',
            ]);

            // Update vehicle status
            Vehicle::find($request->vehicle_id)->update(['status' => 'in_use']);

            // Update driver status
            Driver::find($request->driver_id)->update(['status' => 'on_duty']);

            DB::commit();

            return redirect()->route('admin.bookings.index')->with('success', 'Booking created successfully! Waiting for approval.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to create booking: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        $booking->load(['vehicle', 'driver', 'admin', 'approvals.approver']);
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return redirect()->route('admin.bookings.index')->withErrors(['error' => 'Only pending bookings can be edited.']);
        }

        $vehicles = Vehicle::available()->orWhere('id', $booking->vehicle_id)->get();
        $drivers = Driver::available()->orWhere('id', $booking->driver_id)->get();
        $approvers = User::where('role', 'approver')->where('is_active', true)->get();

        return view('admin.bookings.edit', compact('booking', 'vehicles', 'drivers', 'approvers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return redirect()->route('admin.bookings.index')->withErrors(['error' => 'Only pending bookings can be updated.']);
        }

        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'purpose' => 'required|string|max:1000',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after:start_datetime',
            'destination' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            // Release old vehicle/driver if changed
            if ($booking->vehicle_id != $request->vehicle_id) {
                Vehicle::find($booking->vehicle_id)->update(['status' => 'available']);
                Vehicle::find($request->vehicle_id)->update(['status' => 'in_use']);
            }

            if ($booking->driver_id != $request->driver_id) {
                Driver::find($booking->driver_id)->update(['status' => 'available']);
                Driver::find($request->driver_id)->update(['status' => 'on_duty']);
            }

            $booking->update($validated);

            DB::commit();

            return redirect()->route('admin.bookings.index')->with('success', 'Booking updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update booking: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return redirect()->route('admin.bookings.index')->withErrors(['error' => 'Only pending bookings can be cancelled.']);
        }

        DB::beginTransaction();
        try {
            // Release vehicle and driver
            Vehicle::find($booking->vehicle_id)->update(['status' => 'available']);
            Driver::find($booking->driver_id)->update(['status' => 'available']);

            $booking->update(['status' => 'cancelled']);
            $booking->delete(); // Soft delete

            DB::commit();

            return redirect()->route('admin.bookings.index')->with('success', 'Booking cancelled successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to cancel booking: ' . $e->getMessage()]);
        }
    }

    /**
     * Export bookings to Excel.
     */
    public function export(Request $request)
    {
        try {
            $request->validate([
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'status' => 'nullable|in:pending,approved,completed,rejected,cancelled',
            ]);

            $startDate = $request->start_date;
            $endDate = $request->end_date;
            $status = $request->status;

            $filename = 'bookings_report_' . now()->format('Y-m-d_His') . '.xlsx';

            return Excel::download(new BookingsExport($startDate, $endDate, $status), $filename);
        } catch (\Exception $e) {
            return redirect()->route('admin.bookings.index')->withErrors(['error' => 'Failed to export bookings: ' . $e->getMessage()]);
        }
    }
}
