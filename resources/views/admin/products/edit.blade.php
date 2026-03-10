@extends('admin.layout')

@section('content')

<h1 class="text-2xl font-bold text-gray-800 mb-4">Edit Product</h1>

<form action="{{ route('admin.products.update',$product->id) }}" method="POST" class="space-y-4">

@csrf
@method('PUT')

<input type="text" name="name" value="{{ $product->name }}" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">

<input type="number" name="price" value="{{ $product->price }}" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">

<input type="number" name="stock" value="{{ $product->stock }}" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">

<textarea name="description" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">{{ $product->description }}</textarea>

<button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>

</form>

@endsection