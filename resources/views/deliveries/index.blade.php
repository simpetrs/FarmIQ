@extends('layouts.app')

@section('title', 'Deliveries')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">🚚 Deliveries</h2>
        <p class="text-sm text-gray-500">Manage all farm product deliveries</p>
    </div>

    <a href="{{ route('deliveries.create') }}"
       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
        + New Delivery
    </a>
</div>

<!-- STATS CARDS -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

    <div class="bg-white shadow rounded-lg p-4">
        <p class="text-sm text-gray-500">Total Deliveries</p>
        <h3 class="text-2xl font-bold">{{ $deliveries->total() }}</h3>
    </div>

    <div class="bg-yellow-50 shadow rounded-lg p-4">
        <p class="text-sm text-yellow-600">Pending</p>
        <h3 class="text-2xl font-bold text-yellow-700">
            {{ $deliveries->where('status', 'pending')->count() }}
        </h3>
    </div>

    <div class="bg-blue-50 shadow rounded-lg p-4">
        <p class="text-sm text-blue-600">In Transit</p>
        <h3 class="text-2xl font-bold text-blue-700">
            {{ $deliveries->where('status', 'in_transit')->count() }}
        </h3>
    </div>

    <div class="bg-green-50 shadow rounded-lg p-4">
        <p class="text-sm text-green-600">Delivered</p>
        <h3 class="text-2xl font-bold text-green-700">
            {{ $deliveries->where('status', 'delivered')->count() }}
        </h3>
    </div>

</div>

<!-- TABLE -->
<div class="bg-white shadow rounded-lg overflow-hidden">

    <table class="w-full text-sm text-left">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="p-3">Code</th>
                <th class="p-3">Customer</th>
                <th class="p-3">Product</th>
                <th class="p-3">Farm</th>
                <th class="p-3">Status</th>
                <th class="p-3">Date</th>
                <th class="p-3 text-right">Actions</th>
            </tr>
        </thead>

        <tbody>
        @forelse($deliveries as $delivery)
            <tr class="border-b hover:bg-gray-50">

                <td class="p-3 font-semibold">
                    {{ $delivery->delivery_code }}
                </td>

                <td class="p-3">
                    {{ $delivery->customer->name ?? '-' }}
                </td>

                <td class="p-3">
                    {{ $delivery->sale->product_name ?? '-' }}
                </td>

                <td class="p-3">
                    {{ $delivery->farm->name ?? 'N/A' }}
                </td>

                <td class="p-3">
                    @if($delivery->status == 'delivered')
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Delivered</span>
                    @elseif($delivery->status == 'in_transit')
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">In Transit</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Pending</span>
                    @endif
                </td>

                <td class="p-3">
                    {{ $delivery->delivery_date }}
                </td>

                <td class="p-3 text-right space-x-2">

                    <a href="{{ route('deliveries.edit', $delivery->id) }}"
                       class="text-blue-600 hover:underline">
                        Edit
                    </a>

                    <form action="{{ route('deliveries.destroy', $delivery->id) }}"
                          method="POST"
                          class="inline">
                        @csrf
                        @method('DELETE')

                        <button class="text-red-600 hover:underline"
                                onclick="return confirm('Delete this delivery?')">
                            Delete
                        </button>
                    </form>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="p-6 text-center text-gray-500">
                    No deliveries found
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>

@endsection