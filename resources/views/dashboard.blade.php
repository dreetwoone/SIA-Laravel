<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <!-- Main Greeting -->
                <h1 class="text-4xl md:text-5xl font-extrabold mb-4 text-indigo-600">
                    Hello {{ Auth::user()->name }}!
                </h1>
                <p class="text-xl md:text-2xl text-gray-700 mb-6">
                    Welcome to your dashboard. You are successfully logged in!
                </p>

                <!-- Extra Highlight Box -->
                <div class="mt-6 p-6 bg-blue-200 rounded-xl shadow-lg transform hover:scale-105 transition duration-300">
                    <p class="text-2xl font-semibold text-blue-800">Hello wassup maam!</p>
                </div>
            </div>

            <!-- Cool Cards Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="bg-gradient-to-r from-purple-400 to-indigo-500 text-white p-6 rounded-xl shadow-lg hover:shadow-2xl transition duration-300">
                    <h2 class="text-2xl font-bold mb-2">Profile Info</h2>
                    <p class="text-lg">Name: {{ Auth::user()->name }}</p>
                    <p class="text-lg">Email: {{ Auth::user()->email }}</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-gradient-to-r from-green-400 to-teal-500 text-white p-6 rounded-xl shadow-lg hover:shadow-2xl transition duration-300">
                    <h2 class="text-2xl font-bold mb-2">Socials!!</h2>
                    <ul class="list-disc list-inside text-lg">
                        <li>Facebook</li>
                        <li>Instagram</li>
                        <li>Twitter/X</li>
                    </ul>
                </div>

                <!-- Card 3 -->
                <div class="bg-gradient-to-r from-pink-400 to-red-500 text-white p-6 rounded-xl shadow-lg hover:shadow-2xl transition duration-300">
                    <h2 class="text-2xl font-bold mb-2">Tips & Info</h2>
                    <p class="text-lg">BOSS GARA-GARA SUMABAGAY TA TAWAGE KO 09384003602</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>