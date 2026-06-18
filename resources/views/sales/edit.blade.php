@extends('layouts.app')

@section('title', 'Edit Sale')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold">✏️ Edit Sale</h1>
</div>

<form action="{{ route('sales.update', $sale->id) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf
    @method('PUT')

    <!-- CUSTOMER -->
    <div>
        <label class="block text-sm font-medium">Customer</label>
        <select name="customer_id" class="w-full border p-2 rounded">
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}"
                    {{ $sale->customer_id == $customer->id ? 'selected' : '' }}>
                    {{ $customer->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- PRODUCT -->
    <div>
        <label class="block text-sm font-medium">Product</label>
        <input type="text" name="product_name" value="{{ $sale->product_name }}"
               class="w-full border p-2 rounded">
    </div>

    <!-- QTY -->
    <div>
        <label class="block text-sm font-medium">Quantity</label>
        <input type="number" name="quantity" value="{{ $sale->quantity }}"
               class="w-full border p-2 rounded">
    </div>

    <!-- UNIT PRICE -->
    <div>
        <label class="block text-sm font-medium">Unit Price</label>
        <input type="number" name="unit_price" value="{{ $sale->unit_price }}"
               class="w-full border p-2 rounded">
    </div>

    <!-- DATE -->
    <div>
        <label class="block text-sm font-medium">Sale Date</label>
        <input type="date" name="sale_date" value="{{ $sale->sale_date }}"
               class="w-full border p-2 rounded">
    </div>

    <!-- STATUS -->
    <div>
        <label class="block text-sm font-medium">Payment Status</label>
        <select name="payment_status" class="w-full border p-2 rounded">
            <option value="Paid" {{ $sale->payment_status == 'Paid' ? 'selected' : '' }}>Paid</option>
            <option value="Pending" {{ $sale->payment_status == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Cancelled" {{ $sale->payment_status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </div>

    <!-- NOTES -->
    <div>
        <label class="block text-sm font-medium">Notes</label>
        <textarea name="notes" class="w-full border p-2 rounded">{{ $sale->notes }}</textarea>
    </div>

    <!-- BUTTONS -->
    <div class="flex gap-3">
        <button class="bg-green-600 text-white px-4 py-2 rounded">
            💾 Update Sale
        </button>

        <a href="{{ route('sales.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded">
            ↩ Cancel
        </a>
    </div>

</form>

@endsection