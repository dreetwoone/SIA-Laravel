<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-4xl md:text-5xl font-extrabold mb-4 text-indigo-600">
                    Hello {{ Auth::user()->name }}!
                </h1>

                <p class="text-xl md:text-2xl text-gray-700 dark:text-gray-300 mb-6">
                    Welcome to your dashboard. You are successfully logged in!
                </p>

                <div class="mt-6 p-6 bg-blue-200 dark:bg-blue-900 rounded-xl shadow-lg">
                    <p class="text-2xl font-semibold text-blue-800 dark:text-blue-200">
                        Hello wassup maam!
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-gradient-to-r from-purple-400 to-indigo-500 text-white p-6 rounded-xl shadow-lg flex flex-col items-center md:items-start">
                    @php
                        $avatarNum = (Auth::id() % 3) + 1;
                    @endphp

                    <div class="w-20 h-20 mb-4 flex-none overflow-hidden rounded-full border-4 border-white/30 shadow-md">
                        <img src="{{ asset('images/avatars/capybara' . $avatarNum . '.jpg') }}" 
                            alt="Profile Avatar" 
                            class="w-full h-full object-cover">
                    </div>
                    
                    <h2 class="text-2xl font-bold mb-1">Profile Info</h2>
                    <p class="text-lg opacity-90">Name: {{ Auth::user()->name }}</p>
                    <p class="text-lg opacity-90">Email: {{ Auth::user()->email }}</p>
                </div>

                <div class="bg-gradient-to-r from-green-400 to-teal-500 text-white p-6 rounded-xl shadow-lg">
                    <h2 class="text-2xl font-bold mb-2">Socials</h2>
                    <ul class="list-disc list-inside text-lg">
                        <li>Facebook</li>
                        <li>Instagram</li>
                        <li>Twitter / X</li>
                    </ul>
                </div>

                <div class="bg-gradient-to-r from-pink-400 to-red-500 text-white p-6 rounded-xl shadow-lg">
                    <h2 class="text-2xl font-bold mb-2">Tips & Info</h2>
                    <p class="text-lg italic">
                        "Great things take time. Keep building!"
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>