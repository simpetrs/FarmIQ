@extends('layouts.app')

@section('title', 'Expenses Dashboard')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">💰 Expenses</h2>
        <p class="text-sm text-gray-500">Track, analyze and manage all farm expenses</p>
    </div>

    <a href="{{ route('expenses.create') }}"
       class="bg-green-600 text-white px-4 py-2 rounded-lg shadow">
        + New Expense
    </a>
</div>

<!-- FILTERS -->
<div class="bg-white shadow rounded-lg p-4 mb-6">

    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">

        <!-- FARM -->
        <select name="farm_id" class="border rounded p-2">
            <option value="">All Farms</option>
            @if(isset($farms))
                @foreach($farms as $farm)
                    <option value="{{ $farm->id }}"
                        {{ request('farm_id') == $farm->id ? 'selected' : '' }}>
                        {{ $farm->name }}
                    </option>
                @endforeach
            @endif
        </select>

        <!-- CATEGORY -->
        <select name="category" class="border rounded p-2">
            <option value="">All Categories</option>
            @php $category = request('category'); @endphp
            <option value="Labor" {{ $category=='Labor'?'selected':'' }}>Labor</option>
            <option value="Feed" {{ $category=='Feed'?'selected':'' }}>Feed</option>
            <option value="Transport" {{ $category=='Transport'?'selected':'' }}>Transport</option>
            <option value="Medical" {{ $category=='Medical'?'selected':'' }}>Medical</option>
            <option value="Equipment" {{ $category=='Equipment'?'selected':'' }}>Equipment</option>
            <option value="Utilities" {{ $category=='Utilities'?'selected':'' }}>Utilities</option>
        </select>

        <!-- STATUS -->
        <select name="status" class="border rounded p-2">
            <option value="">All Status</option>
            @php $status = request('status'); @endphp
            <option value="pending" {{ $status=='pending'?'selected':'' }}>Pending</option>
            <option value="approved" {{ $status=='approved'?'selected':'' }}>Approved</option>
            <option value="paid" {{ $status=='paid'?'selected':'' }}>Paid</option>
        </select>

        <button class="bg-gray-800 text-white rounded px-4 py-2">
            🔍 Filter
        </button>

    </form>

</div>

<!-- STATS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    <div class="bg-white shadow rounded-lg p-4">
        <p class="text-sm text-gray-500">Total Expenses</p>
        <h3 class="text-2xl font-bold text-red-600">
            UGX {{ number_format($totalExpenses ?? 0) }}
        </h3>
    </div>

    <div class="bg-yellow-50 shadow rounded-lg p-4">
        <p class="text-sm text-yellow-600">This Month</p>
        <h3 class="text-2xl font-bold text-yellow-700">
            UGX {{ number_format($thisMonth ?? 0) }}
        </h3>
    </div>

    <div class="bg-blue-50 shadow rounded-lg p-4">
        <p class="text-sm text-blue-600">Total Records</p>
        <h3 class="text-2xl font-bold text-blue-700">
            {{ $expenses->total() ?? 0 }}
        </h3>
    </div>

</div>

<!-- TABLE -->
<div class="bg-white shadow rounded-lg overflow-hidden">

    <table class="w-full text-sm text-left">

        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="p-3">Date</th>
                <th class="p-3">Farm</th>
                <th class="p-3">Category</th>
                <th class="p-3">Amount</th>
                <th class="p-3">Unit</th>
                <th class="p-3">Activity</th>
                <th class="p-3">Supplier</th>
                <th class="p-3">Status</th>
                <th class="p-3">Description</th>
                <th class="p-3 text-right">Actions</th>
            </tr>
        </thead>

        <tbody>

        @forelse($expenses as $expense)
            <tr class="border-b hover:bg-gray-50">

                <!-- DATE -->
                <td class="p-3">
                    {{ optional($expense->created_at)->format('Y-m-d') }}
                </td>

                <!-- FARM -->
                <td class="p-3">
                    {{ $expense->farm->name ?? '-' }}
                </td>

                <!-- CATEGORY -->
                <td class="p-3">
                    <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                        {{ $expense->category ?? '-' }}
                    </span>
                </td>

                <!-- AMOUNT -->
                <td class="p-3 font-semibold text-red-600">
                    UGX {{ number_format($expense->amount ?? 0) }}
                </td>

                <!-- UNIT -->
                <td class="p-3">
                    {{ $expense->unit->name ?? '-' }}
                </td>

                <!-- ACTIVITY -->
                <td class="p-3">
                    {{ $expense->activity->type ?? '-' }}
                </td>

                <!-- SUPPLIER -->
                <td class="p-3">
                    {{ $expense->supplier->name ?? '-' }}
                </td>

                <!-- STATUS -->
                <td class="p-3">
                    @php $st = $expense->status ?? 'pending'; @endphp

                    @if($st == 'paid')
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Paid</span>
                    @elseif($st == 'approved')
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">Approved</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Pending</span>
                    @endif
                </td>

                <!-- DESCRIPTION -->
                <td class="p-3 text-gray-600">
                    {{ \Illuminate\Support\Str::limit($expense->description ?? '-', 40) }}
                </td>

                <!-- ACTIONS -->
                <td class="p-3 text-right space-x-2">

                    <a href="{{ route('expenses.edit', $expense->id) }}"
                       class="text-blue-600 hover:underline">
                        Edit
                    </a>

                    <form action="{{ route('expenses.destroy', $expense->id) }}"
                          method="POST"
                          class="inline">
                        @csrf
                        @method('DELETE')

                        <button class="text-red-600 hover:underline"
                                onclick="return confirm('Delete this expense?')">
                            Delete
                        </button>
                    </form>

                </td>

            </tr>
        @empty
            <tr>
                <td colspan="10" class="p-6 text-center text-gray-500">
                    No expenses found
                </td>
            </tr>
        @endforelse

        </tbody>

    </table>

    <!-- PAGINATION -->
    <div class="p-4">
        {{ $expenses->links() }}
    </div>

</div>

@endsection