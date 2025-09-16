<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"><head>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind & App CSS -->
    @vite('resources/css/app.css')

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Font Awesome (optional) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    @livewireStyles
</head>
<body class="antialiased bg-gray-950 font-inter">
    <div class="flex">
        <!-- Sidebar -->
        <x-layout.side-nav />

        <!-- Main Content Area -->
        <div class="flex-1">
            <!-- Top Nav -->
            <x-layout.top-nav />

            <!-- Page Content -->
            <main class="p-6">
                {{-- For classic Blade views --}}
                @yield('content')

                {{-- For Livewire components using <x-layouts.app> --}}
                {{ $slot ?? '' }}
            </main>
        </div>
    </div>
    @if (session()->has('success'))
        <x-flash-message type="success" :message="session('success')" />
    @endif

    @if (session()->has('error'))
        <x-flash-message type="error" :message="session('error')" />
    @endif

    @if (session()->has('info'))
        <x-flash-message type="info" :message="session('info')" />
    @endif
    @vite('resources/js/app.js')
    @livewireScripts
</body>
</html>
