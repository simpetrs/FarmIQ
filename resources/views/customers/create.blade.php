@extends('layouts.app')

@section('title', 'Create Customer')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">👤 Customers</h2>
        <p class="text-sm text-gray-500">Register and manage farm customers</p>
    </div>
</div>

<!-- FORM CARD -->
<div class="bg-white shadow rounded-lg p-6">

    <form method="POST" action="{{ route('customers.store') }}" class="space-y-6">
        @csrf

        <!-- GRID INPUTS (like expenses filters style) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- NAME -->
            <div>
                <label class="text-sm font-medium text-gray-700">Customer Name</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="e.g. Green Valley Farms"
                       class="w-full border rounded p-2 focus:ring focus:ring-green-200"
                       required>
            </div>

            <!-- PHONE -->
            <div>
                <label class="text-sm font-medium text-gray-700">Phone</label>
                <input type="text"
                       name="phone"
                       value="{{ old('phone') }}"
                       placeholder="+256 7XX XXX XXX"
                       class="w-full border rounded p-2 focus:ring focus:ring-green-200">
            </div>

            <!-- EMAIL -->
            <div>
                <label class="text-sm font-medium text-gray-700">Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="customer@email.com"
                       class="w-full border rounded p-2 focus:ring focus:ring-green-200">
            </div>

            <!-- LOCATION -->
            <div>
                <label class="text-sm font-medium text-gray-700">Location</label>
                <input type="text"
                       name="location"
                       value="{{ old('location') }}"
                       placeholder="District / City"
                       class="w-full border rounded p-2 focus:ring focus:ring-green-200">
            </div>

        </div>

        <!-- SECOND ROW (FULL WIDTH SELECTS) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- TYPE -->
            <div>
                <label class="text-sm font-medium text-gray-700">Customer Type</label>
                <select name="customer_type"
                        class="w-full border rounded p-2 focus:ring focus:ring-green-200">

                    <option value="Retail" {{ old('customer_type') == 'Retail' ? 'selected' : '' }}>Retail</option>
                    <option value="Wholesale" {{ old('customer_type') == 'Wholesale' ? 'selected' : '' }}>Wholesale</option>
                    <option value="Distributor" {{ old('customer_type') == 'Distributor' ? 'selected' : '' }}>Distributor</option>
                    <option value="Export" {{ old('customer_type') == 'Export' ? 'selected' : '' }}>Export</option>

                </select>
            </div>

            <!-- STATUS -->
            <div>
                <label class="text-sm font-medium text-gray-700">Status</label>
                <select name="status"
                        class="w-full border rounded p-2 focus:ring focus:ring-green-200">

                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>

                </select>
            </div>

        </div>

        <!-- NOTES -->
        <div>
            <label class="text-sm font-medium text-gray-700">Notes</label>
            <textarea name="notes"
                      rows="3"
                      placeholder="Optional remarks about customer..."
                      class="w-full border rounded p-2 focus:ring focus:ring-green-200">{{ old('notes') }}</textarea>
        </div>

        <!-- ACTION BUTTONS (like expenses style) -->
        <div class="flex gap-3 pt-2">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded shadow">
                💾 Save Customer
            </button>

            <a href="{{ route('customers.index') }}"
               class="bg-gray-200 text-white px-5 py-2 rounded shadow">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection