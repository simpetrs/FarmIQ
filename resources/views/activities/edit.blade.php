@extends('layouts.app')

@section('title', 'Edit Activity')

@section('content')

<!-- HEADER -->
<div class="mb-6">
    <h2 class="text-2xl font-bold">✏️ Edit Activity</h2>
    <p class="text-sm text-gray-500">Update activity details</p>
</div>

<form method="POST" action="/activities/{{ $activity->id }}"
      class="bg-white p-6 rounded-lg shadow space-y-5">
@csrf
@method('PUT')

<!-- FARM -->
<div>
    <label class="block text-sm font-semibold mb-1">Farm</label>
    <select name="farm_id" class="w-full border rounded-md px-3 py-2 text-sm">
        <option value="">Select Farm</option>
        @foreach($farms as $farm)
            <option value="{{ $farm->id }}"
                {{ $activity->farm_id == $farm->id ? 'selected' : '' }}>
                {{ $farm->name }}
            </option>
        @endforeach
    </select>
</div>

<!-- UNIT -->
<div>
    <label class="block text-sm font-semibold mb-1">Unit</label>
    <select name="unit_id" class="w-full border rounded-md px-3 py-2 text-sm">
        <option value="">Select Unit</option>
        @foreach($units as $unit)
            <option value="{{ $unit->id }}"
                {{ $activity->unit_id == $unit->id ? 'selected' : '' }}>
                {{ $unit->name }}
            </option>
        @endforeach
    </select>
</div>

<!-- TYPE -->
<div>
    <label class="block text-sm font-semibold mb-1">Activity Type</label>
    <input type="text" name="type"
           value="{{ old('type', $activity->type) }}"
           class="w-full border rounded-md px-3 py-2 text-sm">
</div>

<!-- STATUS -->
<div>
    <label class="block text-sm font-semibold mb-1">Status</label>
    <select name="status" class="w-full border rounded-md px-3 py-2 text-sm">
        <option value="planned"
            {{ $activity->status == 'planned' ? 'selected' : '' }}>
            Planned
        </option>

        <option value="in_progress"
            {{ $activity->status == 'in_progress' ? 'selected' : '' }}>
            In Progress
        </option>

        <option value="completed"
            {{ $activity->status == 'completed' ? 'selected' : '' }}>
            Completed
        </option>

        <option value="cancelled"
            {{ $activity->status == 'cancelled' ? 'selected' : '' }}>
            Cancelled
        </option>
    </select>
</div>

<!-- DATE -->
<div>
    <label class="block text-sm font-semibold mb-1">Activity Date</label>
    <input type="date" name="activity_date"
           value="{{ old('activity_date', $activity->activity_date) }}"
           class="w-full border rounded-md px-3 py-2 text-sm">
</div>

<!-- START / END -->
<div class="grid grid-cols-2 gap-4">

    <div>
        <label class="block text-sm font-semibold mb-1">Start Date</label>
        <input type="date" name="start_date"
               value="{{ old('start_date', $activity->start_date) }}"
               class="w-full border rounded-md px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">End Date</label>
        <input type="date" name="end_date"
               value="{{ old('end_date', $activity->end_date) }}"
               class="w-full border rounded-md px-3 py-2 text-sm">
    </div>

</div>

<!-- QUANTITY + UNIT -->
<div class="grid grid-cols-2 gap-4">

    <div>
        <label class="block text-sm font-semibold mb-1">Quantity</label>
        <input type="number" step="0.01" name="quantity"
               value="{{ old('quantity', $activity->quantity) }}"
               class="w-full border rounded-md px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Unit of Measure</label>
        <input type="text" name="unit_of_measure"
               value="{{ old('unit_of_measure', $activity->unit_of_measure) }}"
               class="w-full border rounded-md px-3 py-2 text-sm">
    </div>

</div>

<!-- COST -->
<div>
    <label class="block text-sm font-semibold mb-1">Cost</label>
    <input type="number" step="0.01" name="cost"
           value="{{ old('cost', $activity->cost) }}"
           class="w-full border rounded-md px-3 py-2 text-sm">
</div>

<!-- DESCRIPTION -->
<div>
    <label class="block text-sm font-semibold mb-1">Description</label>
    <textarea name="description" rows="3"
              class="w-full border rounded-md px-3 py-2 text-sm">{{ old('description', $activity->description) }}</textarea>
</div>

<!-- BUTTONS -->
<div class="flex items-center space-x-3">

    <button type="submit"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            💾 Update Activity
    </button>

    <a href="/activities"
            class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
            ↩ Cancel
    </a>

</div>

</form>

@endsection