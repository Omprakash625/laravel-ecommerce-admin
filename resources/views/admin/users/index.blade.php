@extends('admin.layout')

@section('content')

<div class="flex items-center justify-between mb-8">

<h1 class="text-3xl font-bold text-gray-800">
Users Management
</h1>

<span class="text-sm text-gray-500">
Total Users: {{ $users->total() }}
</span>

</div>


<div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">

<div class="overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-gray-50 border-b text-gray-600 uppercase text-xs tracking-wider">

<tr>
<th class="px-6 py-4 text-left">User</th>
<th class="px-6 py-4 text-left">Email</th>
<th class="px-6 py-4 text-left">Joined</th>
<th class="px-6 py-4 text-left">Status</th>
<th class="px-6 py-4 text-right">Actions</th>
</tr>

</thead>

<tbody class="divide-y">

@foreach($users as $user)

<tr class="hover:bg-gray-50 transition">

<!-- USER -->
<td class="px-6 py-4">

<div class="flex items-center gap-3">

<div class="h-10 w-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-semibold">
{{ strtoupper(substr($user->name,0,1)) }}
</div>

<div>

<p class="font-semibold text-gray-800">
{{ $user->name }}
</p>

<p class="text-xs text-gray-500">
ID: {{ $user->id }}
</p>

</div>

</div>

</td>


<!-- EMAIL -->
<td class="px-6 py-4 text-gray-600">
{{ $user->email }}
</td>


<!-- JOINED -->
<td class="px-6 py-4 text-gray-500">
{{ $user->created_at->format('d M Y') }}
</td>


<!-- STATUS -->
<td class="px-6 py-4">

<span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
Active
</span>

</td>


<!-- ACTIONS -->
<td class="px-6 py-4 text-right">

<div class="flex justify-end gap-2">

<a href="{{ route('admin.users.show',$user->id) }}"
class="px-3 py-1 text-xs bg-indigo-100 text-indigo-700 rounded-md hover:bg-indigo-200 transition">
View
</a>

<form method="POST"
action="{{ route('admin.users.destroy',$user->id) }}"
onsubmit="return confirm('Delete this user?')">

@csrf
@method('DELETE')

<button
class="px-3 py-1 text-xs bg-red-100 text-red-600 rounded-md hover:bg-red-200 transition">

Delete

</button>

</form>

</div>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>


<!-- PAGINATION -->
<div class="px-6 py-4 border-t bg-gray-50">
{{ $users->links() }}
</div>

</div>

@endsection