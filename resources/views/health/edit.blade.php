@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="text-2xl font-bold">✏️ Edit Health Record</h2>
    <p class="text-sm text-gray-500">Update medical or agricultural record</p>
</div>

<div class="bg-white shadow rounded-lg p-5">

    <form method="POST" action="/health/{{ $record->id }}" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- ENTITY -->
        <div>
            <label class="text-sm font-medium">Entity</label>
            <select name="agri_entity_id" class="w-full border rounded p-2">
                @foreach($entities as $entity)
                    <option value="{{ $entity->id }}"
                        {{ $record->agri_entity_id == $entity->id ? 'selected' : '' }}>
                        {{ $entity->name }} ({{ $entity->type }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- TYPE -->
        <div>
            <label class="text-sm font-medium">Type</label>
            <select name="type" class="w-full border rounded p-2">
                <option value="disease" {{ $record->type == 'disease' ? 'selected' : '' }}>Disease</option>
                <option value="treatment" {{ $record->type == 'treatment' ? 'selected' : '' }}>Treatment</option>
                <option value="vaccination" {{ $record->type == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                <option value="inspection" {{ $record->type == 'inspection' ? 'selected' : '' }}>Inspection</option>
                <option value="death" {{ $record->type == 'death' ? 'selected' : '' }}>Death</option>
            </select>
        </div>

        <!-- CONDITION -->
        <div>
            <label class="text-sm font-medium">Condition</label>
            <input type="text" name="condition"
                   value="{{ $record->condition }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- ACTION -->
        <div>
            <label class="text-sm font-medium">Action Taken</label>
            <textarea name="action_taken"
                      class="w-full border rounded p-2">{{ $record->action_taken }}</textarea>
        </div>

        <!-- DATE -->
        <div>
            <label class="text-sm font-medium">Date</label>
            <input type="date" name="record_date"
                   value="{{ $record->record_date }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- SEVERITY -->
        <div>
            <label class="text-sm font-medium">Severity</label>
            <select name="severity" class="w-full border rounded p-2">
                <option value="low" {{ $record->severity == 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ $record->severity == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ $record->severity == 'high' ? 'selected' : '' }}>High</option>
                <option value="critical" {{ $record->severity == 'critical' ? 'selected' : '' }}>Critical</option>
            </select>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Update Record
            </button>

            <a href="/health"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection