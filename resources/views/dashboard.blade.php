<x-app-layout>

<div class="py-10">
<div class="max-w-7xl mx-auto px-6">

<!-- Top Bar -->
<div class="flex justify-between items-center mb-8">

<h1 class="text-2xl font-semibold text-slate-800">
Welcome {{ auth()->user()->name }}
</h1>

<div class="flex gap-3">

@if(auth()->user()->role === 'admin')
<a href="{{ url('/admin/dashboard') }}"
class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
Admin Panel
</a>
@endif

</div>
</div>


<!-- Products Section -->
<h2 class="text-xl font-semibold text-slate-800 mb-6">
Products
</h2>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

@foreach($products as $product)

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition duration-300">

<a href="{{ route('product.show', $product->id) }}">
<img
src="{{ asset('storage/'.$product->image) }}"
class="w-full h-48 object-cover hover:opacity-90 transition"
/>
</a>

<div class="p-4">

<div class="flex items-center w-full">

<a href="{{ route('product.show', $product->id) }}"
class="font-semibold text-slate-800 hover:text-indigo-600 transition flex-1">
{{ $product->name }}
</a>

<span class="text-lg font-bold text-indigo-600 ml-2">
${{ $product->price }}
</span>

</div>

<div class="flex flex-col gap-3 mt-4">

@php
$cart = session('cart', []);
@endphp


@if($product->stock > 0)

    {{-- ADD TO CART OR QUANTITY CONTROLS --}}
    @if(!isset($cart[$product->id]))

    <form action="{{ route('cart.add',$product->id) }}" method="POST" class="w-full">
    @csrf

    <button
    class="w-full px-3 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 transition">
    Add to Cart
    </button>

    </form>

    @else

    <div class="flex items-center justify-between border border-slate-200 rounded-lg overflow-hidden">

    <form action="{{ route('cart.update',$product->id) }}" method="POST" class="w-1/3">
    @csrf
    <input type="hidden" name="quantity" value="{{ $cart[$product->id]['quantity'] - 1 }}">

    <button
    class="w-full h-9 flex items-center justify-center text-lg font-bold text-slate-600 hover:bg-slate-100 transition">
    -
    </button>
    </form>

    <div class="w-1/3 h-9 flex items-center justify-center font-semibold text-slate-800 bg-slate-50">
    {{ $cart[$product->id]['quantity'] }}
    </div>

    <form action="{{ route('cart.update',$product->id) }}" method="POST" class="w-1/3">
    @csrf
    <input type="hidden" name="quantity" value="{{ $cart[$product->id]['quantity'] + 1 }}">

    <button
    class="w-full h-9 flex items-center justify-center text-lg font-bold text-slate-600 hover:bg-slate-100 transition">
    +
    </button>
    </form>

    </div>

    @endif


    {{-- BUY NOW BUTTON --}}
    <form action="{{ route('buy.now',$product->id) }}" method="POST" class="w-full">
    @csrf

    <button
    class="w-full px-3 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700 transition">
    Buy Now
    </button>

    </form>

@else

    {{-- OUT OF STOCK --}}
    <button
    class="w-full px-3 py-2 bg-gray-400 text-white text-sm rounded-lg cursor-not-allowed">
    Out of Stock
    </button>

@endif

</div>
</div>
</div>

@endforeach

</div>

</div>
</div>

</x-app-layout>