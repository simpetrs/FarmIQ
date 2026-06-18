@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="text-2xl font-bold">➕ Add Health Record</h2>
    <p class="text-sm text-gray-500">Log disease, treatment or vaccination</p>
</div>

<div class="bg-white shadow rounded-lg p-5">

    <form method="POST" action="/health" class="space-y-4">
        @csrf

        <div>
            <label class="text-sm font-medium">Entity</label>
            <select name="agri_entity_id" class="w-full border rounded p-2">
                @foreach($entities as $entity)
                    <option value="{{ $entity->id }}">
                        {{ $entity->name }} ({{ $entity->type }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm font-medium">Type</label>
            <select name="type" class="w-full border rounded p-2">
                <option value="disease">Disease</option>
                <option value="treatment">Treatment</option>
                <option value="vaccination">Vaccination</option>
                <option value="inspection">Inspection</option>
                <option value="death">Death</option>
            </select>
        </div>

        <div>
            <label class="text-sm font-medium">Condition</label>
            <input type="text" name="condition"
                   class="w-full border rounded p-2"
                   placeholder="e.g. FMD, Mastitis, Pest attack">
        </div>

        <div>
            <label class="text-sm font-medium">Action Taken</label>
            <textarea name="action_taken"
                      class="w-full border rounded p-2"></textarea>
        </div>

        <div>
            <label class="text-sm font-medium">Date</label>
            <input type="date" name="record_date"
                   class="w-full border rounded p-2">
        </div>

        <div>
            <label class="text-sm font-medium">Severity</label>
            <select name="severity" class="w-full border rounded p-2">
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
                <option value="critical">Critical</option>
            </select>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Save Record
            </button>

            <a href="/health"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection