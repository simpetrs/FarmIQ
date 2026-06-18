@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="text-2xl font-bold">➕ Add Entity</h2>
    <p class="text-sm text-gray-500">Register animals, birds, or plants</p>
</div>

<div class="bg-white shadow rounded-lg p-5">

    <form method="POST" action="/entities" class="space-y-4">
        @csrf

        <div>
            <label class="text-sm font-medium">Farm</label>
            <select name="farm_id" class="w-full border rounded p-2">
                @foreach($farms as $farm)
                    <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm font-medium">Type</label>
            <select name="type" class="w-full border rounded p-2">
                <option value="animal">Animal</option>
                <option value="bird">Bird</option>
                <option value="plant">Plant</option>
            </select>
        </div>

        <div>
            <label class="text-sm font-medium">Name</label>
            <input type="text" name="name"
                   class="w-full border rounded p-2"
                   placeholder="e.g Cow-001, Maize Field A">
        </div>

        <div>
            <label class="text-sm font-medium">Species (optional)</label>
            <input type="text" name="species"
                   class="w-full border rounded p-2">
        </div>

        <div class="pt-2">
            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
               💾  Save Entity
            </button>

            <a href="/entities"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ↩ Cancel
            </a>
        </div>

    </form>

</div>

@endsection