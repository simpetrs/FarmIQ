@extends('layouts.app')

@section('title', 'Sales Intelligence')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-start mb-6">

    <div>
        <h1 class="text-2xl font-bold">💰 Sales Intelligence</h1>

        <p class="text-gray-500 text-sm">
            Revenue monitoring, customer transactions & farm sales performance tracking
        </p>
    </div>

    <a href="{{ route('sales.create') }}"
       class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700">
        + Record Sale
    </a>

</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif

<!-- KPI ROW -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

    <div class="bg-white p-4 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Transactions</p>
        <h2 class="text-xl font-bold text-blue-600">
            {{ number_format($totalSales) }}
        </h2>
    </div>

    <div class="bg-white p-4 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Revenue</p>
        <h2 class="text-xl font-bold text-green-600">
            UGX {{ number_format($totalRevenue) }}
        </h2>
    </div>

    <div class="bg-white p-4 rounded-lg shadow">
        <p class="text-xs text-gray-500">Paid Revenue</p>
        <h2 class="text-xl font-bold text-emerald-600">
            UGX {{ number_format($paidRevenue) }}
        </h2>
    </div>

    <div class="bg-white p-4 rounded-lg shadow">
        <p class="text-xs text-gray-500">Pending Revenue</p>
        <h2 class="text-xl font-bold text-orange-600">
            UGX {{ number_format($pendingRevenue) }}
        </h2>
    </div>

</div>

<!-- TABLE CARD -->
<div class="bg-white shadow rounded-lg overflow-hidden">

    <!-- TABLE HEADER -->
    <div class="p-4 border-b flex justify-between items-center">

        <div>
            <h3 class="font-semibold text-gray-700">
                Sales Transactions
            </h3>

            <p class="text-xs text-gray-500">
                Complete sales history, customer payments & revenue tracking
            </p>
        </div>

        <span class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
            Live Data
        </span>

    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-gray-100 text-gray-600">

                <tr>
                    <th class="p-3 text-left">Customer</th>
                    <th class="p-3 text-left">Product</th>
                    <th class="p-3 text-left">Qty</th>
                    <th class="p-3 text-left">Unit Price</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-left">Date</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-right">Actions</th>
                </tr>

            </thead>

            <tbody>

                @forelse($sales as $sale)

                    <tr class="border-b hover:bg-gray-50">

                        <!-- CUSTOMER -->
                        <td class="p-3 font-medium text-gray-700">
                            {{ $sale->customer->name ?? 'Unknown' }}
                        </td>

                        <!-- PRODUCT -->
                        <td class="p-3 text-gray-600">
                            {{ $sale->product_name }}
                        </td>

                        <!-- QTY -->
                        <td class="p-3">
                            {{ number_format($sale->quantity) }}
                        </td>

                        <!-- UNIT PRICE -->
                        <td class="p-3">
                            UGX {{ number_format($sale->unit_price) }}
                        </td>

                        <!-- TOTAL -->
                        <td class="p-3 font-semibold text-green-600">
                            UGX {{ number_format($sale->total_amount) }}
                        </td>

                        <!-- DATE -->
                        <td class="p-3 text-gray-600">
                            {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}
                        </td>

                        <!-- STATUS -->
                        <td class="p-3">

                            @if($sale->payment_status == 'Paid')

                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">
                                    Paid
                                </span>

                            @elseif($sale->payment_status == 'Pending')

                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">
                                    Pending
                                </span>

                            @else

                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">
                                    Cancelled
                                </span>

                            @endif

                        </td>

                        <!-- ACTIONS -->
                        <td class="p-3 text-right">

                            <div class="flex justify-end gap-3">

                                <a href="{{ route('sales.show', $sale->id) }}"
                                   class="text-blue-600 hover:underline text-xs">
                                    View
                                </a>

                                <a href="{{ route('sales.edit', $sale->id) }}"
                                   class="text-green-600 hover:underline text-xs">
                                    Edit
                                </a>

                                <form action="{{ route('sales.destroy', $sale->id) }}"
                                      method="POST"
                                      class="inline">

                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Delete this sale?')"
                                            class="text-red-600 hover:underline text-xs">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center py-10 text-gray-400">
                            No sales records found
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- PAGINATION -->
<div class="mt-5">
    {{ $sales->links() }}
</div>

@endsection