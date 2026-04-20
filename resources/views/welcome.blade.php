<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>System Architecture - Lab 3</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen flex items-center justify-center bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC]">

    <main class="max-w-4xl w-full mx-auto bg-white dark:bg-[#161615] rounded-lg shadow-lg flex flex-col lg:flex-row overflow-hidden">

        <section class="flex-1 p-8">
            <h1 class="text-2xl font-semibold mb-3">
                Welcome to my webpage, please log in to view the dashboard!
            </h1>

            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                This system demonstrates Laravel customization, dashboard styling, and dynamic user avatars.
            </p>

            <ul class="list-disc list-inside text-sm space-y-1 mb-6">
                <li>Customized Welcome Page</li>
                <li>Styled Dashboard</li>
                <li>Dynamic User Avatars</li>
            </ul>

            <div class="flex gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm rounded bg-indigo-600 text-white">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm rounded bg-indigo-600 text-white">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm rounded border">Register</a>
                    @endif
                @endauth
            </div>
        </section>

        <section class="flex items-center justify-center bg-[#fff2f2] dark:bg-[#1D0002] w-full lg:w-[420px] p-8">
            <img src="{{ asset('images/money.jpg') }}" 
                 alt="System Architecture Image" 
                 class="w-48 h-48 rounded-full object-cover shadow-lg border-4 border-white">
        </section>

    </main>
</body>
</html>