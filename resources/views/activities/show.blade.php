@extends('layouts.app')

@section('title', 'Activity Details')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">📋 Activity Details</h2>
        <p class="text-sm text-gray-500">
            Full activity record overview
        </p>
    </div>

    <div class="flex gap-2">

        <a href="/activities"
           class="px-3 py-2 text-sm border rounded-md hover:bg-gray-100">
            ← Back
        </a>

        <a href="/activities/{{ $activity->id }}/edit"
           class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
            ✏️ Edit
        </a>

    </div>

</div>

<!-- STATUS CARD (same style as units/farms badges) -->
<div class="mb-4">

    <span class="px-3 py-1 text-xs rounded-full
        {{ $activity->status == 'completed' ? 'bg-green-100 text-green-700' : '' }}
        {{ $activity->status == 'in_progress' ? 'bg-yellow-100 text-yellow-700' : '' }}
        {{ $activity->status == 'planned' ? 'bg-blue-100 text-blue-700' : '' }}">
        {{ strtoupper($activity->status) }}
    </span>

</div>

<!-- GRID (same layout style as units/farms show pages) -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <!-- FARM INFO -->
    <div class="bg-white shadow rounded-lg p-4">

        <h3 class="font-bold text-gray-700 mb-3">🚜 Farm Details</h3>

        <p class="mb-2">
            <span class="text-gray-500 text-sm">Farm:</span><br>
            <span class="font-semibold text-green-700">
                {{ $activity->farm->name ?? '-' }}
            </span>
        </p>

        <p>
            <span class="text-gray-500 text-sm">Unit:</span><br>
            <span class="font-semibold">
                {{ $activity->unit->name ?? '-' }}
            </span>
        </p>

    </div>

    <!-- ACTIVITY INFO -->
    <div class="bg-white shadow rounded-lg p-4">

        <h3 class="font-bold text-gray-700 mb-3">📋 Activity Info</h3>

        <p class="mb-2">
            <span class="text-gray-500 text-sm">Type:</span><br>
            <span class="font-semibold">
                {{ $activity->type }}
            </span>
        </p>

        <p class="mb-2">
            <span class="text-gray-500 text-sm">Category:</span><br>
            {{ $activity->category ?? '-' }}
        </p>

        <p>
            <span class="text-gray-500 text-sm">Date:</span><br>
            {{ $activity->activity_date }}
        </p>

    </div>

    <!-- OUTPUT -->
    <div class="bg-white shadow rounded-lg p-4">

        <h3 class="font-bold text-gray-700 mb-3">📊 Output</h3>

        <p class="mb-2">
            <span class="text-gray-500 text-sm">Quantity:</span><br>
            {{ $activity->quantity ?? '-' }} {{ $activity->unit_of_measure }}
        </p>

        <p>
            <span class="text-gray-500 text-sm">Cost:</span><br>
            <span class="font-semibold">
                {{ $activity->cost ? number_format($activity->cost, 2) : '-' }}
            </span>
        </p>

    </div>

    <!-- DESCRIPTION -->
    <div class="bg-white shadow rounded-lg p-4">

        <h3 class="font-bold text-gray-700 mb-3">📝 Description</h3>

        <p class="text-gray-600">
            {{ $activity->description ?? 'No description provided' }}
        </p>

    </div>

</div>

@endsection