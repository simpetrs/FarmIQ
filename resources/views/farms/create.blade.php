@extends('layouts.app')

@section('title', 'Create Farm')

@section('content')

<div class="bg-white p-6 rounded-lg shadow">

    <!-- HEADER -->
    <h2 class="text-xl font-bold mb-4">🌿 Create New Farm</h2>

    <!-- ERRORS -->
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/farms" class="space-y-4">
        @csrf

        <!-- NAME -->
        <div>
            <label class="block text-sm font-semibold">Farm Name *</label>
            <input type="text" name="name"
                   class="w-full border p-2 rounded"
                   required>
        </div>

        <!-- TYPE -->
        <div>
            <label class="block text-sm font-semibold">Farm Type</label>
            <select name="type" class="w-full border p-2 rounded">
                <option value="">-- Select Type --</option>
                <option value="poultry">Poultry</option>
                <option value="dairy">Dairy</option>
                <option value="crop">Crop</option>
                <option value="mixed">Mixed</option>
            </select>
        </div>

        <!-- LOCATION + MANAGER -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold">Location</label>
                <input type="text" name="location"
                       class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-semibold">Farm Manager</label>
                <input type="text" name="manager"
                       placeholder="Optional"
                       class="w-full border p-2 rounded">
            </div>
        </div>

        <!-- SIZE + UNIT -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold">Size</label>
                <input type="number" step="0.01" name="size"
                       class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-semibold">Unit Measure</label>
                <select name="unit_measure" class="w-full border p-2 rounded">
                    <option value="">-- Select --</option>
                    <option value="acres">Acres</option>
                    <option value="hectares">Hectares</option>
                </select>
            </div>
        </div>

        <!-- STATUS -->
        <div>
            <label class="block text-sm font-semibold">Status</label>
            <select name="status" class="w-full border p-2 rounded">
                <option value="Active" selected>Active</option>
                <option value="Closed">Closed</option>
            </select>
        </div>

        <!-- DESCRIPTION -->
        <div>
            <label class="block text-sm font-semibold">Description</label>
            <textarea name="description"
                      rows="3"
                      class="w-full border p-2 rounded"
                      placeholder="Farm details..."></textarea>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded">
                💾 Save Farm
            </button>

            <a href="/farms"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection