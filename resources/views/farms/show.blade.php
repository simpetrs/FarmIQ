@extends('layouts.app')

@section('title', $farm->name . ' - Farm Details')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-start mb-6">

    <div>
        <h1 class="text-2xl font-bold text-green-700">
            🚜 {{ $farm->name }}
        </h1>
        <p class="text-sm text-gray-500">
            {{ $farm->location ?? 'No location set' }} • {{ $farm->type ?? 'Farm' }}
        </p>
    </div>

    <a href="/farms" class="text-sm text-gray-600 hover:underline">
        ← Back to Farms
    </a>

</div>

<!-- FARM KPI CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    <div class="bg-white p-4 rounded shadow">
        <p class="text-xs text-gray-500">Total Units</p>
        <h2 class="text-xl font-bold">{{ $totalUnits }}</h2>
    </div>

    <div class="bg-green-50 p-4 rounded shadow">
        <p class="text-xs text-gray-500">Active Units</p>
        <h2 class="text-xl font-bold text-green-600">{{ $activeUnits }}</h2>
    </div>

    <div class="bg-red-50 p-4 rounded shadow">
        <p class="text-xs text-gray-500">Closed Units</p>
        <h2 class="text-xl font-bold text-red-600">{{ $closedUnits }}</h2>
    </div>

</div>

<!-- FARM INFO SECTION -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    <!-- DETAILS -->
    <div class="bg-white p-4 rounded shadow">

        <h3 class="font-semibold mb-3">📋 Farm Details</h3>

        <ul class="text-sm space-y-2 text-gray-600">

            <li><strong>Type:</strong> {{ $farm->type ?? '-' }}</li>
            <li><strong>Location:</strong> {{ $farm->location ?? '-' }}</li>
            <li><strong>Size:</strong> {{ $farm->size ?? '-' }} {{ $farm->unit_measure ?? '' }}</li>
            <li><strong>Status:</strong> {{ $farm->status }}</li>
            <li><strong>Created:</strong> {{ $farm->created_at->format('Y-m-d') }}</li>

        </ul>

    </div>

    <!-- DESCRIPTION -->
    <div class="bg-white p-4 rounded shadow">

        <h3 class="font-semibold mb-3">📝 Description</h3>

        <p class="text-sm text-gray-600">
            {{ $farm->description ?? 'No description provided.' }}
        </p>

    </div>

</div>

<!-- UNITS UNDER THIS FARM -->
<div class="bg-white p-4 rounded shadow">

    <div class="flex justify-between items-center mb-3">

        <h3 class="font-semibold">🌿 Units under this Farm</h3>

        <a href="/units/create"
           class="text-sm bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
            + Add Unit
        </a>

    </div>

    <table class="w-full text-sm">

        <thead class="bg-gray-100 text-xs uppercase">
            <tr>
                <th class="p-2 text-left">Name</th>
                <th class="p-2 text-left">Type</th>
                <th class="p-2 text-left">Qty</th>
                <th class="p-2 text-left">Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($farm->units as $unit)
                <tr class="border-t">

                    <td class="p-2 font-semibold">{{ $unit->name }}</td>
                    <td class="p-2">{{ $unit->type }}</td>
                    <td class="p-2">{{ $unit->quantity ?? '-' }}</td>

                    <td class="p-2">
                        <span class="text-xs px-2 py-1 rounded
                            {{ $unit->status === 'Active'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-red-100 text-red-700' }}">
                            {{ $unit->status }}
                        </span>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-4 text-center text-gray-500">
                        No units assigned to this farm yet.
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

</div>

<!-- RECENT UNITS -->
<div class="mt-6 bg-white p-4 rounded shadow">

    <h3 class="font-semibold mb-3">🧾 Recent Activity (Units)</h3>

    <ul class="text-sm space-y-2 text-gray-600">

        @forelse($recentUnits as $unit)
            <li>
                🌱 {{ $unit->name }} created in {{ $unit->type }}
            </li>
        @empty
            <li>No recent activity</li>
        @endforelse

    </ul>

</div>

@endsection