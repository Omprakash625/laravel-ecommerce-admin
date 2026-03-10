@extends('admin.layout')

@section('content')

<!-- PAGE HEADER -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">
        Orders Management
    </h1>
</div>


<!-- ORDER STATISTICS -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-6 mb-8">

    <!-- TOTAL ORDERS -->
    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-indigo-500">
        <p class="text-sm text-gray-500">Total Orders</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">
            {{ $totalOrders }}
        </p>
    </div>

    <!-- DELIVERED -->
    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-green-500">
        <p class="text-sm text-green-600">Delivered</p>
        <p class="text-2xl font-bold text-green-700 mt-1">
            {{ $deliveredOrders }}
        </p>
    </div>

    <!-- PENDING -->
    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-yellow-500">
        <p class="text-sm text-yellow-600">Pending</p>
        <p class="text-2xl font-bold text-yellow-700 mt-1">
            {{ $pendingOrders }}
        </p>
    </div>

    <!-- PROCESSING -->
    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-blue-500">
        <p class="text-sm text-blue-600">Processing</p>
        <p class="text-2xl font-bold text-blue-700 mt-1">
            {{ $processingOrders }}
        </p>
    </div>

    <!-- REVENUE -->
    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-purple-500">
        <p class="text-sm text-purple-600">Revenue</p>
        <p class="text-2xl font-bold text-purple-700 mt-1">
            ₹{{ number_format($totalRevenue) }}
        </p>
    </div>
</div>

<!-- ORDERS TABLE -->
<div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">

<div class="overflow-x-auto">
<div class="bg-white shadow rounded-xl border border-gray-100 p-4 mb-6">

<div class="bg-gray-50 border-b p-6">

<form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">

<input
type="text"
name="user"
value="{{ request('user') }}"
placeholder="Search user..."
class="border rounded-lg px-3 py-2 text-sm w-full">

<input
type="text"
name="product"
value="{{ request('product') }}"
placeholder="Product name..."
class="border rounded-lg px-3 py-2 text-sm w-full">

<select name="status" class="border rounded-lg px-3 py-2 text-sm">
<option value="">All Status</option>

<option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
<option value="processing" {{ request('status')=='processing'?'selected':'' }}>Processing</option>
<option value="shipped" {{ request('status')=='shipped'?'selected':'' }}>Shipped</option>
<option value="delivered" {{ request('status')=='delivered'?'selected':'' }}>Delivered</option>
<option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>Cancelled</option>

</select>

<select name="sort" class="border rounded-lg px-3 py-2 text-sm">

<option value="">Sort</option>
<option value="latest" {{ request('sort')=='latest'?'selected':'' }}>Newest</option>
<option value="oldest" {{ request('sort')=='oldest'?'selected':'' }}>Oldest</option>
<option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>Price Low → High</option>
<option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Price High → Low</option>

</select>

<button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm">
Filter
</button>

</form>

</div>

</div>
<table class="w-full text-sm">

<thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">

<tr>
<th class="px-6 py-4 text-left">Order</th>
<th class="px-6 py-4 text-left">Customer</th>
<th class="px-6 py-4 text-left">Items</th>
<th class="px-6 py-4 text-left">Total</th>
<th class="px-6 py-4 text-left">Status</th>
<th class="px-6 py-4 text-left">Date</th>
</tr>

</thead>

<tbody class="divide-y">

@foreach($orders as $order)

<tr class="hover:bg-gray-50 transition">

<!-- ORDER ID -->
<td class="px-6 py-5">

<span class="font-semibold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-lg text-xs">
#{{ $order->id }}
</span>

</td>


<!-- CUSTOMER -->
<td class="px-6 py-5">

<div class="font-semibold text-gray-800">
{{ $order->user->name }}
</div>

<div class="text-xs text-gray-400">
{{ $order->user->email }}
</div>

</td>


<!-- ITEMS -->
<td class="px-6 py-5">

<div class="space-y-1">

@foreach($order->items as $item)

<div class="flex justify-between text-xs text-gray-600">

<span>
{{ $item->product->name }} × {{ $item->quantity }}
</span>

<span class="font-medium">
₹{{ number_format($item->price * $item->quantity) }}
</span>

</div>

@endforeach

</div>

</td>


<!-- TOTAL -->
<td class="px-6 py-5 font-semibold text-green-600">
₹{{ number_format($order->total_price) }}
</td>


<!-- STATUS -->
<td class="px-6 py-5">

<div class="flex items-center gap-3">

@if($order->status == 'pending')
<span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
Pending
</span>

@elseif($order->status == 'processing')
<span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
Processing
</span>

@elseif($order->status == 'shipped')
<span class="px-3 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-700">
Shipped
</span>

@elseif($order->status == 'delivered')
<span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
Delivered
</span>

@elseif($order->status == 'cancelled')
<span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
Cancelled
</span>
@endif


<form action="{{ route('admin.orders.updateStatus',$order->id) }}" method="POST">
@csrf
@method('PATCH')

<select name="status"
onchange="this.form.submit()"
class="text-xs border-gray-300 rounded-lg px-2 py-1 focus:ring-indigo-500 focus:border-indigo-500">

<option value="pending" {{ $order->status=='pending' ? 'selected' : '' }}>Pending</option>
<option value="processing" {{ $order->status=='processing' ? 'selected' : '' }}>Processing</option>
<option value="shipped" {{ $order->status=='shipped' ? 'selected' : '' }}>Shipped</option>
<option value="delivered" {{ $order->status=='delivered' ? 'selected' : '' }}>Delivered</option>
<option value="cancelled" {{ $order->status=='cancelled' ? 'selected' : '' }}>Cancelled</option>

</select>

</form>

</div>

</td>


<!-- DATE -->
<td class="px-6 py-5 text-xs text-gray-500">
{{ $order->created_at->format('d M Y') }}
</td>

</tr>

@endforeach

</tbody>

</table>

</div>


<!-- PAGINATION -->
<div class="px-6 py-4 border-t bg-gray-50 flex items-center justify-between">

<p class="text-sm text-gray-500">
Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }}
of {{ $orders->total() }} orders
</p>

{{ $orders->links() }}

</div>

</div>


@endsection