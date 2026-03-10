<x-app-layout>

<div class="max-w-5xl mx-auto py-10 px-6">

<h1 class="text-2xl font-semibold text-slate-800 mb-6">
Your Cart
</h1>

@if(session('cart'))

@php
$total = 0;
$stockAvailable = true;
@endphp

<div class="overflow-x-auto">

<table class="w-full border border-slate-200 rounded-lg overflow-hidden">

<thead>
<tr class="bg-slate-100 text-left text-sm font-semibold text-slate-700">
<th class="p-4">Product</th>
<th class="p-4">Price</th>
<th class="p-4">Qty</th>
<th class="p-4">Total</th>
<th class="p-4 text-center">Action</th>
</tr>
</thead>

<tbody class="divide-y divide-slate-200">

@foreach(session('cart') as $id => $item)

@php
$product = \App\Models\Product::find($id);
$itemTotal = $item['price'] * $item['quantity'];
$total += $itemTotal;

if(!$product || $product->stock < $item['quantity']){
$stockAvailable = false;
}
@endphp

<tr class="hover:bg-slate-50 transition">

<td class="p-4">

<div class="flex items-center gap-4">

<img
src="{{ asset('storage/'.$item['image']) }}"
class="w-14 h-14 rounded-lg object-cover border border-slate-200"
>

<div>

<span class="font-medium text-slate-800">
{{ $item['name'] }}
</span>

@if($product && $product->stock < $item['quantity'])
<p class="text-red-500 text-xs">
Only {{ $product->stock }} left in stock
</p>
@endif

</div>

</div>

</td>

<td class="p-4 text-slate-700 font-medium">
${{ number_format($item['price'],2) }}
</td>

<td class="p-4">

<div class="flex items-center gap-2">

<form action="{{ route('cart.update',$id) }}" method="POST">
@csrf
<input type="hidden" name="quantity" value="{{ $item['quantity'] - 1 }}">
<button class="w-7 h-7 flex items-center justify-center bg-slate-200 rounded hover:bg-slate-300">-</button>
</form>

<span class="px-3 font-medium">
{{ $item['quantity'] }}
</span>

<form action="{{ route('cart.update',$id) }}" method="POST">
@csrf
<input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
<button class="w-7 h-7 flex items-center justify-center bg-slate-200 rounded hover:bg-slate-300">+</button>
</form>

</div>

</td>

<td class="p-4 text-indigo-600 font-semibold">
${{ number_format($itemTotal,2) }}
</td>

<td class="p-4 text-center">

<form action="{{ route('cart.remove',$id) }}" method="POST">
@csrf
@method('DELETE')

<button
class="text-red-600 font-medium hover:text-red-700 hover:underline">
Remove
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>


<!-- CART TOTAL -->
<div class="flex justify-between items-center mt-6 border-t pt-4 text-lg font-semibold">

<span class="text-slate-700">
Cart Total
</span>

<span class="text-indigo-600">
${{ number_format($total,2) }}
</span>

</div>


<!-- CHECKOUT -->
<div class="flex justify-between mt-6">

<form action="{{ route('cart.clear') }}" method="POST">
@csrf
@method('DELETE')

<button onclick="return confirm('Are you sure you want to clear the cart?')"
class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
Empty Cart
</button>

</form>

@if($stockAvailable)

<form action="{{ route('cart.checkout') }}" method="POST">
@csrf

<button
class="px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition font-medium">
Checkout
</button>

</form>

@else

<button
class="px-6 py-3 bg-gray-400 text-white rounded-lg cursor-not-allowed">
Some items are out of stock
</button>

@endif

</div>


@else

<div class="bg-slate-100 border border-slate-200 rounded-lg p-6 text-center text-slate-600">
Your cart is empty.
</div>

@endif

</div>

</x-app-layout>