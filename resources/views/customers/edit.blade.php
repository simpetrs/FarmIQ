@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')

<div class="bg-white p-6 rounded shadow max-w-2xl">

    <h2 class="text-xl font-bold mb-4">✏️ Edit Customer</h2>

    <form method="POST" action="{{ route('customers.update', $customer->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="name"
               value="{{ $customer->name }}"
               class="w-full border p-2 rounded">

        <input type="text" name="phone"
               value="{{ $customer->phone }}"
               class="w-full border p-2 rounded">

        <input type="email" name="email"
               value="{{ $customer->email }}"
               class="w-full border p-2 rounded">

        <input type="text" name="location"
               value="{{ $customer->location }}"
               class="w-full border p-2 rounded">

        <select name="customer_type" class="w-full border p-2 rounded">
            <option {{ $customer->customer_type == 'Retail' ? 'selected' : '' }}>Retail</option>
            <option {{ $customer->customer_type == 'Wholesale' ? 'selected' : '' }}>Wholesale</option>
            <option {{ $customer->customer_type == 'Distributor' ? 'selected' : '' }}>Distributor</option>
            <option {{ $customer->customer_type == 'Export' ? 'selected' : '' }}>Export</option>
        </select>

        <select name="status" class="w-full border p-2 rounded">
            <option {{ $customer->status == 'Active' ? 'selected' : '' }}>Active</option>
            <option {{ $customer->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>

        <textarea name="notes" class="w-full border p-2 rounded">
            {{ $customer->notes }}
        </textarea>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Update Customer
        </button>

    </form>

</div>

@endsection