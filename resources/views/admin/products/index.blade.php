@extends('admin.layout')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

<!-- Page Header -->
<div class="flex items-center justify-between mb-8">

<h1 class="text-3xl font-semibold text-slate-800 tracking-tight">
Products
</h1>

<a href="{{ route('admin.products.create') }}"
class="inline-flex items-center gap-2 px-5 py-2.5
bg-indigo-600 text-white text-sm font-medium
rounded-lg shadow-sm
hover:bg-indigo-700 focus:outline-none
focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
transition">

Add Product

</a>

</div>


<!-- Table Card -->
<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

<div class="overflow-x-auto">

<table class="min-w-full text-sm text-left">

<!-- Table Header -->
<thead class="bg-slate-50 border-b border-slate-200">

<tr class="text-xs font-semibold text-slate-600 uppercase tracking-wider">

<th class="px-6 py-3">ID</th>
<th class="px-6 py-3">Product</th>
<th class="px-6 py-3">Price</th>
<th class="px-6 py-3">Stock</th>
<th class="px-6 py-3">Image</th>
<th class="px-6 py-3 text-right">Actions</th>

</tr>

</thead>


<!-- Table Body -->
<tbody class="divide-y divide-slate-200 bg-white">

@foreach($products as $product)

<tr class="hover:bg-slate-50 transition-colors duration-150">

<td class="px-6 py-4 text-slate-500">
{{ $product->id }}
</td>

<td class="px-6 py-4 font-medium text-slate-800">
{{ $product->name }}
</td>

<td class="px-6 py-4 text-slate-600">
${{ number_format($product->price, 2) }}
</td>

<td class="px-6 py-4">

<span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-md
{{ $product->stock > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
{{ $product->stock }}
</span>

</td>

<td class="px-6 py-4">

@if($product->image)
<img 
src="{{ asset('storage/'.$product->image) }}" 
class="w-16 h-16 object-cover rounded-lg border border-slate-200 shadow-sm"
/>
@else
<span class="text-slate-400 text-xs">No Image</span>
@endif

</td>

<td class="px-6 py-4 text-right">

<div class="flex justify-end items-center gap-4">

<a href="{{ route('admin.products.edit',$product->id) }}"
class="text-indigo-600 hover:text-indigo-800 text-sm font-medium transition">
Edit
</a>

<form action="{{ route('admin.products.destroy',$product->id) }}"
method="POST"
onsubmit="return confirm('Delete this product?')">

@csrf
@method('DELETE')

<button
class="text-red-600 hover:text-red-800 text-sm font-medium transition cursor-pointer">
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

</div>

</div>

@endsection