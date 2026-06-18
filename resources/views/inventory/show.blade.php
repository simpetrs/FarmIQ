@extends('layouts.app')

@section('title', 'Inventory Details')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">📦 Inventory Item</h2>
        <p class="text-sm text-gray-500">
            {{ $inventory->name ?? 'Unnamed Item' }}
        </p>
    </div>

    <div class="flex gap-2">

        <a href="/inventory/{{ $inventory->id }}/edit"
           class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
            ✏️ Edit
        </a>

        <a href="/inventory"
           class="px-3 py-2 text-sm border rounded-md">
            ⬅ Back
        </a>

    </div>

</div>

<!-- SUMMARY CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">

    <!-- CATEGORY -->
    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Category</p>
        <h2 class="text-lg font-bold text-green-700">
            {{ $inventory->category ?? '-' }}
        </h2>
    </div>

    <!-- STOCK VALUE -->
    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Stock Value</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ number_format(($inventory->quantity ?? 0) * ($inventory->unit_price ?? 0), 2) }}
        </h2>
    </div>

    <!-- SUPPLIER -->
    <!-- <div class="bg-gray-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Supplier</p>

        <h2 class="text-lg font-bold text-gray-700">
            {{ $inventory->supplier?->name ?? 'No Supplier Assigned' }}
        </h2>

        @if($inventory->supplier)
            <p class="text-xs text-gray-500">
                {{ $inventory->supplier->contact ?? '' }}
            </p>
        @endif
    </div> -->

</div>

<!-- DETAILS -->
<div class="bg-white shadow rounded-lg p-5">

    <h3 class="font-bold mb-3">📋 Inventory Details</h3>

    <div class="space-y-3 text-sm">

        <!-- NAME -->
        <div>
            <p class="text-gray-500">Item Name</p>
            <p class="font-semibold">
                {{ $inventory->name ?? '-' }}
            </p>
        </div>

        <!-- CATEGORY -->
        <div>
            <p class="text-gray-500">Category</p>
            <p class="font-semibold">
                {{ $inventory->category ?? '-' }}
            </p>
        </div>

        <!-- QUANTITY -->
        <div>
            <p class="text-gray-500">Quantity</p>

            <p class="font-semibold">
                @if(($inventory->quantity ?? 0) <= 0)
                    <span class="text-red-600">Out of Stock (0)</span>

                @elseif(($inventory->quantity ?? 0) <= ($inventory->minimum_stock ?? 0))
                    <span class="text-yellow-600">
                        ⚠ Low Stock ({{ $inventory->quantity }})
                    </span>

                @else
                    <span class="text-green-600">
                        {{ $inventory->quantity }}
                    </span>
                @endif
            </p>
        </div>

        <!-- UNIT PRICE -->
        <div>
            <p class="text-gray-500">Unit Price</p>
            <p class="font-semibold">
                {{ number_format($inventory->unit_price ?? 0, 2) }}
            </p>
        </div>

        <!-- MIN STOCK -->
        <div>
            <p class="text-gray-500">Minimum Stock</p>
            <p class="font-semibold">
                {{ $inventory->minimum_stock ?? 0 }}
            </p>
        </div>

        <!-- EXPIRY DATE -->
        <div>
            <p class="text-gray-500">Expiry Date</p>
            <p class="font-semibold">
                {{ $inventory->expiry_date?->format('Y-m-d') ?? '-' }}
            </p>
        </div>

        <!-- STATUS -->
        <div>
            <p class="text-gray-500">Status</p>

            <p class="font-semibold">
                @if(($inventory->quantity ?? 0) <= 0)
                    <span class="text-red-600">Out of Stock</span>

                @elseif(($inventory->quantity ?? 0) <= ($inventory->minimum_stock ?? 0))
                    <span class="text-yellow-600">Low Stock</span>

                @else
                    <span class="text-green-600">OK</span>
                @endif
            </p>
        </div>

        <!-- DESCRIPTION -->
        <div>
            <p class="text-gray-500">Description</p>
            <p class="font-semibold">
                {{ $inventory->description ?? '-' }}
            </p>
        </div>

    </div>

</div>

@endsection