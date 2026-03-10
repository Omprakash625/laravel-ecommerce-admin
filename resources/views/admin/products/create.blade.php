@extends('admin.layout')

@section('content')

@if ($errors->any())
<div class="bg-red-100 text-red-700 p-3 rounded mb-4">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<h1 class="text-2xl font-bold text-gray-800 mb-4">Add Product</h1>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">

@csrf

<input type="text" name="name" placeholder="Product name" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">

<input type="number" name="price" placeholder="Price" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">

<input type="number" name="stock" placeholder="Stock" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">

<textarea name="description" placeholder="Description" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>

<!-- Product Image Upload -->
<div>
<label class="block text-sm font-medium text-slate-700 mb-2">
Product Image
</label>

<div class="flex items-center gap-4">

<img id="preview"
class="hidden w-16 h-16 rounded-lg object-cover border border-slate-200 shadow-sm"/>

<label class="cursor-pointer inline-flex items-center px-4 py-2.5
bg-slate-100 text-slate-700 text-sm font-medium
border border-slate-300 rounded-lg
hover:bg-slate-200 transition">

Choose Image

<input 
type="file"
name="image"
class="hidden"
accept="image/*"
onchange="previewImage(event)">

</label>

</div>

<p class="text-xs text-slate-500 mt-2">
PNG, JPG up to 2MB
</p>

</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const file = event.target.files[0];

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
}
</script>

<button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>

</form>

@endsection