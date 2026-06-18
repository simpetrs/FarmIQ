@extends('layouts.app')

@section('title', 'Add Growth Record')

@section('content')

<div class="mb-4">
    <h2 class="text-2xl font-bold">🌱 Add Growth Record</h2>
    <p class="text-sm text-gray-500">Capture biological, environmental, and performance metrics</p>
</div>

<div class="bg-white shadow rounded-lg p-5">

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

    <form method="POST" action="/growth" class="space-y-4">
        @csrf

        <!-- ENTITY -->
        <div>
            <label class="text-sm font-medium">Entity</label>
            <select name="agri_entity_id" class="w-full border rounded p-2" required>

                <option value="">Select Entity</option>

                @foreach($entities as $entity)
                    <option value="{{ $entity->id }}">
                        {{ $entity->name }} ({{ $entity->farm->name ?? 'No Farm' }})
                    </option>
                @endforeach

            </select>
        </div>

        <!-- METRIC + VALUE -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

            <div>
                <label class="text-sm font-medium">Metric</label>
                <input type="text"
                       name="metric"
                       placeholder="Weight, Height, Yield, Health Score"
                       class="w-full border rounded p-2"
                       required>
            </div>

            <div>
                <label class="text-sm font-medium">Value</label>
                <input type="number"
                       step="0.01"
                       name="value"
                       class="w-full border rounded p-2"
                       required>
            </div>

        </div>

        <!-- UNIT + STAGE -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

            <div>
                <label class="text-sm font-medium">Unit</label>
                <input type="text"
                       name="unit"
                       placeholder="kg, cm, %, score"
                       class="w-full border rounded p-2">
            </div>

            <div>
                <label class="text-sm font-medium">Growth Stage</label>
                <input type="text"
                       name="growth_stage"
                       placeholder="Early, Mid, Late"
                       class="w-full border rounded p-2">
            </div>

        </div>

        <!-- DAY + DATE -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

            <div>
                <label class="text-sm font-medium">Day of Cycle</label>
                <input type="number"
                       name="day_of_cycle"
                       class="w-full border rounded p-2">
            </div>

            <div>
                <label class="text-sm font-medium">Record Date</label>
                <input type="date"
                       name="record_date"
                       class="w-full border rounded p-2"
                       required>
            </div>

        </div>

        <!-- ENVIRONMENT -->
        <div class="border-t pt-4">

            <h3 class="font-semibold mb-2">🌡 Environmental Conditions</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                <div>
                    <label class="text-sm font-medium">Temperature (°C)</label>
                    <input type="number"
                           step="0.1"
                           name="temperature"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="text-sm font-medium">Humidity (%)</label>
                    <input type="number"
                           step="0.1"
                           name="humidity"
                           class="w-full border rounded p-2">
                </div>

            </div>

        </div>

        <!-- NOTES -->
        <div>
            <label class="text-sm font-medium">Notes</label>
            <textarea name="notes"
                      class="w-full border rounded p-2"
                      placeholder="Optional observations"></textarea>
        </div>

        <!-- ACTIONS -->
        <div class="flex items-center space-x-3 pt-2">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Save Record
            </button>

            <a href="/growth"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection