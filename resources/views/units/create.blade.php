@extends('layouts.app')

@section('title', 'Create Inventory Item')

@section('content')

<div class="bg-white p-6 rounded-lg shadow">

    <h2 class="text-xl font-bold mb-4">📦 Create Inventory Item</h2>

    <form method="POST" action="/inventory" class="space-y-4">
        @csrf

        <!-- ITEM NAME -->
        <div>
            <label class="block text-sm font-semibold">Item Name</label>
            <input type="text" name="name" class="w-full border p-2 rounded" required>
        </div>

        <!-- CATEGORY -->
        <div>
            <label class="block text-sm font-semibold">Category</label>
            <input type="text" name="category" class="w-full border p-2 rounded" required>
        </div>

        <!-- SUPPLIER (IMPORTANT RELATION) -->
        <div>
            <label class="block text-sm font-semibold">Supplier</label>

            <select name="supplier_id" class="w-full border p-2 rounded" required>
                <option value="">-- Select Supplier --</option>

                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- QUANTITY + UNIT PRICE -->
        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block text-sm font-semibold">Quantity</label>
                <input type="number" name="quantity" class="w-full border p-2 rounded" required>
            </div>

            <div>
                <label class="block text-sm font-semibold">Unit Price</label>
                <input type="number" step="0.01" name="unit_price" class="w-full border p-2 rounded" required>
            </div>

        </div>

        <!-- MINIMUM STOCK -->
        <div>
            <label class="block text-sm font-semibold">Minimum Stock</label>
            <input type="number" name="minimum_stock" class="w-full border p-2 rounded">
        </div>

        <!-- EXPIRY DATE -->
        <div>
            <label class="block text-sm font-semibold">Expiry Date</label>
            <input type="date" name="expiry_date" class="w-full border p-2 rounded">
        </div>

        <!-- DESCRIPTION -->
        <div>
            <label class="block text-sm font-semibold">Description</label>
            <textarea name="description" class="w-full border p-2 rounded"></textarea>
        </div>

        <!-- ACTIONS -->
        <div class="flex space-x-3">

            <button type="submit"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                💾 Save Item
            </button>

            <a href="/units"
                class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection