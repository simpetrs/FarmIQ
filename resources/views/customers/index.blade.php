@extends('layouts.app')

@section('title', 'Customers Management')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-start mb-6">

    <div>
        <h1 class="text-2xl font-bold">👥 Customers Intelligence</h1>

        <p class="text-gray-500 text-sm">
            Customer tracking, sales relationships & farm client management
        </p>
    </div>

    <a href="/customers/create"
       class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700">
        + Add Customer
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
            Total Customers
        </p>

        <h2 class="text-xl font-bold text-blue-600">
            {{ $customers->total() }}
        </h2>

    </div>

    <!-- ACTIVE -->
    <div class="bg-white p-4 rounded-lg shadow">

        <p class="text-xs text-gray-500">
            Active Customers
        </p>

        <h2 class="text-xl font-bold text-green-600">
            {{ $customers->where('status', 'Active')->count() }}
        </h2>

    </div>

    <!-- INACTIVE -->
    <div class="bg-white p-4 rounded-lg shadow">

        <p class="text-xs text-gray-500">
            Inactive Customers
        </p>

        <h2 class="text-xl font-bold text-red-600">
            {{ $customers->where('status', 'Inactive')->count() }}
        </h2>

    </div>

</div>

<!-- TABLE -->
<div class="bg-white shadow rounded-lg overflow-hidden">

    <!-- TABLE HEADER -->
    <div class="p-4 border-b flex justify-between items-center">

        <h3 class="font-semibold text-gray-700">
            Customers List
        </h3>

        <span class="text-xs text-gray-500">
            Live customer intelligence
        </span>

    </div>

    <table class="w-full text-sm">

        <thead class="bg-gray-100 text-left text-gray-600">

            <tr>
                <th class="p-3">Customer</th>
                <th class="p-3">Contact</th>
                <th class="p-3">Email</th>
                <th class="p-3">Type</th>
                <th class="p-3">Location</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-right">Actions</th>
            </tr>

        </thead>

        <tbody>

            @forelse($customers as $customer)

                <tr class="border-b hover:bg-gray-50">

                    <!-- NAME -->
                    <td class="p-3 font-semibold text-gray-700">
                        {{ $customer->name }}
                    </td>

                    <!-- CONTACT -->
                    <td class="p-3 text-gray-600">
                        {{ $customer->phone ?? '-' }}
                    </td>

                    <!-- EMAIL -->
                    <td class="p-3 text-gray-600">
                        {{ $customer->email ?? '-' }}
                    </td>

                    <!-- TYPE -->
                    <td class="p-3 text-gray-600">
                        {{ $customer->customer_type }}
                    </td>

                    <!-- LOCATION -->
                    <td class="p-3 text-gray-600">
                        {{ $customer->location ?? '-' }}
                    </td>

                    <!-- STATUS -->
                    <td class="p-3">

                        @if($customer->status == 'Active')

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

                        <a href="/customers/{{ $customer->id }}/edit"
                           class="text-blue-600 hover:underline">
                            Edit
                        </a>

                        <form action="/customers/{{ $customer->id }}"
                              method="POST"
                              class="inline">

                            @csrf
                            @method('DELETE')

                            <button class="text-red-600 hover:underline"
                                    onclick="return confirm('Delete customer?')">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7"
                        class="p-6 text-center text-gray-400">

                        No customers found

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection