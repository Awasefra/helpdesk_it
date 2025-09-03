<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpg" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('meta-link')
</head>

<body class="bg-gray-50 dark:bg-neutral-900">
    @include('layouts.navbar')
    @include('layouts.sidebar')
    <x-alert />
    <div class="w-full lg:ps-64">
        <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">
            <x-breadcrumb />
            @yield('content')
        </div>
    </div>
    @stack('script')
</body>
<script src="https://unpkg.com/preline@latest/dist/preline.js"></script>
<script src="/plugin/sweetalert2@11.js"></script>

</html>