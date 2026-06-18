@extends('layouts.app')

@section('title', 'Health Record')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">🩺 Health Record</h2>
        <p class="text-sm text-gray-500">
            {{ $record->entity->name ?? 'Unknown Entity' }}
        </p>
    </div>

    <div class="flex gap-2">

        <a href="/health/{{ $record->id }}/edit"
           class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
            ✏️ Edit
        </a>

        <a href="/health"
           class="px-3 py-2 text-sm border rounded-md">
            ⬅ Back
        </a>

    </div>

</div>

<!-- SUMMARY -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">

    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Type</p>
        <h2 class="text-lg font-bold text-green-700 capitalize">
            {{ $record->type }}
        </h2>
    </div>

    <div class="bg-red-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Severity</p>
        <h2 class="text-lg font-bold text-red-700 capitalize">
            {{ $record->severity }}
        </h2>
    </div>

    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Date</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ $record->record_date }}
        </h2>
    </div>

</div>

<!-- DETAILS -->
<div class="bg-white shadow rounded-lg p-5">

    <h3 class="font-bold mb-3">📋 Record Details</h3>

    <div class="space-y-3 text-sm">

        <div>
            <p class="text-gray-500">Entity</p>
            <p class="font-semibold">
                {{ $record->entity->name ?? 'N/A' }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Condition</p>
            <p class="font-semibold">
                {{ $record->condition }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Action Taken</p>
            <p class="font-semibold">
                {{ $record->action_taken ?? '-' }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Notes</p>
            <p class="font-semibold">
                {{ $record->notes ?? '-' }}
            </p>
        </div>

    </div>

</div>

@endsection