@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="text-2xl font-bold">✏️ Edit Growth Record</h2>
    <p class="text-sm text-gray-500">Update growth performance and environmental data</p>
</div>

<div class="bg-white shadow rounded-lg p-5">

    <form method="POST" action="/growth/{{ $growth->id }}" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- ENTITY -->
        <div>
            <label class="text-sm font-medium">Entity</label>
            <select name="agri_entity_id" class="w-full border rounded p-2">

                @foreach($entities as $entity)
                    <option value="{{ $entity->id }}"
                        {{ $growth->agri_entity_id == $entity->id ? 'selected' : '' }}>
                        {{ $entity->name }} ({{ $entity->farm->name ?? 'No Farm' }})
                    </option>
                @endforeach

            </select>
        </div>

        <!-- METRIC -->
        <div>
            <label class="text-sm font-medium">Metric</label>
            <input type="text"
                   name="metric"
                   value="{{ $growth->metric }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- VALUE -->
        <div>
            <label class="text-sm font-medium">Value</label>
            <input type="number"
                   step="0.01"
                   name="value"
                   value="{{ $growth->value }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- UNIT -->
        <div>
            <label class="text-sm font-medium">Unit</label>
            <input type="text"
                   name="unit"
                   value="{{ $growth->unit }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- STAGE -->
        <div>
            <label class="text-sm font-medium">Growth Stage</label>
            <input type="text"
                   name="growth_stage"
                   value="{{ $growth->growth_stage }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- DAY OF CYCLE -->
        <div>
            <label class="text-sm font-medium">Day of Cycle</label>
            <input type="number"
                   name="day_of_cycle"
                   value="{{ $growth->day_of_cycle }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- DATE -->
        <div>
            <label class="text-sm font-medium">Record Date</label>
            <input type="date"
                   name="record_date"
                   value="{{ $growth->record_date }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- ENVIRONMENT SECTION -->
        <div class="border-t pt-4">

            <h3 class="font-semibold mb-2">🌡 Environmental Data</h3>

            <!-- TEMPERATURE -->
            <div class="mb-3">
                <label class="text-sm font-medium">Temperature (°C)</label>
                <input type="number"
                       step="0.1"
                       name="temperature"
                       value="{{ $growth->temperature }}"
                       class="w-full border rounded p-2">
            </div>

            <!-- HUMIDITY -->
            <div class="mb-3">
                <label class="text-sm font-medium">Humidity (%)</label>
                <input type="number"
                       step="0.1"
                       name="humidity"
                       value="{{ $growth->humidity }}"
                       class="w-full border rounded p-2">
            </div>

        </div>

        <!-- NOTES -->
        <div>
            <label class="text-sm font-medium">Notes</label>
            <textarea name="notes"
                      class="w-full border rounded p-2">{{ $growth->notes }}</textarea>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Update Record
            </button>

            <a href="/growth"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection