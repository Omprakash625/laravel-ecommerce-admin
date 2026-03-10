<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

@vite(['resources/css/app.css','resources/js/app.js'])

<title>Login</title>

</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 to-slate-100 px-4">

<div class="w-full max-w-md">

<!-- Logo / Brand -->
<div class="text-center mb-8">
<h1 class="text-3xl font-bold text-indigo-600">MyStore</h1>
<p class="text-gray-500 text-sm mt-1">Sign in to your account</p>
</div>

<!-- Card -->
<div class="bg-white shadow-xl rounded-2xl p-6 sm:p-8 border border-slate-100">

<x-auth-session-status class="mb-4" :status="session('status')" />

<form method="POST" action="{{ route('login') }}" class="space-y-5">
@csrf

<!-- Email -->
<div>
<x-input-label for="email" :value="__('Email')" class="text-sm font-medium text-gray-700"/>

<x-text-input
id="email"
class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
type="email"
name="email"
:value="old('email')"
required autofocus
autocomplete="username"
/>

<x-input-error :messages="$errors->get('email')" class="mt-2"/>
</div>

<!-- Password -->
<div>
<x-input-label for="password" :value="__('Password')" class="text-sm font-medium text-gray-700"/>

<x-text-input
id="password"
class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
type="password"
name="password"
required
autocomplete="current-password"
/>

<x-input-error :messages="$errors->get('password')" class="mt-2"/>
</div>

<!-- Remember + Forgot -->
<div class="flex items-center justify-between text-sm">

<label class="flex items-center text-gray-600">
<input type="checkbox"
name="remember"
class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
<span class="ml-2">Remember me</span>
</label>

@if (Route::has('password.request'))
<a href="{{ route('password.request') }}"
class="text-indigo-600 hover:text-indigo-800 font-medium">
Forgot password?
</a>
@endif

</div>

<!-- Login Button -->
<button
type="submit"
class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg transition">
Log in
</button>

<!-- Divider -->
<div class="flex items-center my-5">
<div class="flex-grow border-t"></div>
<span class="mx-3 text-xs text-gray-400">OR</span>
<div class="flex-grow border-t"></div>
</div>

<!-- Register -->
@if (Route::has('register'))
<a href="{{ route('register') }}"
class="block text-center w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-lg transition">
Create new account
</a>
@endif

</form>

</div>

<!-- Footer -->
<p class="text-center text-xs text-gray-400 mt-6">
© {{ date('Y') }} MyStore. All rights reserved.
</p>

</div>

</body>
</html>