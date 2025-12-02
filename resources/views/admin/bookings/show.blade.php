<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Booking Details') }} - {{ $booking->booking_number }}
            </h2>
            <a href="{{ route('admin.bookings.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-1.5 px-3 rounded text-sm">
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Main Details -->
                <div class="md:col-span-2 space-y-4">
                    <!-- Booking Information -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-4 text-gray-900 dark:text-gray-100">
                            <h3 class="text-base font-semibold mb-3">Booking Information</h3>
                            
                            <dl class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Booking Number</dt>
                                    <dd class="mt-1 text-xs font-semibold">{{ $booking->booking_number }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Status</dt>
                                    <dd class="mt-1">
                                        @if($booking->status === 'pending')
                                            <span class="text-xs font-semibold text-yellow-700 dark:text-yellow-300">
                                                Pending (Level {{ $booking->current_approval_level }}/2)
                                            </span>
                                        @elseif($booking->status === 'approved')
                                            <span class="text-xs font-semibold text-green-700 dark:text-green-300">
                                                Approved
                                            </span>
                                        @elseif($booking->status === 'completed')
                                            <span class="text-xs font-semibold text-blue-700 dark:text-blue-300">
                                                Completed
                                            </span>
                                        @elseif($booking->status === 'rejected')
                                            <span class="text-xs font-semibold text-red-700 dark:text-red-300">
                                                Rejected
                                            </span>
                                        @else
                                            <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                Cancelled
                                            </span>
                                        @endif
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Start Date</dt>
                                    <dd class="mt-1 text-xs">{{ $booking->start_datetime->format('d M Y') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">End Date</dt>
                                    <dd class="mt-1 text-xs">{{ $booking->end_datetime->format('d M Y') }}</dd>
                                </div>
                                <div class="md:col-span-2">
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Purpose</dt>
                                    <dd class="mt-1 text-xs">{{ $booking->purpose }}</dd>
                                </div>
                                @if($booking->notes)
                                <div class="md:col-span-2">
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Notes</dt>
                                    <dd class="mt-1 text-xs">{{ $booking->notes }}</dd>
                                </div>
                                @endif
                            </dl>
                        </div>
                    </div>

                    <!-- Vehicle & Driver Details -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-4 text-gray-900 dark:text-gray-100">
                            <h3 class="text-base font-semibold mb-3">Vehicle & Driver Details</h3>
                            
                            <dl class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Vehicle</dt>
                                    <dd class="mt-1 text-xs">
                                        {{ $booking->vehicle->license_plate }}<br>
                                        <span class="text-xs text-gray-500">
                                            {{ ucfirst($booking->vehicle->type) }} - {{ ucfirst($booking->vehicle->ownership) }}
                                        </span>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Driver</dt>
                                    <dd class="mt-1 text-xs">
                                        {{ $booking->driver->name }}<br>
                                        <span class="text-xs text-gray-500">{{ $booking->driver->license_number }}</span>
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Approval Timeline -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-4 text-gray-900 dark:text-gray-100">
                            <h3 class="text-base font-semibold mb-3">Approval Timeline</h3>
                            
                            <div class="space-y-3">
                                @foreach($booking->approvals as $approval)
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            @if($approval->status === 'approved')
                                                <div class="h-6 w-6 rounded-full bg-green-100 flex items-center justify-center">
                                                    <svg class="h-4 w-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                </div>
                                            @elseif($approval->status === 'rejected')
                                                <div class="h-6 w-6 rounded-full bg-red-100 flex items-center justify-center">
                                                    <svg class="h-4 w-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                    </svg>
                                                </div>
                                            @else
                                                <div class="h-6 w-6 rounded-full bg-gray-100 flex items-center justify-center">
                                                    <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4 flex-1">
                                            <div class="flex items-center justify-between">
                                                <h4 class="text-xs font-medium">
                                                    Level {{ $approval->approval_level }} - {{ $approval->approver->name }}
                                                </h4>
                                                <span class="text-xs text-gray-500">
                                                    @if($approval->status === 'pending')
                                                        Pending
                                                    @else
                                                        {{ $approval->approved_at?->format('d M Y, H:i') }}
                                                    @endif
                                                </span>
                                            </div>
                                            <p class="text-xs text-gray-500">{{ $approval->approver->email }}</p>
                                            @if($approval->notes)
                                                <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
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
                        <div class="p-4 text-gray-900 dark:text-gray-100">
                            <h3 class="text-base font-semibold mb-3">Actions</h3>
                            
                            <div class="space-y-2">
                                @if($booking->status === 'pending')
                                    <a href="{{ route('admin.bookings.edit', $booking) }}" class="block w-full bg-green-500 hover:bg-green-700 text-white font-bold py-1.5 px-3 rounded text-center text-sm">
                                        Edit Booking
                                    </a>
                                    
                                    <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-1.5 px-3 rounded text-sm">
                                            Cancel Booking
                                        </button>
                                    </form>
                                @endif

                                @if($booking->status === 'approved')
                                    <button class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-1.5 px-3 rounded text-sm">
                                        Mark as Completed
                                    </button>
                                @endif
                            </div>

                            <hr class="my-3 border-gray-200 dark:border-gray-700">

                            <div class="text-xs text-gray-500 dark:text-gray-400 space-y-2">
                                <p><strong>Created:</strong><br>{{ $booking->created_at->format('d M Y, H:i') }}</p>
                                <p><strong>Last Updated:</strong><br>{{ $booking->updated_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
