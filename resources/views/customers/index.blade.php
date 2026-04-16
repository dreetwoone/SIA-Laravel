<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Customers
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Card -->
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">

                <!-- Header -->
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                        Customer List
                    </h3>

                    <a href="{{ route('customers.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        Add Customer
                    </a>
                </div>
                @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200 dark:border-gray-700">
                            <thead class="bg-gray-700 text-gray-200">
                                <tr>
                                    <th class="p-3 text-left align-middle">Name</th>
                                    <th class="p-3 text-left align-middle">Address</th>
                                    <th class="p-3 text-center align-middle">Gender</th>
                                    <th class="p-3 text-center align-middle">DOB</th>
                                    <th class="p-3 text-center align-middle">Actions</th>
                                </tr>
                            </thead>

                        <tbody>
                            @forelse ($customers as $customer)
                                <tr class="border-t dark:border-gray-700">
                                    <td class="p-3 text-gray-800 dark:text-gray-200">
                                        {{ $customer->name }}
                                    </td>
                                    <td class="p-3 text-gray-800 dark:text-gray-200">
                                        {{ $customer->address }}
                                    </td>
                                    <td class="p-3 text-gray-800 dark:text-gray-200">
                                        {{ $customer->gender }}
                                    </td>
                                    <td class="p-3 text-gray-800 dark:text-gray-200">
                                        {{ $customer->dob }}
                                    </td>
                                    <td class="p-3 align-middle">
                                        <div class="flex items-center justify-center gap-2">

                                            <!-- ✅ EDIT (WORKING) -->
                                            <a href="{{ route('customers.edit', $customer) }}"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                Edit
                                            </a>

                                            <!-- ✅ DELETE (WORKING) -->
                                            <form action="{{ route('customers.destroy', $customer) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this customer?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-4 text-center text-gray-500">
                                        No customers found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
