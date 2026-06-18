@extends('layouts.app')

@section('title', 'Inventory')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">📦 Inventory Management</h2>
        <p class="text-sm text-gray-500">Real-time stock monitoring, valuation & supply insights</p>
    </div>

    <a href="/inventory/create"
       class="px-3 py-2 text-sm bg-green-600 text-white rounded-md hover:bg-green-700">
        + Add Item
    </a>

</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<!-- KPI CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">

    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Items</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ $inventories->total() }}
        </h2>
    </div>

    <div class="bg-red-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Low Stock</p>
        <h2 class="text-lg font-bold text-red-700">
            {{ $lowStock }}
        </h2>
    </div>

    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Stock Value</p>
        <h2 class="text-lg font-bold text-green-700">
            {{ number_format($totalValue ?? 0, 2) }}
        </h2>
    </div>

</div>

<!-- TABLE -->
<div class="bg-white shadow-lg rounded-lg overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-gray-100 text-xs text-gray-700 uppercase">
<tr>
    <th class="p-3 text-left">Name</th>
    <th class="p-3 text-left">Category</th>
    <th class="p-3 text-left">Qty</th>
    <th class="p-3 text-left">Price</th>
    <th class="p-3 text-left">Value</th>
    <th class="p-3 text-left">Status</th>
    <th class="p-3 text-center">Actions</th>
</tr>
</thead>

<tbody>

@forelse($inventories as $item)

@php
    $value = $item->quantity * $item->unit_price;
    $low = $item->quantity <= $item->minimum_stock;
@endphp

<tr class="border-t hover:bg-gray-50">

    <td class="p-3 font-semibold text-green-700">
        {{ $item->name }}
    </td>

    <td class="p-3">{{ $item->category }}</td>

    <td class="p-3">
        @if($low)
            <span class="text-red-600 font-bold">⚠ {{ $item->quantity }}</span>
        @else
            {{ $item->quantity }}
        @endif
    </td>

    <td class="p-3">{{ number_format($item->unit_price, 2) }}</td>

    <td class="p-3 font-semibold text-green-700">
        {{ number_format($value, 2) }}
    </td>

    <td class="p-3">
        @if($item->quantity == 0)
            <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs">Out</span>
        @elseif($low)
            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Low</span>
        @else
            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">OK</span>
        @endif
    </td>

    <td class="p-3 text-center space-x-2">

        <a href="/inventory/{{ $item->id }}"
           class="text-green-600 font-semibold">View</a>

        <a href="/inventory/{{ $item->id }}/edit"
           class="text-blue-600 font-semibold">Edit</a>

        <form action="/inventory/{{ $item->id }}" method="POST" class="inline">
            @csrf
            @method('DELETE')

            <button class="text-red-600 font-semibold"
                    onclick="return confirm('Delete item?')">
                Delete
            </button>
        </form>

    </td>

</tr>

@empty
<tr>
    <td colspan="7" class="p-6 text-center text-gray-500">
        No inventory found
    </td>
</tr>
@endforelse

</tbody>
</table>

</div>

<!-- PAGINATION FIXED -->
<div class="mt-4 flex justify-end">
    {{ $inventories->links() }}
</div>

@endsection