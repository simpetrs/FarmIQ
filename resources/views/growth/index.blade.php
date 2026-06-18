@extends('layouts.app')

@section('title', 'Growth Intelligence')

@section('content')

@php
    $allGrowths = $growths->getCollection();

    // ---------------- BASIC STATS ----------------
    $total = $growths->total();
    $avg = $allGrowths->avg('value');
    $max = $allGrowths->max('value');

    $high = $allGrowths->where('value','>=',75)->count();
    $mid  = $allGrowths->whereBetween('value',[40,74])->count();
    $low  = $allGrowths->where('value','<',40)->count();

    // ---------------- TREND DATA ----------------
    $trendLabels = $allGrowths->take(10)->pluck('record_date')
        ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'));

    $trendValues = $allGrowths->take(10)->pluck('value');

    // ---------------- METRIC DATA ----------------
    $metricGroups = $allGrowths->groupBy('metric');
    $metricLabels = $metricGroups->keys();
    $metricCounts = $metricGroups->map(fn($g) => $g->count());

    // ---------------- ENTITY PERFORMANCE ----------------
    $entityGroups = $allGrowths->groupBy('agri_entity_id');

    $entityStats = $entityGroups->map(function ($group) {
        return [
            'id' => $group->first()->entity->id ?? null,
            'name' => $group->first()->entity->name ?? 'Unknown',
            'avg' => round($group->avg('value'), 2),
            'count' => $group->count(),
            'trend' => $group->avg('value') >= 50 ? 'up' : 'down'
        ];
    })->sortByDesc('avg')->values();
@endphp


<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">🌱 Growth Intelligence</h2>
        <p class="text-sm text-gray-500">Live farm growth analytics (database-driven)</p>
    </div>

    <a href="/growth/create"
       class="px-3 py-2 text-sm bg-green-600 text-white rounded-md hover:bg-green-700">
        + Add Growth Record
    </a>

</div>

@if(session('success'))
<div class="bg-green-100 text-green-700 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif


<!-- KPI CARDS -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">

    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Records</p>
        <h2 class="text-lg font-bold text-green-700">{{ $total }}</h2>
    </div>

    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Average Growth</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ $avg ? number_format($avg,2) : 0 }}
        </h2>
    </div>

    <div class="bg-yellow-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Peak Value</p>
        <h2 class="text-lg font-bold text-yellow-700">{{ $max ?? 0 }}</h2>
    </div>

    <div class="bg-gray-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Low Performance</p>
        <h2 class="text-lg font-bold text-red-600">{{ $low }}</h2>
    </div>

</div>


<!-- INSIGHT -->
<div class="bg-white shadow rounded-lg p-4 mb-4">
    <h3 class="font-bold mb-2">🧠 FarmIQ Insight Engine</h3>

    <p class="text-sm text-gray-600">
        High growth: <b>{{ $high }}</b>,
        Stable: <b>{{ $mid }}</b>,
        Low: <b>{{ $low }}</b>.
        System tracks {{ $entityStats->count() }} active entities.
    </p>
</div>


<!-- CHARTS -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">

    <div class="bg-white p-4 shadow rounded-lg">
        <h3 class="font-bold mb-3">📈 Growth Trend</h3>
        <canvas id="trendChart"></canvas>
    </div>

    <div class="bg-white p-4 shadow rounded-lg">
        <h3 class="font-bold mb-3">📊 Metric Distribution</h3>
        <canvas id="metricChart"></canvas>
    </div>

</div>


<!-- ENTITY PERFORMANCE -->
<div class="bg-white shadow rounded-lg p-4 mb-4">

    <h3 class="font-bold mb-3">🧬 Entity Performance Overview</h3>

    <table class="w-full text-sm">

        <thead class="bg-gray-100 text-xs uppercase">
        <tr>
            <th class="p-2 text-left">Entity</th>
            <th class="p-2 text-left">Avg Growth</th>
            <th class="p-2 text-left">Records</th>
            <th class="p-2 text-left">Trend</th>
        </tr>
        </thead>

        <tbody>

        @forelse($entityStats as $e)
        <tr class="border-t">
            <td class="p-2 font-semibold text-green-700">{{ $e['name'] }}</td>
            <td class="p-2 text-blue-700 font-bold">{{ $e['avg'] }}</td>
            <td class="p-2">{{ $e['count'] }}</td>
            <td class="p-2">
                <span class="{{ $e['trend']=='up' ? 'text-green-600' : 'text-red-600' }}">
                    {{ $e['trend']=='up' ? '📈 Improving' : '📉 Declining' }}
                </span>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="p-4 text-center text-gray-500">No entity data</td>
        </tr>
        @endforelse

        </tbody>
    </table>
</div>


<!-- MAIN TABLE -->
<div class="bg-white shadow-lg rounded-lg overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-gray-100 text-xs uppercase">
<tr>
    <th class="p-3 text-left">Entity</th>
    <th class="p-3 text-left">Metric</th>
    <th class="p-3 text-left">Value</th>
    <th class="p-3 text-left">Date</th>
    <th class="p-3 text-center">Actions</th>
</tr>
</thead>

<tbody>

@forelse($growths as $g)

<tr class="border-t hover:bg-gray-50">

    <td class="p-3 text-green-700 font-semibold">
        {{ $g->entity->name ?? 'Unknown' }}
    </td>

    <td class="p-3">{{ $g->metric }}</td>

    <td class="p-3 text-blue-700 font-bold">{{ $g->value }}</td>

    <td class="p-3">
        {{ optional($g->record_date)->format('Y-m-d') }}
    </td>

    <!-- ✅ RESTORED ACTION BUTTONS -->
    <td class="p-3 text-center space-x-2">
<!-- 
        <a href="/growth/{{ $g->id }}"
           class="text-green-600 font-semibold hover:underline">
            👁 View
        </a> -->

        <a href="/growth/{{ $g->id }}/edit"
           class="text-blue-600 font-semibold hover:underline">
            ✏️ Edit
        </a>

        <form action="/growth/{{ $g->id }}" method="POST" class="inline">
            @csrf
            @method('DELETE')

            <button onclick="return confirm('Delete this record?')"
                    class="text-red-600 font-semibold hover:underline">
                🗑 Delete
            </button>

        </form>

    </td>

</tr>

@empty
<tr>
    <td colspan="5" class="p-4 text-center text-gray-500">
        No growth records found
    </td>
</tr>
@endforelse

</tbody>

</table>

</div>


<!-- PAGINATION -->
<div class="mt-4">
    {{ $growths->links() }}
</div>


<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($trendLabels) !!},
        datasets: [{
            label: 'Growth',
            data: {!! json_encode($trendValues) !!},
            borderColor: 'green',
            fill: true
        }]
    }
});

new Chart(document.getElementById('metricChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($metricLabels) !!},
        datasets: [{
            label: 'Count',
            data: {!! json_encode($metricCounts) !!},
            backgroundColor: 'blue'
        }]
    }
});
</script>

@endsection