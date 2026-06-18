@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="text-2xl font-bold">✏️ Edit Entity</h2>
    <p class="text-sm text-gray-500">Update agricultural entity details</p>
</div>

<div class="bg-white shadow rounded-lg p-5">

    <form method="POST" action="/entities/{{ $entity->id }}" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- FARM -->
        <div>
            <label class="text-sm font-medium">Farm</label>
            <select name="farm_id" class="w-full border rounded p-2">
                @foreach($farms as $farm)
                    <option value="{{ $farm->id }}"
                        {{ $entity->farm_id == $farm->id ? 'selected' : '' }}>
                        {{ $farm->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- TYPE -->
        <div>
            <label class="text-sm font-medium">Type</label>
            <select name="type" class="w-full border rounded p-2">
                <option value="animal" {{ $entity->type == 'animal' ? 'selected' : '' }}>Animal</option>
                <option value="bird" {{ $entity->type == 'bird' ? 'selected' : '' }}>Bird</option>
                <option value="plant" {{ $entity->type == 'plant' ? 'selected' : '' }}>Plant</option>
            </select>
        </div>

        <!-- NAME -->
        <div>
            <label class="text-sm font-medium">Name</label>
            <input type="text" name="name"
                   value="{{ $entity->name }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- SPECIES -->
        <div>
            <label class="text-sm font-medium">Species</label>
            <input type="text" name="species"
                   value="{{ $entity->species }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- STATUS -->
        <div>
            <label class="text-sm font-medium">Status</label>
            <select name="status" class="w-full border rounded p-2">
                <option value="healthy" {{ $entity->status == 'healthy' ? 'selected' : '' }}>Healthy</option>
                <option value="sick" {{ $entity->status == 'sick' ? 'selected' : '' }}>Sick</option>
                <option value="quarantined" {{ $entity->status == 'quarantined' ? 'selected' : '' }}>Quarantined</option>
                <option value="dead" {{ $entity->status == 'dead' ? 'selected' : '' }}>Dead</option>
            </select>
        </div>

        
        <!-- ACTION BUTTONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Update Entity
            </button>

            <a href="/entities"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection