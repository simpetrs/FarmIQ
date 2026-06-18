@extends('layouts.app')

@section('title', 'Farms')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">🚜 Farms Management</h2>
        <p class="text-sm text-gray-500">Full farm records overview</p>
    </div>

    <div class="flex gap-2">

        <a href="/farms/export"
           class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
            ⬇ Export
        </a>

        <a href="/farms/create"
           class="px-3 py-2 text-sm bg-green-600 text-white rounded-md hover:bg-green-700">
            + Add Farm
        </a>

    </div>

</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif


<!-- FARM OVERVIEW CARDS -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">

    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Farms</p>
        <h2 class="text-lg font-bold text-green-700">
            {{ $totalFarms }}
        </h2>
    </div>

    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Active Farms</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ $activeFarms }}
        </h2>
    </div>

    <div class="bg-red-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Closed Farms</p>
        <h2 class="text-lg font-bold text-red-700">
            {{ $inactiveFarms }}
        </h2>
    </div>

    <!-- QUICK NAV (NO ADD BUTTON HERE - SAME AS UNITS STYLE REQUEST) -->
    <div class="bg-gray-50 p-3 rounded-lg shadow flex flex-col justify-center">

        <a href="/farms"
           class="text-sm font-semibold text-gray-700 hover:text-green-700">
            📋 View All Farms
        </a>

        <a href="/farms?status=Active"
           class="text-sm font-semibold text-blue-600 hover:text-blue-800 mt-1">
            🟢 Active Only
        </a>

        <a href="/farms?status=Closed"
           class="text-sm font-semibold text-red-600 hover:text-red-800 mt-1">
            🔴 Closed Only
        </a>

    </div>

</div>


<!-- SEARCH -->
<form method="GET" action="/farms"
      class="mb-4 flex items-center justify-end gap-2">

    <div class="relative w-full max-w-sm">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search farms..."
               class="w-full pl-9 pr-3 py-2 text-sm border rounded-md">

        <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
    </div>

    <button class="px-3 py-2 text-sm bg-gray-900 text-white rounded-md">
        Search
    </button>

    @if(request('search') || request('status'))
        <a href="/farms" class="px-3 py-2 text-sm border rounded-md">
            Reset
        </a>
    @endif

</form>


<!-- TABLE -->
<div class="bg-white shadow-lg rounded-lg overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-gray-100 text-gray-700 uppercase text-xs">
<tr>
    <th class="p-3 text-left">Name</th>
    <th class="p-3 text-left">Type</th>
    <th class="p-3 text-left">Location</th>
    <th class="p-3 text-left">Size</th>
    <th class="p-3 text-left">Unit</th>
    <th class="p-3 text-left">Description</th>
    <th class="p-3 text-left">Status</th>
    <th class="p-3 text-left">Created</th>
    <th class="p-3 text-center">Actions</th>
</tr>
</thead>

<tbody>

@forelse($farms as $farm)
<tr class="border-t hover:bg-gray-50">

    <td class="p-3 font-semibold text-green-700">
        {{ $farm->name }}
    </td>

    <td class="p-3 capitalize">{{ $farm->type ?? '-' }}</td>
    <td class="p-3">{{ $farm->location ?? '-' }}</td>
    <td class="p-3">{{ $farm->size ?? '-' }}</td>
    <td class="p-3">{{ $farm->unit_measure ?? '-' }}</td>

    <td class="p-3 max-w-xs truncate">
        {{ $farm->description ?? '-' }}
    </td>

    <td class="p-3">
        <span class="px-2 py-1 text-xs rounded-full
            {{ $farm->status === 'Active'
                ? 'bg-green-100 text-green-700'
                : 'bg-red-100 text-red-700' }}">
            {{ $farm->status }}
        </span>
    </td>

    <td class="p-3 text-gray-500 text-xs">
        {{ $farm->created_at->format('Y-m-d') }}
    </td>

    <!-- ACTIONS -->
    <td class="p-3 text-center space-x-2">

        <a href="/farms/{{ $farm->id }}"
           class="text-green-600 font-semibold">
            👁 View
        </a>

        <a href="/farms/{{ $farm->id }}/edit"
           class="text-blue-600 font-semibold">
            ✏️ Edit
        </a>

        <form action="/farms/{{ $farm->id }}" method="POST" class="inline">
            @csrf
            @method('DELETE')

            <button type="submit"
                    onclick="return confirm('Delete this farm?')"
                    class="text-red-600 font-semibold">
                🗑 Delete
            </button>
        </form>

        <a href="/farms/{{ $farm->id }}/toggle-status"
           class="text-yellow-600 font-semibold">
            🔄 {{ $farm->status === 'Active' ? 'Close' : 'Activate' }}
        </a>

    </td>

</tr>

@empty
<tr>
    <td colspan="9" class="p-6 text-center text-gray-500">
        No farms found
    </td>
</tr>
@endforelse

</tbody>

</table>

</div>


<!-- PAGINATION -->
<div class="mt-4 flex justify-end">
    {{ $farms->withQueryString()->links() }}
</div>

@endsection