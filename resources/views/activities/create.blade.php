@extends('layouts.app')

@section('title', 'Create Activity')

@section('content')

<div class="bg-white p-6 rounded-lg shadow">

    <h2 class="text-xl font-bold mb-4">📋 Create New Activity</h2>

    <form method="POST" action="/activities" class="space-y-4">
        @csrf

        <!-- FARM -->
        <div>
            <label class="block text-sm font-semibold">Farm</label>

            <select name="farm_id" class="w-full border p-2 rounded" required>
                <option value="">-- Select Farm --</option>

                @foreach($farms as $farm)
                    <option value="{{ $farm->id }}">
                        {{ $farm->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- UNIT -->
        <div>
            <label class="block text-sm font-semibold">Unit</label>

            <select name="unit_id" class="w-full border p-2 rounded" required>
                <option value="">-- Select Unit --</option>

                @foreach($units as $unit)
                    <option value="{{ $unit->id }}">
                        {{ $unit->name }} ({{ $unit->category }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- TYPE + CATEGORY -->
        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block text-sm font-semibold">Activity Type</label>
                <select name="type" class="w-full border p-2 rounded" required>
                    <option value="">-- Select Type --</option>
                    <option>Feeding</option>
                    <option>Vaccination</option>
                    <option>Cleaning</option>
                    <option>Spraying</option>
                    <option>Harvesting</option>
                    <option>Maintenance</option>
                    <option>Mating</option>
                    <option>Irrigation</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold">Category</label>
                <input type="text" name="category" class="w-full border p-2 rounded">
            </div>

        </div>

        <!-- PRIORITY + STATUS -->
        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block text-sm font-semibold">Priority</label>
                <select name="priority" class="w-full border p-2 rounded">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold">Status</label>
                <select name="status" class="w-full border p-2 rounded">
                    <option value="planned">Planned</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

        </div>

        <!-- LOCATION + ASSIGNED -->
        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block text-sm font-semibold">Location</label>
                <input type="text" name="location" class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-semibold">Assigned To</label>
                <input type="text" name="assigned_to" class="w-full border p-2 rounded">
            </div>

        </div>

        <!-- DATE -->
        <div>
            <label class="block text-sm font-semibold">Activity Date</label>
            <input type="date" name="activity_date" class="w-full border p-2 rounded" required>
        </div>

        <!-- QUANTITY + UNIT -->
        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block text-sm font-semibold">Quantity</label>
                <input type="number" step="0.01" name="quantity" class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-semibold">Unit of Measure</label>
                <input type="text" name="unit_of_measure"
                       placeholder="kg, liters, birds"
                       class="w-full border p-2 rounded">
            </div>

        </div>

        <!-- COSTS -->
        <div class="grid grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-semibold">Labor Cost</label>
                <input type="number" step="0.01" name="labor_cost" class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-semibold">Material Cost</label>
                <input type="number" step="0.01" name="material_cost" class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-semibold">Total Cost</label>
                <input type="number" step="0.01" name="total_cost" class="w-full border p-2 rounded">
            </div>

        </div>

        <!-- DESCRIPTION -->
        <div>
            <label class="block text-sm font-semibold">Description</label>
            <textarea name="description" class="w-full border p-2 rounded"></textarea>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Save Activity
            </button>

            <a href="/activities"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection