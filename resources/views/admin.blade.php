@extends('admin.layout')

@section('title','Dashboard')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-8">
Admin Dashboard
</h1>


<!-- STATS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

<div class="bg-white shadow rounded-xl p-6 border-l-4 border-indigo-500">
<p class="text-sm text-gray-500">Total Users</p>
<p class="text-3xl font-bold text-indigo-600 mt-2">
{{ $totalUsers }}
</p>
</div>

<div class="bg-white shadow rounded-xl p-6 border-l-4 border-blue-500">
<p class="text-sm text-gray-500">Total Orders</p>
<p class="text-3xl font-bold text-blue-600 mt-2">
{{ $totalOrders }}
</p>
</div>

<div class="bg-white shadow rounded-xl p-6 border-l-4 border-purple-500">
<p class="text-sm text-gray-500">Total Products</p>
<p class="text-3xl font-bold text-purple-600 mt-2">
{{ $totalProducts }}
</p>
</div>

<div class="bg-white shadow rounded-xl p-6 border-l-4 border-green-500">
<p class="text-sm text-gray-500">Revenue</p>
<p class="text-3xl font-bold text-green-600 mt-2">
₹{{ number_format($totalRevenue) }}
</p>
</div>

</div>


<!-- CHART -->
<div class="bg-white shadow rounded-xl p-6 mb-10">

<div class="flex justify-between items-center mb-6">

<h2 class="text-lg font-semibold text-gray-700">
Revenue Analytics
</h2>

<div class="flex gap-2">

<button onclick="changeChart('daily',this)"
class="chart-btn bg-indigo-600 text-white px-3 py-1 rounded cursor-pointer">
Daily
</button>

<button onclick="changeChart('monthly',this)"
class="chart-btn bg-gray-200 px-3 py-1 rounded cursor-pointer">
Monthly
</button>

<button onclick="changeChart('yearly',this)"
class="chart-btn bg-gray-200 px-3 py-1 rounded cursor-pointer">
Yearly
</button>

</div>

</div>

<div class="h-80">
<canvas id="revenueChart"></canvas>
</div>

</div>



<!-- ORDERS + LOW STOCK -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">


<!-- RECENT ORDERS -->
<div class="bg-white shadow rounded-xl p-6">

<h2 class="text-xl font-semibold mb-4 text-gray-700">
Recent Orders
</h2>

<table class="w-full text-sm">

<thead class="border-b text-gray-500">
<tr>
<th class="text-left py-2">Order</th>
<th class="text-left py-2">Customer</th>
<th class="text-left py-2">Total</th>
<th class="text-left py-2">Status</th>
</tr>
</thead>

<tbody>

@foreach($recentOrders as $order)

<tr class="border-b hover:bg-gray-50">

<td class="py-2 font-medium">
#{{ $order->id }}
</td>

<td class="py-2">
{{ $order->user->name }}
</td>

<td class="py-2 font-semibold text-green-600">
₹{{ number_format($order->total_price) }}
</td>

<td class="py-2">

<span class="px-2 py-1 text-xs rounded-full
@if($order->status=='pending')
bg-yellow-100 text-yellow-700
@elseif($order->status=='processing')
bg-blue-100 text-blue-700
@elseif($order->status=='delivered')
bg-green-100 text-green-700
@else
bg-gray-100 text-gray-600
@endif
">

{{ ucfirst($order->status) }}

</span>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>



<!-- LOW STOCK -->
<div class="bg-white shadow rounded-xl p-6">

<h2 class="text-xl font-semibold mb-4 text-gray-700">
Low Stock Products
</h2>

<ul class="space-y-3">

@foreach($lowStockProducts as $product)

<li class="flex justify-between items-center border-b pb-2">

<span class="text-gray-700">
{{ $product->name }}
</span>

<span class="text-red-600 font-semibold">
Stock: {{ $product->stock }}
</span>

</li>

@endforeach

</ul>

</div>

</div>


@endsection



@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const dailyData = @json($dailyRevenue);
const monthlyData = @json($monthlyRevenue);
const yearlyData = @json($yearlyRevenue);

let currentData = monthlyData;

const ctx = document.getElementById('revenueChart');

let revenueChart = new Chart(ctx,{
type:'line',
data:{
labels:Object.keys(currentData),
datasets:[{
label:'Revenue',
data:Object.values(currentData),
borderWidth:3,
tension:0.4,
fill:true
}]
},
options:{
responsive:true,
maintainAspectRatio:false
}
});

function changeChart(type,btn){

if(type==='daily'){ currentData = dailyData; }
if(type==='monthly'){ currentData = monthlyData; }
if(type==='yearly'){ currentData = yearlyData; }

revenueChart.data.labels = Object.keys(currentData);
revenueChart.data.datasets[0].data = Object.values(currentData);

revenueChart.update();

document.querySelectorAll('.chart-btn').forEach(b=>{
b.classList.remove('bg-indigo-600','text-white');
b.classList.add('bg-gray-200');
});

btn.classList.remove('bg-gray-200');
btn.classList.add('bg-indigo-600','text-white');

}

</script>

@endpush