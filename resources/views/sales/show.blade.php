@extends('layouts.app')

@section('title', 'Sale Details')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">💰 Sale Record</h2>
        <p class="text-sm text-gray-500">
            {{ $sale->product_name ?? 'Unnamed Sale' }}
        </p>
    </div>

    <div class="flex gap-2">

        <a href="/sales/{{ $sale->id }}/edit"
           class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
            ✏️ Edit
        </a>

        <a href="/sales"
           class="px-3 py-2 text-sm border rounded-md">
            ⬅ Back
        </a>

    </div>

</div>

<!-- SUMMARY CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">

    <!-- CUSTOMER -->
    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Customer</p>
        <h2 class="text-lg font-bold text-green-700">
            {{ $sale->customer->name ?? '-' }}
        </h2>
    </div>

    <!-- TOTAL VALUE -->
    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Value</p>
        <h2 class="text-lg font-bold text-blue-700">
            UGX {{ number_format($sale->total_amount ?? 0, 2) }}
        </h2>
    </div>

    <!-- PAYMENT STATUS -->
    <div class="bg-gray-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Payment Status</p>

        <h2 class="text-lg font-bold
            @if($sale->payment_status == 'Paid') text-green-700
            @elseif($sale->payment_status == 'Pending') text-yellow-600
            @else text-red-600 @endif">

            {{ $sale->payment_status ?? '-' }}

        </h2>
    </div>

</div>

<!-- DETAILS -->
<div class="bg-white shadow rounded-lg p-5">

    <h3 class="font-bold mb-3">📋 Sale Details</h3>

    <div class="space-y-3 text-sm">

        <!-- PRODUCT -->
        <div>
            <p class="text-gray-500">Product Name</p>
            <p class="font-semibold">
                {{ $sale->product_name ?? '-' }}
            </p>
        </div>

        <!-- QUANTITY -->
        <div>
            <p class="text-gray-500">Quantity</p>
            <p class="font-semibold">
                {{ number_format($sale->quantity ?? 0) }}
            </p>
        </div>

        <!-- UNIT PRICE -->
        <div>
            <p class="text-gray-500">Unit Price</p>
            <p class="font-semibold">
                UGX {{ number_format($sale->unit_price ?? 0, 2) }}
            </p>
        </div>

        <!-- TOTAL -->
        <div>
            <p class="text-gray-500">Total Amount</p>
            <p class="font-semibold text-green-700">
                UGX {{ number_format($sale->total_amount ?? 0, 2) }}
            </p>
        </div>

        <!-- SALE DATE -->
        <div>
            <p class="text-gray-500">Sale Date</p>
            <p class="font-semibold">
                {{ $sale->sale_date ?? '-' }}
            </p>
        </div>

        <!-- CUSTOMER -->
        <div>
            <p class="text-gray-500">Customer</p>
            <p class="font-semibold">
                {{ $sale->customer->name ?? '-' }}
            </p>
        </div>

        <!-- PAYMENT STATUS -->
        <div>
            <p class="text-gray-500">Payment Status</p>

            <p class="font-semibold">

                @if($sale->payment_status == 'Paid')
                    <span class="text-green-600">Paid</span>

                @elseif($sale->payment_status == 'Pending')
                    <span class="text-yellow-600">Pending</span>

                @else
                    <span class="text-red-600">Cancelled</span>
                @endif

            </p>

        </div>

        <!-- NOTES -->
        <div>
            <p class="text-gray-500">Notes</p>
            <p class="font-semibold">
                {{ $sale->notes ?? '-' }}
            </p>
        </div>

    </div>

</div>

@endsection