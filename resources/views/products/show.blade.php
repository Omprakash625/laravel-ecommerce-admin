<x-app-layout>


<div class="max-w-5xl mx-auto py-12 px-6">

<div class="flex items-center text-sm text-slate-500 mb-6">

<a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Products</a>

<span class="mx-2">/</span>

<span class="text-slate-700">{{ $product->name }}</span>

</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

<!-- Product Image -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">

<img 
src="{{ asset('storage/'.$product->image) }}"
class="w-full h-80 md:h-105 object-cover rounded-lg"
/>

</div>

<!-- Product Info -->
<div class="flex flex-col">

<h1 class="text-2xl md:text-3xl font-semibold text-slate-800 leading-tight">
{{ $product->name }}
</h1>

<p class="text-slate-600 mt-4 leading-relaxed">
{{ $product->description }}
</p>

<p class="text-3xl font-bold text-indigo-600 mt-6">
${{ number_format($product->price, 2) }}
</p>

<div class="flex flex-col sm:flex-row gap-4 mt-6">

<form action="{{ route('cart.add',$product->id) }}" method="POST">

@csrf

<button
class="w-full sm:w-auto px-6 py-3 bg-indigo-600 text-white
font-medium rounded-lg shadow-sm
hover:bg-indigo-700 transition">
Add to Cart
</button>

</form>

<button
class="w-full sm:w-auto px-6 py-3 bg-emerald-600 text-white
font-medium rounded-lg shadow-sm
hover:bg-emerald-700 transition">
Buy Now
</button>

</div>

</div>

</div>

</div>

</x-app-layout>