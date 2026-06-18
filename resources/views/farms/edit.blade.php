@extends('layouts.app')

@section('title', 'Edit Farm')

@section('content')

<div class="bg-white p-6 rounded-lg shadow">

    <h2 class="text-xl font-bold mb-4">🚜 Edit Farm</h2>

    <form method="POST" action="/farms/{{ $farm->id }}" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- NAME -->
        <div>
            <label class="block text-sm font-semibold">Farm Name</label>
            <input type="text"
                   name="name"
                   value="{{ $farm->name }}"
                   class="w-full border p-2 rounded"
                   required>
        </div>

        <!-- TYPE -->
        <div>
            <label class="block text-sm font-semibold">Farm Type</label>
            <select name="type" class="w-full border p-2 rounded">
                <option value="">-- Select Type --</option>

                <option value="crop" {{ $farm->type == 'crop' ? 'selected' : '' }}>Crop Farming</option>
                <option value="poultry" {{ $farm->type == 'poultry' ? 'selected' : '' }}>Poultry</option>
                <option value="dairy" {{ $farm->type == 'dairy' ? 'selected' : '' }}>Dairy</option>
                <option value="mixed" {{ $farm->type == 'mixed' ? 'selected' : '' }}>Mixed Farming</option>
                <option value="fishery" {{ $farm->type == 'fishery' ? 'selected' : '' }}>Fishery</option>

            </select>
        </div>

        <!-- LOCATION -->
        <div>
            <label class="block text-sm font-semibold">Location</label>
            <input type="text"
                   name="location"
                   value="{{ $farm->location }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- SIZE + UNIT -->
        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block text-sm font-semibold">Size</label>
                <input type="number"
                       step="0.01"
                       name="size"
                       value="{{ $farm->size }}"
                       class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-semibold">Unit Measure</label>
                <input type="text"
                       name="unit_measure"
                       value="{{ $farm->unit_measure }}"
                       class="w-full border p-2 rounded"
                       placeholder="acres / hectares">
            </div>

        </div>

        <!-- DESCRIPTION -->
        <div>
            <label class="block text-sm font-semibold">Description</label>
            <textarea name="description"
                      class="w-full border p-2 rounded">{{ $farm->description }}</textarea>
        </div>

        <!-- STATUS -->
        <div>
            <label class="block text-sm font-semibold">Status</label>

            <select name="status" class="w-full border p-2 rounded">
                <option value="Active" {{ $farm->status == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Closed" {{ $farm->status == 'Closed' ? 'selected' : '' }}>Closed</option>
            </select>
        </div>

        <!-- BUTTONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                💾 Update Farm
            </button>

            <a href="/farms"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection