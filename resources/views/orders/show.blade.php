<x-app-layout>

<div class="max-w-4xl mx-auto py-10 px-6">

<h1 class="text-2xl font-semibold text-green-600 mb-4">
Order placed successfully 🎉
</h1>

<p class="text-slate-600 mb-6">
Your order #{{ $order->id }} has been created.
</p>

<div class="bg-white border border-slate-200 rounded-lg p-6">

@foreach($order->items as $item)

<div class="flex justify-between py-2 border-b">

<span>{{ $item->product->name }} (x{{ $item->quantity }})</span>

<span>${{ number_format($item->price * $item->quantity,2) }}</span>

</div>

@endforeach

<div class="flex justify-between mt-4 font-semibold text-lg">
<span>Total</span>
<span>${{ number_format($order->total_price,2) }}</span>
</div>

</div>

<a href="{{ route('dashboard') }}"
class="inline-block mt-6 px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
Continue Shopping
</a>

</div>

</x-app-layout>