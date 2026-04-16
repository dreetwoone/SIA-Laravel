<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Customer Details') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto">
        Name: {{ $customer->name }}
        Address: {{ $customer->address }}
        Gender: {{ $customer->gender }}
        Date of Birth: {{ $customer->dob }}

        {{ route('customers.index') }} class="text-blue-600 mt-4 inline-block">
            Back
        </a>
    </div>
</x-app-layout>
``