<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title> <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <!-- Animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <!-- Vite --> @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-100 text-slate-800">
    <div class="min-h-screen flex flex-col"> <!-- Navigation -->
        <header class="bg-white border-b shadow-sm sticky top-0 z-40"> @include('layouts.navigation') </header>
        <!-- Page Heading --> @isset($header) <section class="bg-white border-b">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8"> {{ $header }} </div>
        </section> @endisset <!-- Main Content -->
        <main class="flex-1">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"> {{ $slot }} </div>
        </main> <!-- Footer -->
        <footer class="bg-white border-t text-center text-sm text-gray-500 py-4"> © {{ date('Y') }}
            {{ config('app.name') }}. All rights reserved. </footer>
    </div> <!-- Global Notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> @if(session('success'))
        <script> document.addEventListener("DOMContentLoaded", function () { const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true }); Toast.fire({ icon: 'success', title: @json(session('success')) }); }); </script>
    @endif @if(session()->pull('welcome'))
        <script> document.addEventListener("DOMContentLoaded", function () { Swal.fire({ title: "Welcome 👋", html: ` <div class="text-center"> <p class="text-lg font-semibold">${@json(auth()->user()->name)}</p> <p class="text-sm text-gray-500 mt-1">Glad to see you again</p> </div> `, icon: "success", showConfirmButton: false, timer: 1500, width: 420, padding: "2em", customClass: { popup: "rounded-2xl shadow-xl", title: "text-xl font-semibold text-slate-800" }, showClass: { popup: 'animate__animated animate__zoomIn' }, hideClass: { popup: 'animate__animated animate__fadeOut' } }); }); </script>
    @endif
</body>

</html>