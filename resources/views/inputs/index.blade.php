@extends('layouts.app')

@section('title', 'Inputs')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">📦 Inputs Management</h2>
        <p class="text-sm text-gray-500">Track farm inputs and supplies</p>
    </div>

    <a href="/inputs/create"
       class="px-3 py-2 text-sm bg-green-600 text-white rounded-md hover:bg-green-700">
        + Add Input
    </a>

</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif


<!-- SUMMARY CARDS -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">

    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Inputs</p>
        <h2 class="text-lg font-bold text-green-700">
            {{ $inputs->count() }}
        </h2>
    </div>

    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Cost</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ number_format($inputs->sum('total_cost'), 2) }}
        </h2>
    </div>

    <div class="bg-gray-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Suppliers</p>
        <h2 class="text-lg font-bold text-gray-700">
            {{ $inputs->pluck('supplier')->unique()->count() }}
        </h2>
    </div>

    <div class="bg-yellow-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Input Types</p>
        <h2 class="text-lg font-bold text-yellow-700">
            {{ $inputs->pluck('type')->unique()->count() }}
        </h2>
    </div>

</div>


<!-- TABLE -->
<div class="bg-white shadow-lg rounded-lg overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-gray-100 text-gray-700 uppercase text-xs">
<tr>
    <th class="p-3 text-left">Farm</th>
    <th class="p-3 text-left">Name</th>
    <th class="p-3 text-left">Type</th>
    <th class="p-3 text-left">Category</th>
    <th class="p-3 text-left">Quantity</th>
    <th class="p-3 text-left">Unit Cost</th>
    <th class="p-3 text-left">Total Cost</th>
    <th class="p-3 text-left">Supplier</th>
    <th class="p-3 text-left">Date</th>
    <th class="p-3 text-center">Actions</th>
</tr>
</thead>

<tbody>

@forelse($inputs as $input)

<tr class="border-t hover:bg-gray-50">

    <td class="p-3 font-semibold text-green-700">
        {{ $input->farm->name ?? 'No Farm' }}
    </td>

    <td class="p-3 font-medium">
        {{ $input->name }}
    </td>

    <td class="p-3 capitalize">
        {{ $input->type }}
    </td>

    <td class="p-3 capitalize">
        {{ $input->category ?? '-' }}
    </td>

    <td class="p-3">
        {{ $input->quantity }}
    </td>

    <td class="p-3">
        {{ number_format($input->unit_cost, 2) }}
    </td>

    <td class="p-3 font-semibold text-blue-700">
        {{ number_format($input->total_cost, 2) }}
    </td>

    <td class="p-3">
        {{ $input->supplier ?? '-' }}
    </td>

    <td class="p-3">
        {{ $input->created_at->format('Y-m-d') }}
    </td>

    <td class="p-3 text-center space-x-2">

        <a href="/inputs/{{ $input->id }}"
           class="text-green-600 font-semibold">
            👁 View
        </a>

        <a href="/inputs/{{ $input->id }}/edit"
           class="text-blue-600 font-semibold">
            ✏️ Edit
        </a>

        <form action="/inputs/{{ $input->id }}" method="POST" class="inline">
            @csrf
            @method('DELETE')

            <button type="submit"
                    onclick="return confirm('Delete this input?')"
                    class="text-red-600 font-semibold">
                🗑 Delete
            </button>

        </form>

    </td>

</tr>

@empty

<tr>
    <td colspan="10" class="p-4 text-center text-gray-500">
        No inputs found
    </td>
</tr>

@endforelse

</tbody>

</table>

</div>

@endsection