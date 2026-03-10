<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Panel</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-slate-100 min-h-screen flex">

<!-- SIDEBAR -->
<aside class="w-48 bg-white border-r border-slate-200 hidden md:flex flex-col">

<div class="h-16 flex items-center px-6 border-b font-semibold text-lg text-slate-800">
Admin Panel
</div>

<nav class="flex-1 px-4 py-6 space-y-2 text-sm font-medium">

<a href="{{ route('admin.dashboard') }}"
class="flex items-center px-3 py-2 rounded-lg transition
{{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-indigo-600' }}">
Dashboard
</a>

<a href="{{ route('admin.users') }}"
class="flex items-center px-3 py-2 rounded-lg transition
{{ request()->is('admin/users*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-indigo-600' }}">
Users
</a>

<a href="{{ route('admin.products.index') }}"
class="flex items-center px-3 py-2 rounded-lg transition
{{ request()->is('admin/products*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-indigo-600' }}">
Products
</a>

<a href="{{ route('admin.orders') }}"
class="flex items-center px-3 py-2 rounded-lg transition
{{ request()->is('admin/orders*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-indigo-600' }}">
Orders
</a>

</nav>
</aside>


<!-- MAIN AREA -->
<div class="flex-1 flex flex-col">

<!-- TOPBAR -->
<header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-6">

<h2 class="font-semibold text-slate-800">
@yield('title', 'Dashboard')
</h2>

<div class="flex items-center gap-4">

<x-dropdown align="right" width="48">

<x-slot name="trigger">
<button class="flex items-center gap-2 text-sm font-medium text-gray-700">

<div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-semibold text-sm">
{{ strtoupper(substr(Auth::user()->name,0,1)) }}
</div>

<span class="hidden sm:block">
{{ Auth::user()->name }}
</span>

</button>
</x-slot>

<x-slot name="content">

<x-dropdown-link :href="route('profile.edit')">
Profile
</x-dropdown-link>

<form method="POST" action="{{ route('logout') }}">
@csrf

<x-dropdown-link :href="route('logout')"
onclick="event.preventDefault(); this.closest('form').submit();">
Log Out
</x-dropdown-link>

</form>

</x-slot>

</x-dropdown>

</div>

</header>


<!-- PAGE CONTENT -->
<main class="p-6">

<div class="max-w-7xl mx-auto">

@yield('content')

</div>

</main>

</div>


<!-- GLOBAL SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
document.addEventListener("DOMContentLoaded", function () {

const Toast = Swal.mixin({
toast: true,
position: 'top-end',
showConfirmButton: false,
timer: 1500
});

Toast.fire({
icon: 'success',
title: "{{ session('success') }}"
});

});
</script>
@endif
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- PAGE SCRIPTS -->
@stack('scripts')

</body>
</html>