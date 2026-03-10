@extends('admin.layout') @section('title', 'User Details') @section('content') <div class="max-w-3xl mx-auto">
    <div class="bg-white shadow-xl rounded-2xl border border-slate-100 overflow-hidden"> <!-- Header -->
        <div class="px-8 py-6 border-b bg-gradient-to-r from-indigo-50 to-slate-50">
            <div class="flex items-center gap-4">
                <div
                    class="h-14 w-14 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-lg font-semibold">
                    {{ strtoupper(substr($user->name, 0, 1)) }} </div>
                <div>
                    <h2 class="text-xl font-semibold text-slate-800"> {{ $user->name }} </h2>
                    <p class="text-sm text-gray-500"> User Profile </p>
                </div>
            </div>
        </div> <!-- Body -->
        <div class="px-8 py-6 space-y-4 text-sm">
            <div class="flex justify-between border-b pb-3"> <span class="text-gray-500">User ID</span> <span
                    class="font-medium text-slate-800">{{ $user->id }}</span> </div>
            <div class="flex justify-between border-b pb-3"> <span class="text-gray-500">Full Name</span> <span
                    class="font-medium text-slate-800">{{ $user->name }}</span> </div>
            <div class="flex justify-between border-b pb-3"> <span class="text-gray-500">Email Address</span> <span
                    class="font-medium text-slate-800">{{ $user->email }}</span> </div>
            <div class="flex justify-between"> <span class="text-gray-500">Joined</span> <span
                    class="font-medium text-slate-800"> {{ $user->created_at->format('d M Y') }} </span> </div>
        </div> <!-- Footer -->
        <div class="px-8 py-5 bg-gray-50 flex justify-between items-center"> <a href="{{ route('admin.users') }}"
                class="px-4 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                ← Back to Users </a> </div>
    </div>
</div> @endsection