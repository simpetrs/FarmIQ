@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="text-2xl font-bold">➕ Add Inventory Item</h2>
    <p class="text-sm text-gray-500">Register farm inputs, stock or supplies</p>
</div>

<div class="bg-white shadow rounded-lg p-5">

    <form method="POST" action="/inventory" class="space-y-4">
        @csrf

        <!-- NAME -->
        <div>
            <label class="text-sm font-medium">Item Name</label>
            <input type="text" name="name"
                   class="w-full border rounded p-2"
                   placeholder="e.g. Animal Feed, Fertilizer">
        </div>

        <!-- CATEGORY -->
        <div>
            <label class="text-sm font-medium">Category</label>
            <input type="text" name="category"
                   class="w-full border rounded p-2"
                   placeholder="e.g. Feed, Medicine, Tools">
        </div>

        <!-- SUPPLIER -->
        <div>
            <label class="text-sm font-medium">Supplier</label>
            <select name="supplier_id" class="w-full border rounded p-2">
                <option value="">-- Select Supplier --</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- QUANTITY -->
        <div>
            <label class="text-sm font-medium">Quantity</label>
            <input type="number" name="quantity"
                   class="w-full border rounded p-2">
        </div>

        <!-- UNIT PRICE -->
        <div>
            <label class="text-sm font-medium">Unit Price</label>
            <input type="number" step="0.01" name="unit_price"
                   class="w-full border rounded p-2">
        </div>

        <!-- MIN STOCK -->
        <div>
            <label class="text-sm font-medium">Minimum Stock</label>
            <input type="number" name="minimum_stock"
                   class="w-full border rounded p-2">
        </div>

        <!-- EXPIRY -->
        <div>
            <label class="text-sm font-medium">Expiry Date</label>
            <input type="date" name="expiry_date"
                   class="w-full border rounded p-2">
        </div>

        <!-- DESCRIPTION -->
        <div>
            <label class="text-sm font-medium">Description</label>
            <textarea name="description"
                      class="w-full border rounded p-2"></textarea>
        </div>

        <!-- ACTIONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Save Inventory
            </button>

            <a href="/inventory"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection