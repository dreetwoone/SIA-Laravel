<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Edit Customer
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-lg mx-auto">
            <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">

                <!-- ✅ FORM START -->
                <form method="POST" action="{{ route('customers.update', $customer) }}">
                    @csrf
                    @method('PUT')

                    <!-- Name -->
                    <div class="mb-4">
                        <label class="block text-white-700 dark:text-gray-200 mb-1">
                            Name
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ $customer->name }}"
                               class="w-full border rounded p-2 dark:bg-white-900 dark:text-white"
                               required>
                    </div>

                    <!-- Address -->
                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200 mb-1">
                            Address
                        </label>
                        <textarea name="address"
                                  class="w-full border rounded p-2 dark:bg-white-900 dark:text-white"
                                  required>{{ $customer->address }}</textarea>
                    </div>

                    <!-- Gender -->
                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200 mb-1">
                            Gender
                        </label>
                        <select name="gender"
                                class="w-full border rounded p-2 dark:bg-white-900 dark:text-white"
                                required>
                            <option value="">Select</option>
                            <option value="Male" {{ $customer->gender === 'Male' ? 'selected' : '' }}>
                                Male
                            </option>
                            <option value="Female" {{ $customer->gender === 'Female' ? 'selected' : '' }}>
                                Female
                            </option>
                        </select>
                    </div>

                    <!-- Date of Birth -->
                    <div class="mb-6">
                        <label class="block text-gray-700 dark:text-gray-200 mb-1">
                            Date of Birth
                        </label>
                        <input type="date"
                               name="dob"
                               value="{{ $customer->dob }}"
                               class="w-full border rounded p-2 dark:bg-white-900 dark:text-white"
                               required>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('customers.index') }}"
                           class="px-4 py-2 bg-gray-500 text-white rounded">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
                            Update
                        </button>
                    </div>

                </form>
                <!-- ✅ FORM END -->

            </div>
        </div>
    </div>
</x-app-layout>