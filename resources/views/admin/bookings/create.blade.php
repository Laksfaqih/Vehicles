<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Create New Booking') }}
            </h2>
            <a href="{{ route('admin.bookings.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-1.5 px-3 rounded text-sm">
                Back to List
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
                    <form method="POST" action="{{ route('admin.bookings.store') }}">
                        @csrf

                        <!-- Vehicle Selection -->
                        <div class="mb-3">
                            <label for="vehicle_id" class="block text-xs font-medium text-gray-700 dark:text-gray-300">
                                Vehicle <span class="text-red-500">*</span>
                            </label>
                            <select name="vehicle_id" id="vehicle_id" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Select Vehicle --</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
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
                                <option value="">-- Select Driver --</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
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
                            <textarea name="purpose" id="purpose" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Enter the purpose of this booking...">{{ old('purpose') }}</textarea>
                        </div>

                        <!-- Date Range -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                            <div>
                                <label for="start_datetime" class="block text-xs font-medium text-gray-700 dark:text-gray-300">
                                    Start Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="start_datetime" id="start_datetime" value="{{ old('start_datetime') }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="end_datetime" class="block text-xs font-medium text-gray-700 dark:text-gray-300">
                                    End Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="end_datetime" id="end_datetime" value="{{ old('end_datetime') }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>

                        <!-- Approvers Selection -->
                        <div class="mb-3">
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Approvers (Select 2) <span class="text-red-500">*</span>
                            </label>
                            <div class="space-y-2">
                                @foreach($approvers as $approver)
                                    <div class="flex items-center">
                                        <input type="checkbox" name="approvers[]" id="approver_{{ $approver->id }}" value="{{ $approver->id }}" 
                                            {{ is_array(old('approvers')) && in_array($approver->id, old('approvers')) ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <label for="approver_{{ $approver->id }}" class="ml-2 text-xs text-gray-700 dark:text-gray-300">
                                            {{ $approver->name }} ({{ $approver->email }})
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Please select exactly 2 approvers for the booking.</p>
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label for="notes" class="block text-xs font-medium text-gray-700 dark:text-gray-300">
                                Notes (Optional)
                            </label>
                            <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Any additional notes...">{{ old('notes') }}</textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('admin.bookings.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-1.5 px-3 rounded text-sm">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1.5 px-3 rounded text-sm">
                                Create Booking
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

        // Limit approver selection to 2
        const checkboxes = document.querySelectorAll('input[name="approvers[]"]');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const checkedCount = document.querySelectorAll('input[name="approvers[]"]:checked').length;
                if (checkedCount > 2) {
                    this.checked = false;
                    alert('You can only select up to 2 approvers.');
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
