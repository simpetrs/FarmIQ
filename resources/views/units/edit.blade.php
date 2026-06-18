@extends('layouts.app')

@section('title', 'Edit Unit')

@section('content')

<div class="bg-white p-6 rounded-lg shadow">

    <h2 class="text-xl font-bold mb-4">✏️ Edit Unit</h2>

    <form method="POST" action="/units/{{ $unit->id }}" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- FARM (NEW - IMPORTANT) -->
        <div>
            <label class="block text-sm font-semibold">Farm</label>
            <select name="farm_id" class="w-full border p-2 rounded" required>
                <option value="">-- Select Farm --</option>

                @foreach($farms as $farm)
                    <option value="{{ $farm->id }}"
                        @selected($unit->farm_id == $farm->id)>
                        {{ $farm->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- NAME -->
        <div>
            <label class="block text-sm font-semibold">Unit Name</label>
            <input type="text" name="name" value="{{ $unit->name }}"
                   class="w-full border p-2 rounded" required>
        </div>

        <!-- TYPE -->
        <div>
            <label class="block text-sm font-semibold">Type</label>
            <select name="type" class="w-full border p-2 rounded">
                <option value="poultry" @selected($unit->type == 'poultry')>Poultry</option>
                <option value="crop" @selected($unit->type == 'crop')>Crop</option>
                <option value="dairy" @selected($unit->type == 'dairy')>Dairy</option>
                <option value="fishery" @selected($unit->type == 'fishery')>Fishery</option>
            </select>
        </div>

        <!-- CATEGORY -->
        <div>
            <label class="block text-sm font-semibold">Category</label>
            <input type="text" name="category" value="{{ $unit->category }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- LOCATION + MANAGER -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold">Location</label>
                <input type="text" name="location" value="{{ $unit->location }}"
                       class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-semibold">Manager</label>
                <input type="text" name="manager" value="{{ $unit->manager }}"
                       class="w-full border p-2 rounded">
            </div>
        </div>

        <!-- SIZE + UNIT -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold">Size</label>
                <input type="number" step="0.01" name="size" value="{{ $unit->size }}"
                       class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-semibold">Unit Measure</label>
                <input type="text" name="unit_measure" value="{{ $unit->unit_measure }}"
                       class="w-full border p-2 rounded">
            </div>
        </div>

        <!-- QUANTITY -->
        <div>
            <label class="block text-sm font-semibold">Quantity</label>
            <input type="number" name="quantity" value="{{ $unit->quantity }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- DATES -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold">Start Date</label>
                <input type="date" name="start_date" value="{{ $unit->start_date }}"
                       class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-semibold">Expected End Date</label>
                <input type="date" name="expected_end_date" value="{{ $unit->expected_end_date }}"
                       class="w-full border p-2 rounded">
            </div>
        </div>

        <!-- BUDGET -->
        <div>
            <label class="block text-sm font-semibold">Budget</label>
            <input type="number" step="0.01" name="budget" value="{{ $unit->budget }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- NOTES -->
        <div>
            <label class="block text-sm font-semibold">Notes</label>
            <textarea name="notes" class="w-full border p-2 rounded">{{ $unit->notes }}</textarea>
        </div>

        <!-- STATUS -->
        <div>
            <label class="block text-sm font-semibold">Status</label>
            <select name="status" class="w-full border p-2 rounded">
                <option value="Active" @selected($unit->status == 'Active')>Active</option>
                <option value="Closed" @selected($unit->status == 'Closed')>Closed</option>
            </select>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Update Unit
            </button>

            <a href="/units"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection