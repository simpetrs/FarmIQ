@extends('layouts.app')

@section('title', 'Health')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">🩺 Health Records</h2>
        <p class="text-sm text-gray-500">Disease, treatment & vaccination tracking</p>
    </div>

    <div class="flex gap-2">

        <a href="/health/create"
           class="px-3 py-2 text-sm bg-green-600 text-white rounded-md hover:bg-green-700">
            + Add Record
        </a>

    </div>

</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif


<!-- HEALTH CARDS -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">

    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Records</p>
        <h2 class="text-lg font-bold text-green-700">
            {{ $records->count() }}
        </h2>
    </div>

    <div class="bg-red-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Critical Cases</p>
        <h2 class="text-lg font-bold text-red-700">
            {{ $records->where('severity','critical')->count() }}
        </h2>
    </div>

    <div class="bg-yellow-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">High Severity</p>
        <h2 class="text-lg font-bold text-yellow-700">
            {{ $records->where('severity','high')->count() }}
        </h2>
    </div>

    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Vaccinations</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ $records->where('type','vaccination')->count() }}
        </h2>
    </div>

</div>


<!-- TABLE -->
<div class="bg-white shadow-lg rounded-lg overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-gray-100 text-gray-700 uppercase text-xs">
<tr>

    <th class="p-3 text-left">Entity</th>
    <th class="p-3 text-left">Type</th>
    <th class="p-3 text-left">Condition</th>
    <th class="p-3 text-left">Severity</th>
    <th class="p-3 text-left">Date</th>
    <th class="p-3 text-center">Actions</th>

</tr>
</thead>

<tbody>

@forelse($records as $record)

<tr class="border-t hover:bg-gray-50">

    <td class="p-3 font-semibold text-green-700">
        {{ $record->entity->name ?? 'N/A' }}
    </td>

    <td class="p-3 capitalize">{{ $record->type }}</td>

    <td class="p-3">{{ $record->condition }}</td>

    <td class="p-3">
        <span class="px-2 py-1 text-xs rounded
            {{ $record->severity === 'low'
                ? 'bg-green-200 text-green-800'
                : ($record->severity === 'medium'
                ? 'bg-yellow-200 text-yellow-800'
                : ($record->severity === 'high'
                ? 'bg-orange-200 text-orange-800'
                : 'bg-red-200 text-red-800')) }}">
            {{ $record->severity }}
        </span>
    </td>

    <td class="p-3">{{ $record->record_date }}</td>

    <td class="p-3 text-center space-x-2">

        <a href="/health/{{ $record->id }}"
           class="text-green-600 font-semibold">
            👁 View
        </a>

        <a href="/health/{{ $record->id }}/edit"
           class="text-blue-600 font-semibold">
            ✏️ Edit
        </a>

        <form action="/health/{{ $record->id }}" method="POST" class="inline">
            @csrf
            @method('DELETE')

            <button type="submit"
                    onclick="return confirm('Archive this record?')"
                    class="text-red-600 font-semibold">
                🗑 Archive
            </button>

        </form>

    </td>

</tr>

@empty
<tr>
    <td colspan="6" class="p-4 text-center text-gray-500">
        No health records found
    </td>
</tr>
@endforelse

</tbody>

</table>

</div>

@endsection