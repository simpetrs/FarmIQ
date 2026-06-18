@extends('layouts.app')

@section('title', 'Edit Input')

@section('content')

<div class="mb-4">
    <h2 class="text-2xl font-bold">✏️ Edit Input</h2>
    <p class="text-sm text-gray-500">Update farm supply or resource record</p>
</div>

<div class="bg-white shadow rounded-lg p-5">

    <form method="POST" action="/inputs/{{ $input->id }}" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- FARM -->
        <div>
            <label class="text-sm font-medium">Farm</label>
            <select name="farm_id" class="w-full border rounded p-2">
                @foreach($farms as $farm)
                    <option value="{{ $farm->id }}"
                        {{ $input->farm_id == $farm->id ? 'selected' : '' }}>
                        {{ $farm->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- NAME -->
        <div>
            <label class="text-sm font-medium">Input Name</label>
            <input type="text"
                   name="name"
                   value="{{ $input->name }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- TYPE -->
        <div>
            <label class="text-sm font-medium">Type</label>
            <select name="type" class="w-full border rounded p-2">

                <option value="seed" {{ $input->type == 'seed' ? 'selected' : '' }}>Seed</option>
                <option value="feed" {{ $input->type == 'feed' ? 'selected' : '' }}>Feed</option>
                <option value="fertilizer" {{ $input->type == 'fertilizer' ? 'selected' : '' }}>Fertilizer</option>
                <option value="medicine" {{ $input->type == 'medicine' ? 'selected' : '' }}>Medicine</option>
                <option value="chemical" {{ $input->type == 'chemical' ? 'selected' : '' }}>Chemical</option>
                <option value="equipment" {{ $input->type == 'equipment' ? 'selected' : '' }}>Equipment</option>

            </select>
        </div>

        <!-- CATEGORY (NEW FIELD ADDED) -->
        <div>
            <label class="text-sm font-medium">Category</label>
            <select name="category" class="w-full border rounded p-2">

                <option value="organic" {{ $input->category == 'organic' ? 'selected' : '' }}>Organic</option>
                <option value="inorganic" {{ $input->category == 'inorganic' ? 'selected' : '' }}>Inorganic</option>
                <option value="animal" {{ $input->category == 'animal' ? 'selected' : '' }}>Animal</option>
                <option value="crop" {{ $input->category == 'crop' ? 'selected' : '' }}>Crop</option>
                <option value="veterinary" {{ $input->category == 'veterinary' ? 'selected' : '' }}>Veterinary</option>
                <option value="general" {{ $input->category == 'general' ? 'selected' : '' }}>General</option>

            </select>
        </div>

        <!-- QUANTITY -->
        <div>
            <label class="text-sm font-medium">Quantity</label>
            <input type="number"
                   step="0.01"
                   name="quantity"
                   value="{{ $input->quantity }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- UNIT -->
        <div>
            <label class="text-sm font-medium">Unit</label>
            <input type="text"
                   name="unit"
                   value="{{ $input->unit }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- UNIT COST -->
        <div>
            <label class="text-sm font-medium">Unit Cost</label>
            <input type="number"
                   step="0.01"
                   name="unit_cost"
                   value="{{ $input->unit_cost }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- PURCHASE DATE -->
        <div>
            <label class="text-sm font-medium">Purchase Date</label>
            <input type="date"
                   name="purchase_date"
                   value="{{ $input->purchase_date }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- SUPPLIER -->
        <div>
            <label class="text-sm font-medium">Supplier</label>
            <input type="text"
                   name="supplier"
                   value="{{ $input->supplier }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- NOTES -->
        <div>
            <label class="text-sm font-medium">Notes</label>
            <textarea name="notes"
                      class="w-full border rounded p-2">{{ $input->notes }}</textarea>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Update Input
            </button>

            <a href="/inputs"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection