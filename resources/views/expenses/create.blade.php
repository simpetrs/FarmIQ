@extends('layouts.app')

@section('title', 'Create Expense')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">💰 Expenses</h2>
        <p class="text-sm text-gray-500">Create and record new farm expenses</p>
    </div>
</div>

<!-- FORM CARD -->
<div class="bg-white shadow rounded-lg p-6">

    <form action="{{ route('expenses.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- GRID SECTION 1 -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- TITLE -->
            <div>
                <label class="text-sm font-medium text-gray-700">Expense Title</label>
                <input type="text"
                       name="title"
                       class="w-full border rounded p-2 focus:ring focus:ring-green-200"
                       required>
            </div>

            <!-- FARM -->
            <div>
                <label class="text-sm font-medium text-gray-700">Farm</label>
                <select name="farm_id"
                        class="w-full border rounded p-2 focus:ring focus:ring-green-200"
                        required>
                    <option value="">-- Select Farm --</option>
                    @foreach($farms as $farm)
                        <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- UNIT -->
            <div>
                <label class="text-sm font-medium text-gray-700">Unit</label>
                <select name="unit_id"
                        class="w-full border rounded p-2 focus:ring focus:ring-green-200">
                    <option value="">-- None --</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- ACTIVITY -->
            <div>
                <label class="text-sm font-medium text-gray-700">Activity</label>
                <select name="activity_id"
                        class="w-full border rounded p-2 focus:ring focus:ring-green-200">
                    <option value="">-- None --</option>
                    @foreach($activities as $activity)
                        <option value="{{ $activity->id }}">
                            {{ $activity->type ?? 'Activity #' . $activity->id }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <!-- GRID SECTION 2 -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- INVENTORY -->
            <div>
                <label class="text-sm font-medium text-gray-700">Inventory</label>
                <select name="inventory_id"
                        class="w-full border rounded p-2 focus:ring focus:ring-green-200">
                    <option value="">-- None --</option>
                    @foreach($inventories as $inv)
                        <option value="{{ $inv->id }}">{{ $inv->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- SUPPLIER -->
            <div>
                <label class="text-sm font-medium text-gray-700">Supplier</label>
                <select name="supplier_id"
                        class="w-full border rounded p-2 focus:ring focus:ring-green-200">
                    <option value="">-- None --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>

        </div>

        <!-- CATEGORY + AMOUNT -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- CATEGORY -->
            <div>
                <label class="text-sm font-medium text-gray-700">Category</label>

                @php
                    $categories = ['Labor', 'Feed', 'Transport', 'Medical', 'Equipment', 'Utilities'];
                @endphp

                <select name="category"
                        class="w-full border rounded p-2 focus:ring focus:ring-green-200"
                        required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- AMOUNT -->
            <div>
                <label class="text-sm font-medium text-gray-700">Amount (UGX)</label>
                <input type="number"
                       name="amount"
                       class="w-full border rounded p-2 focus:ring focus:ring-green-200"
                       placeholder="Enter amount"
                       required>
            </div>

        </div>

        <!-- DATE + STATUS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- EXPENSE DATE -->
            <div>
                <label class="text-sm font-medium text-gray-700">Expense Date</label>
                <input type="date"
                       name="expense_date"
                       class="w-full border rounded p-2 focus:ring focus:ring-green-200"
                       required>
            </div>

            <!-- STATUS -->
            <div>
                <label class="text-sm font-medium text-gray-700">Status</label>
                <select name="status"
                        class="w-full border rounded p-2 focus:ring focus:ring-green-200">

                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="paid">Paid</option>

                </select>
            </div>

        </div>

        <!-- DESCRIPTION -->
        <div>
            <label class="text-sm font-medium text-gray-700">Description</label>
            <textarea name="description"
                      rows="3"
                      class="w-full border rounded p-2 focus:ring focus:ring-green-200"
                      placeholder="Enter expense details..."></textarea>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex gap-3 pt-2">

            <button type="submit"
                    class="bg-green-600 text-white px-5 py-2 rounded shadow">
                💾 Save Expense
            </button>

            <a href="{{ route('expenses.index') }}"
               class="bg-gray-200 text-white px-5 py-2 rounded shadow">
                ↩ Cancel
            </a>

        </div>

    </form>

</div>

@endsection