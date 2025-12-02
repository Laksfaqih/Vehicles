<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Booking') }} - {{ $booking->booking_number }}
            </h2>
            <a href="{{ route('admin.bookings.show', $booking) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-1.5 px-3 rounded text-sm">
                Back to Details
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Error Messages -->
            @if($errors->any())
                <div class="mb-3 bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded relative text-sm" role="alert">
                    <strong class="font-bold">Oops! There were some errors:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
                        @csrf
                        @method('PUT')

                        <!-- Vehicle Selection -->
                        <div class="mb-3">
                            <label for="vehicle_id" class="block text-xs font-medium text-gray-700 dark:text-gray-300">
                                Vehicle <span class="text-red-500">*</span>
                            </label>
                            <select name="vehicle_id" id="vehicle_id" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $booking->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                                        {{ $vehicle->license_plate }} - {{ ucfirst($vehicle->type) }} ({{ ucfirst($vehicle->ownership) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Driver Selection -->
                        <div class="mb-3">
                            <label for="driver_id" class="block text-xs font-medium text-gray-700 dark:text-gray-300">
                                Driver <span class="text-red-500">*</span>
                            </label>
                            <select name="driver_id" id="driver_id" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}" {{ old('driver_id', $booking->driver_id) == $driver->id ? 'selected' : '' }}>
                                        {{ $driver->name }} - {{ $driver->license_number }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Purpose -->
                        <div class="mb-3">
                            <label for="purpose" class="block text-xs font-medium text-gray-700 dark:text-gray-300">
                                Purpose <span class="text-red-500">*</span>
                            </label>
                            <textarea name="purpose" id="purpose" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('purpose', $booking->purpose) }}</textarea>
                        </div>

                        <!-- Date Range -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                            <div>
                                <label for="start_datetime" class="block text-xs font-medium text-gray-700 dark:text-gray-300">
                                    Start Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="start_datetime" id="start_datetime" value="{{ old('start_datetime', $booking->start_datetime->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="end_datetime" class="block text-xs font-medium text-gray-700 dark:text-gray-300">
                                    End Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="end_datetime" id="end_datetime" value="{{ old('end_datetime', $booking->end_datetime->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label for="notes" class="block text-xs font-medium text-gray-700 dark:text-gray-300">
                                Notes (Optional)
                            </label>
                            <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $booking->notes) }}</textarea>
                        </div>

                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-md p-3 mb-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-4 w-4 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-xs font-medium text-yellow-800 dark:text-yellow-200">
                                        Note about Approvers
                                    </h3>
                                    <div class="mt-2 text-xs text-yellow-700 dark:text-yellow-300">
                                        <p>Approvers cannot be changed after booking creation. Current approvers:</p>
                                        <ul class="list-disc list-inside mt-1">
                                            @foreach($booking->approvals as $approval)
                                                <li>{{ $approval->approver->name }} (Level {{ $approval->approval_level }}) - {{ ucfirst($approval->status) }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-1.5 px-3 rounded text-sm">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1.5 px-3 rounded text-sm">
                                Update Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Set minimum date to today
        document.getElementById('start_datetime').min = new Date().toISOString().split('T')[0];
        document.getElementById('end_datetime').min = new Date().toISOString().split('T')[0];

        // Update end date minimum when start date changes
        document.getElementById('start_datetime').addEventListener('change', function() {
            document.getElementById('end_datetime').min = this.value;
        });
    </script>
    @endpush
</x-app-layout>
