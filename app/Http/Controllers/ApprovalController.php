<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingApproval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    /**
     * Display a listing of pending approvals for the current approver.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get pending approvals for this approver
        $approvals = BookingApproval::with(['booking.vehicle', 'booking.driver'])
            ->where('approver_id', $user->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('approver.approvals.index', compact('approvals'));
    }

    /**
     * Display the specified booking for approval.
     */
    public function show(Booking $booking)
    {
        $booking->load(['vehicle', 'driver', 'approvals.approver']);
        
        // Check if current user has pending approval for this booking
        $userApproval = $booking->approvals()
            ->where('approver_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if (!$userApproval) {
            return redirect()->route('approver.approvals.index')
                ->with('error', 'You do not have permission to approve this booking.');
        }

        return view('approver.approvals.show', compact('booking', 'userApproval'));
    }

    /**
     * Approve the booking.
     */
    public function approve(Request $request, Booking $booking)
    {
        $user = Auth::user();
        
        // Find the pending approval for this user
        $approval = BookingApproval::where('booking_id', $booking->id)
            ->where('approver_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (!$approval) {
            return redirect()->route('approver.approvals.index')
                ->with('error', 'You do not have permission to approve this booking.');
        }

        // Validate notes (optional)
        $request->validate([
            'notes' => 'nullable|string|max:500'
        ]);

        // Update approval status
        $approval->update([
            'status' => 'approved',
            'notes' => $request->notes,
            'approved_at' => now()
        ]);

        // Check if all approvals are completed
        $pendingApprovals = $booking->approvals()->where('status', 'pending')->count();

        if ($pendingApprovals === 0) {
            // All approvals done, update booking status
            $booking->update([
                'status' => 'approved',
                'current_approval_level' => $approval->approval_level
            ]);

            return redirect()->route('approver.approvals.index')
                ->with('success', 'Booking approved successfully! All approval levels completed.');
        } else {
            // Move to next approval level
            $booking->update([
                'current_approval_level' => $approval->approval_level
            ]);

            return redirect()->route('approver.approvals.index')
                ->with('success', 'Booking approved successfully! Moved to next approval level.');
        }
    }

    /**
     * Reject the booking.
     */
    public function reject(Request $request, Booking $booking)
    {
        $user = Auth::user();
        
        // Find the pending approval for this user
        $approval = BookingApproval::where('booking_id', $booking->id)
            ->where('approver_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (!$approval) {
            return redirect()->route('approver.approvals.index')
                ->with('error', 'You do not have permission to reject this booking.');
        }

        // Validate rejection reason (required)
        $request->validate([
            'notes' => 'required|string|max:500'
        ], [
            'notes.required' => 'Please provide a reason for rejection.'
        ]);

        // Update approval status
        $approval->update([
            'status' => 'rejected',
            'notes' => $request->notes,
            'approved_at' => now()
        ]);

        // Update booking status to rejected
        $booking->update([
            'status' => 'rejected'
        ]);

        // Cancel all other pending approvals
        $booking->approvals()
            ->where('status', 'pending')
            ->update([
                'status' => 'cancelled',
                'notes' => 'Booking rejected by ' . $user->name
            ]);

        return redirect()->route('approver.approvals.index')
            ->with('success', 'Booking rejected successfully.');
    }
}
