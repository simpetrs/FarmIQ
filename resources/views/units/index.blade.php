@extends('layouts.app')

@section('title', 'Units')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">🌿 Units Management</h2>
        <p class="text-sm text-gray-500">Full units records overview</p>
    </div>

    <div class="flex gap-2">

        <a href="/units/export"
           class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
            ⬇ Export
        </a>

        <a href="/units/create"
           class="px-3 py-2 text-sm bg-green-600 text-white rounded-md hover:bg-green-700">
            + Add Unit
        </a>

    </div>

</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif


<!-- UNIT OVERVIEW CARDS -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">

    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Units</p>
        <h2 class="text-lg font-bold text-green-700">
            {{ $totalUnits ?? $units->total() }}
        </h2>
    </div>

    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Active Units</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ $activeUnits ?? 0 }}
        </h2>
    </div>

    <div class="bg-red-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Closed Units</p>
        <h2 class="text-lg font-bold text-red-700">
            {{ $closedUnits ?? 0 }}
        </h2>
    </div>

    <!-- QUICK NAV -->
    <div class="bg-gray-50 p-3 rounded-lg shadow flex flex-col justify-center">

        <a href="/units"
           class="text-sm font-semibold text-gray-700 hover:text-green-700">
            📋 View All Units
        </a>

        <a href="/units?status=Active"
           class="text-sm font-semibold text-blue-600 hover:text-blue-800 mt-1">
            🟢 Active Only
        </a>

        <a href="/units?status=Closed"
           class="text-sm font-semibold text-red-600 hover:text-red-800 mt-1">
            🔴 Closed Only
        </a>

    </div>

</div>


<!-- SEARCH -->
<form method="GET" action="/units"
      class="mb-4 flex items-center justify-end gap-2">

    <div class="relative w-full max-w-sm">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search units..."
               class="w-full pl-9 pr-3 py-2 text-sm border rounded-md">

        <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
    </div>

    <button class="px-3 py-2 text-sm bg-gray-900 text-white rounded-md">
        Search
    </button>

    @if(request('search') || request('status'))
        <a href="/units" class="px-3 py-2 text-sm border rounded-md">
            Reset
        </a>
    @endif

</form>


<!-- TABLE -->
<div class="bg-white shadow-lg rounded-lg overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-gray-100 text-gray-700 uppercase text-xs">
<tr>

    <th class="p-3 text-left">Farm</th>
    <th class="p-3 text-left">Name</th>
    <th class="p-3 text-left">Type</th>
    <th class="p-3 text-left">Category</th>
    <th class="p-3 text-left">Location</th>
    <th class="p-3 text-left">Manager</th>
    <th class="p-3 text-left">Qty</th>
    <th class="p-3 text-left">Size</th>
    <th class="p-3 text-left">Budget</th>
    <th class="p-3 text-left">Status</th>
    <th class="p-3 text-center">Actions</th>

</tr>
</thead>

<tbody>

@forelse($units as $unit)
<tr class="border-t hover:bg-gray-50">

    <td class="p-3 font-semibold text-green-700">
        {{ $unit->farm->name ?? 'No Farm' }}
    </td>

    <td class="p-3">{{ $unit->name }}</td>
    <td class="p-3 capitalize">{{ $unit->type }}</td>
    <td class="p-3">{{ $unit->category ?? '-' }}</td>
    <td class="p-3">{{ $unit->location ?? '-' }}</td>
    <td class="p-3">{{ $unit->manager ?? '-' }}</td>
    <td class="p-3">{{ $unit->quantity ?? '-' }}</td>

    <td class="p-3">
        {{ $unit->size ? $unit->size . ' ' . $unit->unit_measure : '-' }}
    </td>

    <td class="p-3">
        {{ $unit->budget ? number_format($unit->budget, 2) : '-' }}
    </td>

    <td class="p-3">
        <span class="px-2 py-1 text-xs rounded
            {{ $unit->status === 'Active'
                ? 'bg-green-200 text-green-800'
                : 'bg-red-200 text-red-800' }}">
            {{ $unit->status }}
        </span>
    </td>

    <td class="p-3 text-center space-x-2">

        <!-- VIEW -->
        <a href="/units/{{ $unit->id }}"
           class="text-green-600 font-semibold">
            👁 View
        </a>

        <!-- EDIT -->
        <a href="/units/{{ $unit->id }}/edit"
           class="text-blue-600 font-semibold">
            ✏️ Edit
        </a>

        <!-- DELETE -->
        <form action="/units/{{ $unit->id }}" method="POST" class="inline">
            @csrf
            @method('DELETE')

            <button type="submit"
                    onclick="return confirm('Delete this unit?')"
                    class="text-red-600 font-semibold">
                🗑 Delete
            </button>
        </form>

        <!-- TOGGLE -->
        <a href="/units/{{ $unit->id }}/toggle-status"
           class="text-yellow-600 font-semibold">
            🔄 {{ $unit->status === 'Active' ? 'Close' : 'Activate' }}
        </a>

    </td>

</tr>

@empty
<tr>
    <td colspan="11" class="p-4 text-center text-gray-500">
        No units found
    </td>
</tr>
@endforelse

</tbody>

</table>

</div>


<!-- PAGINATION -->
<div class="mt-4 flex justify-end">
    {{ $units->withQueryString()->links() }}
</div>

@endsection