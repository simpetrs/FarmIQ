@extends('layouts.app')

@section('title', 'Input Details')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">📦 Input Record</h2>
        <p class="text-sm text-gray-500">
            {{ $input->name }}
        </p>
    </div>

    <div class="flex gap-2">

        <a href="/inputs/{{ $input->id }}/edit"
           class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
            ✏️ Edit
        </a>

        <a href="/inputs"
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
            {{ $input->type }}
        </h2>
    </div>

    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Cost</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ number_format($input->total_cost, 2) }}
        </h2>
    </div>

    <div class="bg-gray-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Supplier</p>
        <h2 class="text-lg font-bold text-gray-700">
            {{ $input->supplier ?? '-' }}
        </h2>
    </div>

</div>

<!-- DETAILS -->
<div class="bg-white shadow rounded-lg p-5">

    <h3 class="font-bold mb-3">📋 Input Details</h3>

    <div class="space-y-3 text-sm">

        <!-- FARM -->
        <div>
            <p class="text-gray-500">Farm</p>
            <p class="font-semibold">
                {{ $input->farm->name ?? 'N/A' }}
            </p>
        </div>

        <!-- NAME -->
        <div>
            <p class="text-gray-500">Name</p>
            <p class="font-semibold">
                {{ $input->name }}
            </p>
        </div>

        <!-- QUANTITY -->
        <div>
            <p class="text-gray-500">Quantity</p>
            <p class="font-semibold">
                {{ $input->quantity }} {{ $input->unit }}
            </p>
        </div>

        <!-- UNIT COST -->
        <div>
            <p class="text-gray-500">Unit Cost</p>
            <p class="font-semibold">
                {{ number_format($input->unit_cost, 2) }}
            </p>
        </div>

        <!-- PURCHASE DATE -->
        <div>
            <p class="text-gray-500">Purchase Date</p>
            <p class="font-semibold">
                {{ $input->purchase_date ?? '-' }}
            </p>
        </div>

        <!-- NOTES -->
        <div>
            <p class="text-gray-500">Notes</p>
            <p class="font-semibold">
                {{ $input->notes ?? '-' }}
            </p>
        </div>

    </div>

</div>

@endsection