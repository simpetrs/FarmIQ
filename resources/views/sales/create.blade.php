@extends('layouts.app')

@section('title', 'Record Sale')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold">➕ Record New Sale</h1>
    <p class="text-gray-500 text-sm">Capture customer transaction details</p>
</div>

@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('sales.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf

    <!-- CUSTOMER -->
    <div>
        <label class="block text-sm font-medium">Customer</label>
        <select name="customer_id" class="w-full border p-2 rounded" required>
            <option value="">Select Customer</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- PRODUCT -->
    <div>
        <label class="block text-sm font-medium">Product</label>
        <input type="text" name="product_name" class="w-full border p-2 rounded" required>
    </div>

    <!-- QUANTITY -->
    <div>
        <label class="block text-sm font-medium">Quantity</label>
        <input type="number" name="quantity" class="w-full border p-2 rounded" required>
    </div>

    <!-- UNIT PRICE -->
    <div>
        <label class="block text-sm font-medium">Unit Price (UGX)</label>
        <input type="number" name="unit_price" class="w-full border p-2 rounded" required>
    </div>

    <!-- PAYMENT STATUS -->
    <div>
        <label class="block text-sm font-medium">Payment Status</label>
        <select name="payment_status" class="w-full border p-2 rounded">
            <option value="Pending">Pending</option>
            <option value="Paid">Paid</option>
            <option value="Cancelled">Cancelled</option>
        </select>
    </div>

    <!-- NOTES -->
    <div>
        <label class="block text-sm font-medium">Notes</label>
        <textarea name="notes" class="w-full border p-2 rounded"></textarea>
    </div>

    <!-- BUTTONS -->
    <div class="flex gap-3">
        <button class="bg-green-600 text-white px-4 py-2 rounded">
            💾 Save Sale
        </button>

        <a href="{{ route('sales.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded">
            ↩ Cancel
        </a>
    </div>

</form>

@endsection