<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Review Booking') }} - {{ $booking->booking_number }}
            </h2>
            <a href="{{ route('approver.approvals.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Main Details -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Booking Information -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-semibold mb-4">Booking Information</h3>
                            
                            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Booking Number</dt>
                                    <dd class="mt-1 text-sm font-semibold">{{ $booking->booking_number }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Current Status</dt>
                                    <dd class="mt-1">
                                        <span class="text-xs font-semibold text-yellow-700 dark:text-yellow-300">
                                            Pending (Level {{ $booking->current_approval_level + 1 }}/2)
                                        </span>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Start Date</dt>
                                    <dd class="mt-1 text-sm">{{ $booking->start_datetime->format('d M Y') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">End Date</dt>
                                    <dd class="mt-1 text-sm">{{ $booking->end_datetime->format('d M Y') }}</dd>
                                </div>
                                <div class="md:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Purpose</dt>
                                    <dd class="mt-1 text-sm">{{ $booking->purpose }}</dd>
                                </div>
                                @if($booking->notes)
                                <div class="md:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Admin Notes</dt>
                                    <dd class="mt-1 text-sm">{{ $booking->notes }}</dd>
                                </div>
                                @endif
                            </dl>
                        </div>
                    </div>

                    <!-- Vehicle & Driver Details -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-semibold mb-4">Vehicle & Driver Details</h3>
                            
                            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Vehicle</dt>
                                    <dd class="mt-1 text-sm">
                                        <strong>{{ $booking->vehicle->license_plate }}</strong><br>
                                        Type: {{ ucfirst($booking->vehicle->type) }}<br>
                                        Ownership: {{ ucfirst($booking->vehicle->ownership) }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Driver</dt>
                                    <dd class="mt-1 text-sm">
                                        <strong>{{ $booking->driver->name }}</strong><br>
                                        License: {{ $booking->driver->license_number }}<br>
                                        Phone: {{ $booking->driver->phone }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Approval Timeline -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-semibold mb-4">Approval Timeline</h3>
                            
                            <div class="space-y-4">
                                @foreach($booking->approvals as $approval)
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            @if($approval->status === 'approved')
                                                <div class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center">
                                                    <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                </div>
                                            @elseif($approval->status === 'pending' && $approval->id === $userApproval->id)
                                                <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center ring-2 ring-blue-500">
                                                    <svg class="h-5 w-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                    </svg>
                                                </div>
                                            @else
                                                <div class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center">
                                                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4 flex-1">
                                            <div class="flex items-center justify-between">
                                                <h4 class="text-sm font-medium">
                                                    Level {{ $approval->approval_level }} - {{ $approval->approver->name }}
                                                    @if($approval->id === $userApproval->id)
                                                        <span class="ml-2 text-xs font-semibold text-blue-700 dark:text-blue-300">(You)</span>
                                                    @endif
                                                </h4>
                                                <span class="text-xs text-gray-500">
                                                    @if($approval->status === 'pending')
                                                        Pending
                                                    @else
                                                        {{ $approval->approved_at?->format('d M Y, H:i') }}
                                                    @endif
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-500">{{ $approval->approver->email }}</p>
                                            @if($approval->notes)
                                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                                    <em>"{{ $approval->notes }}"</em>
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions Sidebar -->
                <div class="md:col-span-1">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg sticky top-4">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-semibold mb-4">Your Decision</h3>
                            
                            <!-- Approve Form -->
                            <form action="{{ route('approver.approvals.approve', $booking) }}" method="POST" class="mb-4">
                                @csrf
                                <div class="mb-3">
                                    <label for="approve_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Approval Notes (Optional)
                                    </label>
                                    <textarea name="notes" id="approve_notes" rows="3" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" placeholder="Add any comments..."></textarea>
                                </div>
                                <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure you want to approve this booking?')">
                                    ✓ Approve Booking
                                </button>
                            </form>

                            <hr class="my-4 border-gray-200 dark:border-gray-700">

                            <!-- Reject Form -->
                            <form action="{{ route('approver.approvals.reject', $booking) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="reject_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Rejection Reason <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="notes" id="reject_notes" rows="3" required class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" placeholder="Please provide a reason for rejection..."></textarea>
                                </div>
                                <button type="submit" class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure you want to reject this booking? This action cannot be undone.')">
                                    ✗ Reject Booking
                                </button>
                            </form>

                            <hr class="my-4 border-gray-200 dark:border-gray-700">

                            <div class="text-sm text-gray-500 dark:text-gray-400 space-y-2">
                                <p><strong>Submitted:</strong><br>{{ $booking->created_at->format('d M Y, H:i') }}</p>
                                <p><strong>Your Approval Level:</strong><br>Level {{ $userApproval->approval_level }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
