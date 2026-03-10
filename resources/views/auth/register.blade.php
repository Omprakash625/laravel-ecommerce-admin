<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Register</title>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 to-slate-100 px-4">
    <div class="w-full max-w-md"> <!-- Logo / Brand -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-indigo-600">MyStore</h1>
            <p class="text-gray-500 text-sm mt-1">Create your account</p>
        </div> <!-- Card -->
        <div class="bg-white shadow-xl rounded-2xl p-6 sm:p-8 border border-slate-100">
            <form method="POST" action="{{ route('register') }}" class="space-y-5"> @csrf <!-- Name -->
                <div> <x-input-label for="name" :value="__('Name')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="name"
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" /> </div> <!-- Email -->
                <div> <x-input-label for="email" :value="__('Email')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="email"
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" /> </div> <!-- Password -->
                <div> <x-input-label for="password" :value="__('Password')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="password"
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        type="password" name="password" required autocomplete="new-password" /> <x-input-error
                        :messages="$errors->get('password')" class="mt-2" /> </div> <!-- Confirm Password -->
                <div> <x-input-label for="password_confirmation" :value="__('Confirm Password')"
                        class="text-sm font-medium text-gray-700" /> <x-text-input id="password_confirmation"
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" /> </div>
                <!-- Register Button --> <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg transition">
                    Register </button> <!-- Divider -->
                <div class="flex items-center my-5">
                    <div class="flex-grow border-t"></div> <span class="mx-3 text-xs text-gray-400">OR</span>
                    <div class="flex-grow border-t"></div>
                </div> <!-- Login Link --> <a href="{{ route('login') }}"
                    class="block text-center w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-lg transition">
                    Already have an account? Log in </a>
            </form>
        </div> <!-- Footer -->
        <p class="text-center text-xs text-gray-400 mt-6"> © {{ date('Y') }} MyStore. All rights reserved. </p>
    </div>
</body>

</html>