@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="text-2xl font-bold">✏️ Edit Inventory Item</h2>
    <p class="text-sm text-gray-500">Update stock details</p>
</div>

<div class="bg-white shadow rounded-lg p-5">

    <form method="POST" action="/inventory/{{ $inventory->id }}" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- NAME -->
        <div>
            <label class="text-sm font-medium">Item Name</label>
            <input type="text" name="name"
                   value="{{ $inventory->name }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- CATEGORY -->
        <div>
            <label class="text-sm font-medium">Category</label>
            <input type="text" name="category"
                   value="{{ $inventory->category }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- SUPPLIER -->
        <div>
            <label class="text-sm font-medium">Supplier</label>
            <select name="supplier_id" class="w-full border rounded p-2">

                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}"
                        {{ $inventory->supplier_id == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- QUANTITY -->
        <div>
            <label class="text-sm font-medium">Quantity</label>
            <input type="number" name="quantity"
                   value="{{ $inventory->quantity }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- UNIT PRICE -->
        <div>
            <label class="text-sm font-medium">Unit Price</label>
            <input type="number" step="0.01" name="unit_price"
                   value="{{ $inventory->unit_price }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- MIN STOCK -->
        <div>
            <label class="text-sm font-medium">Minimum Stock</label>
            <input type="number" name="minimum_stock"
                   value="{{ $inventory->minimum_stock }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- EXPIRY -->
        <div>
            <label class="text-sm font-medium">Expiry Date</label>
            <input type="date" name="expiry_date"
                   value="{{ $inventory->expiry_date }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- DESCRIPTION -->
        <div>
            <label class="text-sm font-medium">Description</label>
            <textarea name="description"
                      class="w-full border rounded p-2">{{ $inventory->description }}</textarea>
        </div>

        <!-- ACTIONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Update Inventory
            </button>

            <a href="/inventory"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection