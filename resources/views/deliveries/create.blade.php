@extends('layouts.app')

@section('title', 'Create Delivery')

@section('content')

<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6">

    <h2 class="text-xl font-bold mb-4">🚚 Create Delivery</h2>

    <form action="{{ route('deliveries.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- SALE -->
        <div>
            <label class="text-sm font-medium">Sale</label>
            <select name="sale_id" class="w-full border rounded p-2">
                @foreach($sales as $sale)
                    <option value="{{ $sale->id }}">
                        {{ $sale->product_name }} - {{ $sale->customer->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- CUSTOMER -->
        <div>
            <label class="text-sm font-medium">Customer</label>
            <select name="customer_id" class="w-full border rounded p-2">
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">
                        {{ $customer->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- FARM -->
        <div>
            <label class="text-sm font-medium">Farm</label>
            <select name="farm_id" class="w-full border rounded p-2">
                <option value="">-- optional --</option>
                @foreach($farms as $farm)
                    <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- INVENTORY -->
        <div>
            <label class="text-sm font-medium">Inventory</label>
            <select name="inventory_id" class="w-full border rounded p-2">
                <option value="">-- optional --</option>
                @foreach($inventories as $inv)
                    <option value="{{ $inv->id }}">{{ $inv->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- DATE -->
        <div>
            <label class="text-sm font-medium">Delivery Date</label>
            <input type="date" name="delivery_date" class="w-full border rounded p-2">
        </div>

        <!-- STATUS -->
        <div>
            <label class="text-sm font-medium">Status</label>
            <select name="status" class="w-full border rounded p-2">
                <option value="pending">Pending</option>
                <option value="in_transit">In Transit</option>
                <option value="delivered">Delivered</option>
            </select>
        </div>

        <!-- LOCATION -->
        <div>
            <label class="text-sm font-medium">Location</label>
            <input type="text" name="location" class="w-full border rounded p-2">
        </div>

        <!-- NOTES -->
        <div>
            <label class="text-sm font-medium">Notes</label>
            <textarea name="notes" class="w-full border rounded p-2"></textarea>
        </div>
        
        <!-- BUTTONS -->
        <div class="flex gap-3">
            <button class="bg-green-600 text-white px-4 py-2 rounded">
                💾 Save Delivery
            </button>

            <a href="{{ route('deliveries.index') }}"
            class="bg-gray-200 text-white px-4 py-2 rounded">
                ↩ Cancel
            </a>
        </div>

    </form>

</div>

@endsection