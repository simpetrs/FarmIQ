@extends('layouts.app')

@section('title', 'Add Input')

@section('content')

<div class="mb-4">
    <h2 class="text-2xl font-bold">➕ Add Input</h2>
    <p class="text-sm text-gray-500">
        Record farm supplies: seeds, feeds, fertilizers, chemicals, and equipment
    </p>
</div>

<div class="bg-white shadow rounded-lg p-5">

    <form method="POST" action="/inputs" class="space-y-4">
        @csrf

        <!-- FARM -->
        <div>
            <label class="text-sm font-medium">Farm</label>
            <select name="farm_id" class="w-full border rounded p-2">
                <option value="">Select Farm</option>
                @foreach($farms as $farm)
                    <option value="{{ $farm->id }}">
                        {{ $farm->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- INPUT NAME -->
        <div>
            <label class="text-sm font-medium">Input Name</label>
            <input type="text"
                   name="name"
                   class="w-full border rounded p-2"
                   placeholder="e.g. Maize Seed, DAP Fertilizer, Animal Feed">
        </div>

        <!-- TYPE -->
        <div>
            <label class="text-sm font-medium">Type</label>
            <select name="type" class="w-full border rounded p-2">
                <option value="seed">Seed</option>
                <option value="feed">Feed</option>
                <option value="fertilizer">Fertilizer</option>
                <option value="medicine">Medicine</option>
                <option value="chemical">Chemical</option>
                <option value="equipment">Equipment</option>
            </select>
        </div>

        <!-- CATEGORY (NEW IMPORTANT FIELD) -->
        <div>
            <label class="text-sm font-medium">Category</label>
            <select name="category" class="w-full border rounded p-2">
                <option value="organic">Organic</option>
                <option value="inorganic">Inorganic</option>
                <option value="animal">Animal</option>
                <option value="crop">Crop</option>
                <option value="veterinary">Veterinary</option>
                <option value="general">General</option>
            </select>
        </div>

        <!-- QUANTITY -->
        <div>
            <label class="text-sm font-medium">Quantity</label>
            <input type="number"
                   step="0.01"
                   name="quantity"
                   class="w-full border rounded p-2"
                   placeholder="e.g. 50">
        </div>

        <!-- UNIT -->
        <div>
            <label class="text-sm font-medium">Unit</label>
            <input type="text"
                   name="unit"
                   class="w-full border rounded p-2"
                   placeholder="kg, bags, liters, tins">
        </div>

        <!-- UNIT COST -->
        <div>
            <label class="text-sm font-medium">Unit Cost</label>
            <input type="number"
                   step="0.01"
                   name="unit_cost"
                   class="w-full border rounded p-2"
                   placeholder="e.g. 25000">
        </div>

        <!-- PURCHASE DATE -->
        <div>
            <label class="text-sm font-medium">Purchase Date</label>
            <input type="date"
                   name="purchase_date"
                   class="w-full border rounded p-2">
        </div>

        <!-- SUPPLIER -->
        <div>
            <label class="text-sm font-medium">Supplier</label>
            <input type="text"
                   name="supplier"
                   class="w-full border rounded p-2"
                   placeholder="e.g. Agro Supplies Ltd">
        </div>

        <!-- NOTES -->
        <div>
            <label class="text-sm font-medium">Notes</label>
            <textarea name="notes"
                      class="w-full border rounded p-2"
                      placeholder="Optional remarks..."></textarea>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Save Input
            </button>

            <a href="/inputs"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection