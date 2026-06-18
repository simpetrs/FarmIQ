@extends('layouts.app')

@section('title', 'Suppliers Management')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-start mb-6">

    <div>
        <h1 class="text-2xl font-bold">🚚 Suppliers Intelligence</h1>

        <p class="text-gray-500 text-sm">
            Supplier tracking, procurement & vendor management
        </p>
    </div>

    <a href="/suppliers/create"
       class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700">
        + Add Supplier
    </a>

</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif

<!-- KPI ROW -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    <!-- TOTAL -->
    <div class="bg-white p-4 rounded-lg shadow">

        <p class="text-xs text-gray-500">
            Total Suppliers
        </p>

        <h2 class="text-xl font-bold text-blue-600">
            {{ $suppliers->count() }}
        </h2>

    </div>

    <!-- ACTIVE -->
    <div class="bg-white p-4 rounded-lg shadow">

        <p class="text-xs text-gray-500">
            Active Suppliers
        </p>

        <h2 class="text-xl font-bold text-green-600">
            {{ $suppliers->where('status', 'active')->count() }}
        </h2>

    </div>

    <!-- INACTIVE -->
    <div class="bg-white p-4 rounded-lg shadow">

        <p class="text-xs text-gray-500">
            Inactive Suppliers
        </p>

        <h2 class="text-xl font-bold text-red-600">
            {{ $suppliers->where('status', 'inactive')->count() }}
        </h2>

    </div>

</div>

<!-- TABLE -->
<div class="bg-white shadow rounded-lg overflow-hidden">

    <!-- TABLE HEADER -->
    <div class="p-4 border-b flex justify-between items-center">

        <h3 class="font-semibold text-gray-700">
            Suppliers List
        </h3>

        <span class="text-xs text-gray-500">
            Live supplier monitoring
        </span>

    </div>

    <table class="w-full text-sm">

        <thead class="bg-gray-100 text-left text-gray-600">

            <tr>
                <th class="p-3">Supplier</th>
                <th class="p-3">Contact</th>
                <th class="p-3">Email</th>
                <th class="p-3">Location</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-right">Actions</th>
            </tr>

        </thead>

        <tbody>

            @forelse($suppliers as $supplier)

                <tr class="border-b hover:bg-gray-50">

                    <!-- NAME -->
                    <td class="p-3 font-semibold text-gray-700">
                        {{ $supplier->name }}
                    </td>

                    <!-- CONTACT -->
                    <td class="p-3 text-gray-600">
                        {{ $supplier->contact ?? '-' }}
                    </td>

                    <!-- EMAIL -->
                    <td class="p-3 text-gray-600">
                        {{ $supplier->email ?? '-' }}
                    </td>

                    <!-- LOCATION -->
                    <td class="p-3 text-gray-600">
                        {{ $supplier->location ?? '-' }}
                    </td>

                    <!-- STATUS -->
                    <td class="p-3">

                        @if($supplier->status == 'active')

                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">
                                Active
                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">
                                Inactive
                            </span>

                        @endif

                    </td>

                    <!-- ACTIONS -->
                    <td class="p-3 text-right space-x-2">

                        <a href="/suppliers/{{ $supplier->id }}/edit"
                           class="text-blue-600 hover:underline">
                            Edit
                        </a>

                        <form action="/suppliers/{{ $supplier->id }}"
                              method="POST"
                              class="inline">

                            @csrf
                            @method('DELETE')

                            <button class="text-red-600 hover:underline"
                                    onclick="return confirm('Delete supplier?')">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6"
                        class="p-6 text-center text-gray-400">

                        No suppliers found

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection