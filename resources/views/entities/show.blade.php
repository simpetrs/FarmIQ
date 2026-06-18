@extends('layouts.app')

@section('title', 'Entity Profile')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">🐄 {{ $entity->name }}</h2>
        <p class="text-sm text-gray-500 capitalize">
            {{ $entity->type }} • {{ $entity->status }}
        </p>
    </div>

    <div class="flex gap-2">

        <a href="/entities/{{ $entity->id }}/edit"
           class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
            ✏️ Edit
        </a>

        <a href="/entities"
           class="px-3 py-2 text-sm border rounded-md">
            ⬅ Back
        </a>

    </div>

</div>

<!-- SUMMARY CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">

    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Status</p>
        <h2 class="text-lg font-bold text-green-700 capitalize">
            {{ $entity->status }}
        </h2>
    </div>

    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Farm</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ $entity->farm->name ?? 'N/A' }}
        </h2>
    </div>

    <div class="bg-gray-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Species</p>
        <h2 class="text-lg font-bold text-gray-700">
            {{ $entity->species ?? 'Not set' }}
        </h2>
    </div>

</div>

<!-- DETAILS -->
<div class="bg-white shadow rounded-lg p-4 mb-4">

    <h3 class="font-bold mb-2">📋 Entity Details</h3>

    <div class="grid grid-cols-2 gap-4 text-sm">

        <div>
            <p class="text-gray-500">Name</p>
            <p class="font-semibold">{{ $entity->name }}</p>
        </div>

        <div>
            <p class="text-gray-500">Type</p>
            <p class="font-semibold capitalize">{{ $entity->type }}</p>
        </div>

        <div>
            <p class="text-gray-500">Farm</p>
            <p class="font-semibold">{{ $entity->farm->name ?? 'N/A' }}</p>
        </div>

        <div>
            <p class="text-gray-500">Status</p>
            <p class="font-semibold capitalize">{{ $entity->status }}</p>
        </div>

    </div>

</div>

<!-- HEALTH HISTORY -->
<div class="bg-white shadow rounded-lg overflow-hidden">

    <div class="p-3 border-b font-bold">
        🩺 Health History
    </div>

    <table class="w-full text-sm">

        <thead class="bg-gray-100 text-left text-xs uppercase">
            <tr>
                <th class="p-3">Type</th>
                <th class="p-3">Condition</th>
                <th class="p-3">Severity</th>
                <th class="p-3">Date</th>
            </tr>
        </thead>

        <tbody>

            @forelse($entity->healthRecords ?? [] as $record)

            <tr class="border-t">
                <td class="p-3 capitalize">{{ $record->type }}</td>
                <td class="p-3">{{ $record->condition }}</td>
                <td class="p-3 capitalize">{{ $record->severity }}</td>
                <td class="p-3">{{ $record->record_date }}</td>
            </tr>

            @empty

            <tr>
                <td colspan="4" class="p-4 text-center text-gray-500">
                    No health records found for this entity
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection