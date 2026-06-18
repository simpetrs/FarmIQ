@extends('layouts.app')

@section('title', 'Unit Details')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">🌱 Unit Details</h2>
        <p class="text-sm text-gray-500">
            {{ $unit->name ?? 'Unnamed Unit' }}
        </p>
    </div>

    <div class="flex gap-2">

        <a href="/units/{{ $unit->id }}/edit"
           class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
            ✏️ Edit
        </a>

        <a href="/units"
           class="px-3 py-2 text-sm border rounded-md">
            ⬅ Back
        </a>

    </div>

</div>

<!-- SUMMARY CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">

    <!-- TYPE -->
    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Type</p>
        <h2 class="text-lg font-bold text-green-700">
            {{ $unit->type ?? '-' }}
        </h2>
    </div>

    <!-- CATEGORY -->
    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Category</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ $unit->category ?? '-' }}
        </h2>
    </div>

    <!-- FARM -->
    <div class="bg-gray-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Farm</p>
        <h2 class="text-lg font-bold text-gray-700">
            {{ optional($unit->farm)->name ?? 'No Farm Assigned' }}
        </h2>
    </div>

</div>

<!-- DETAILS -->
<div class="bg-white shadow rounded-lg p-5">

    <h3 class="font-bold mb-3">📋 Unit Details</h3>

    <div class="space-y-3 text-sm">

        <!-- NAME -->
        <div>
            <p class="text-gray-500">Unit Name</p>
            <p class="font-semibold">{{ $unit->name ?? '-' }}</p>
        </div>

        <!-- TYPE -->
        <div>
            <p class="text-gray-500">Type</p>
            <p class="font-semibold">{{ $unit->type ?? '-' }}</p>
        </div>

        <!-- CATEGORY -->
        <div>
            <p class="text-gray-500">Category</p>
            <p class="font-semibold">{{ $unit->category ?? '-' }}</p>
        </div>

        <!-- LOCATION -->
        <div>
            <p class="text-gray-500">Location</p>
            <p class="font-semibold">{{ $unit->location ?? '-' }}</p>
        </div>

        <!-- MANAGER -->
        <div>
            <p class="text-gray-500">Manager</p>
            <p class="font-semibold">{{ $unit->manager ?? '-' }}</p>
        </div>

        <!-- QUANTITY -->
        <div>
            <p class="text-gray-500">Quantity</p>
            <p class="font-semibold">{{ $unit->quantity ?? 0 }}</p>
        </div>

        <!-- SIZE -->
        <div>
            <p class="text-gray-500">Size</p>
            <p class="font-semibold">
                {{ $unit->size ?? 0 }} {{ $unit->unit_measure ?? '' }}
            </p>
        </div>

        <!-- BUDGET -->
        <div>
            <p class="text-gray-500">Budget</p>
            <p class="font-semibold">
                {{ number_format($unit->budget ?? 0, 2) }}
            </p>
        </div>

        <!-- STATUS -->
        <div>
            <p class="text-gray-500">Status</p>
            <p class="font-semibold">
                @if(($unit->status ?? '') === 'Active')
                    <span class="text-green-600">Active</span>
                @else
                    <span class="text-red-600">Closed</span>
                @endif
            </p>
        </div>

        <!-- START DATE -->
        <div>
            <p class="text-gray-500">Start Date</p>
            <p class="font-semibold">
                {{ $unit->start_date ? \Carbon\Carbon::parse($unit->start_date)->format('Y-m-d') : '-' }}
            </p>
        </div>

        <!-- END DATE -->
        <div>
            <p class="text-gray-500">Expected End Date</p>
            <p class="font-semibold">
                {{ $unit->expected_end_date ? \Carbon\Carbon::parse($unit->expected_end_date)->format('Y-m-d') : '-' }}
            </p>
        </div>

        <!-- NOTES -->
        <div>
            <p class="text-gray-500">Notes</p>
            <p class="font-semibold">
                {{ $unit->notes ?? '-' }}
            </p>
        </div>

    </div>

</div>

@endsection