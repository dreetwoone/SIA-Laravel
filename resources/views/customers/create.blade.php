<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Add Customer
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-lg mx-auto">
            <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">

                {{-- ✅ REAL FORM START --}}
                <form method="POST" action="{{ route('customers.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200">Name</label>
                        <input type="text" name="name"
                               class="w-full border rounded p-2 dark:bg-white-900 dark:text-white"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200">Address</label>
                        <textarea name="address"
                                  class="w-full border rounded p-2 dark:bg-white-900 dark:text-white"
                                  required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200">Gender</label>
                        <select name="gender"
                                class="w-full border rounded p-2 dark:bg-white-900 dark:text-white"
                                required>
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 dark:text-gray-200">Date of Birth</label>
                        <input type="date" name="dob"
                               class="w-full border rounded p-2 dark:bg-white-900 dark:text-white"
                               required>
                    </div>

                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded">
                        Save customer
                    </button>
                </form>
                {{-- ✅ REAL FORM END --}}

            </div>
        </div>
    </div>
</x-app-layout>