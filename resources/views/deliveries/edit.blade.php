@extends('layouts.app')

@section('title', 'Edit Delivery')

@section('content')

<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6">

    <h2 class="text-xl font-bold mb-4">✏️ Edit Delivery</h2>

    <form action="{{ route('deliveries.update', $delivery->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="text-sm font-medium">Sale</label>
            <select name="sale_id" class="w-full border rounded p-2">
                @foreach($sales as $sale)
                    <option value="{{ $sale->id }}"
                        {{ $delivery->sale_id == $sale->id ? 'selected' : '' }}>
                        {{ $sale->product_name }} - {{ $sale->customer->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm font-medium">Customer</label>
            <select name="customer_id" class="w-full border rounded p-2">
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}"
                        {{ $delivery->customer_id == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm font-medium">Status</label>
            <select name="status" class="w-full border rounded p-2">
                <option value="pending" {{ $delivery->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_transit" {{ $delivery->status == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                <option value="delivered" {{ $delivery->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
            </select>
        </div>

        <div>
            <label class="text-sm font-medium">Location</label>
            <input type="text" name="location"
                   value="{{ $delivery->location }}"
                   class="w-full border rounded p-2">
        </div>

        <div>
            <label class="text-sm font-medium">Notes</label>
            <textarea name="notes" class="w-full border rounded p-2">
                {{ $delivery->notes }}
            </textarea>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('deliveries.index') }}"
               class="px-4 py-2 bg-gray-200 rounded">
                Cancel
            </a>

            <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Update Delivery
            </button>
        </div>

    </form>

</div>

@endsection