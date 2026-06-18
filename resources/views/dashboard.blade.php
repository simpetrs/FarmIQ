@extends('layouts.app')

@section('title', 'FarmIQ Intelligence Dashboard')

@section('content')

@php
    $growthAvg = $growthAvg ?? 0;
    $healthIssues = $healthIssues ?? 0;
    $inputCost = $inputCost ?? 0;

    $anomalies = $anomalies ?? 0;
    $topFarm = $topFarm ?? 'N/A';
    $prediction = $prediction ?? 'Stable growth expected';
@endphp

<!-- HEADER -->
<div class="flex justify-between items-start mb-6">

    <div>
        <h1 class="text-2xl font-bold">🌾 FarmIQ Intelligence Dashboard</h1>
        <p class="text-gray-500 text-sm">
            Unified analytics across production, health, inputs & operations
        </p>
    </div>

    <div class="text-sm text-gray-500 bg-gray-100 px-3 py-2 rounded-lg">
        📅 {{ now()->format('l, d M Y') }}
    </div>

</div>


<!-- GLOBAL KPIs -->
<div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6">

    <div class="bg-emerald-50 p-4 rounded-lg shadow">
        <p class="text-xs text-gray-500">Farms</p>
        <h2 class="text-xl font-bold text-emerald-600">{{ $totalFarms }}</h2>
    </div>

    <div class="bg-green-50 p-4 rounded-lg shadow">
        <p class="text-xs text-gray-500">Units</p>
        <h2 class="text-xl font-bold">{{ $totalUnits }}</h2>
    </div>

    <div class="bg-blue-50 p-4 rounded-lg shadow">
        <p class="text-xs text-gray-500">Growth Records</p>
        <h2 class="text-xl font-bold text-blue-600">{{ $totalGrowths }}</h2>
    </div>

    <div class="bg-red-50 p-4 rounded-lg shadow">
        <p class="text-xs text-gray-500">Health Alerts</p>
        <h2 class="text-xl font-bold text-red-600">{{ $healthIssues }}</h2>
    </div>

    <div class="bg-yellow-50 p-4 rounded-lg shadow">
        <p class="text-xs text-gray-500">Input Cost</p>
        <h2 class="text-xl font-bold text-yellow-600">
            {{ number_format($inputCost, 2) }}
        </h2>
    </div>

    <div class="bg-purple-50 p-4 rounded-lg shadow">
        <p class="text-xs text-gray-500">Activities</p>
        <h2 class="text-xl font-bold text-purple-600">
            {{ $totalActivities }}
        </h2>
    </div>

</div>


<!-- FINANCIAL SUMMARY -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

    <div class="bg-white p-4 rounded shadow">
        <p class="text-xs text-gray-500">Revenue</p>
        <h2 class="text-green-600 font-bold text-xl">
            {{ array_sum($revenueData) }}
        </h2>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-xs text-gray-500">Expenses</p>
        <h2 class="text-red-600 font-bold text-xl">
            {{ array_sum($expenseData) }}
        </h2>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-xs text-gray-500">Net Profit</p>
        <h2 class="text-blue-600 font-bold text-xl">
            {{ array_sum($revenueData) - array_sum($expenseData) }}
        </h2>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-xs text-gray-500">Growth Avg</p>
        <h2 class="text-purple-600 font-bold text-xl">
            {{ number_format($growthAvg, 2) }}
        </h2>
    </div>

</div>


<!-- 🌦️ WEATHER + AI BLOCK -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

    <!-- WEATHER -->
    <div class="bg-white p-4 rounded-lg shadow">

        <h3 class="font-semibold mb-4">
            🌦️ Weather Insight
        </h3>

        <div class="space-y-3 text-sm">

            <div class="flex justify-between items-center">
                <span class="text-gray-600">
                    🌡 Temperature
                </span>

                <span class="font-bold text-emerald-600">
                    {{ $weather['temp'] ?? '--' }}°C
                </span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-600">
                    💧 Humidity
                </span>

                <span class="font-bold text-blue-600">
                    {{ $weather['humidity'] ?? '--' }}%
                </span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-600">
                    🌧 Rain Chance
                </span>

                <span class="font-bold text-indigo-600">
                    {{ $weather['rain'] ?? '--' }}%
                </span>
            </div>

        </div>

        <p class="text-xs text-gray-400 mt-4">
            Helps optimize planting & irrigation decisions
        </p>

    </div>

    <!-- AI INSIGHT -->
    <div class="bg-white p-4 rounded-lg shadow">

        <h3 class="font-semibold mb-2">
            🧠 AI Recommendation
        </h3>

        <p class="text-sm text-gray-600">
            {{ $aiInsight ?? 'System analyzing farm performance...' }}
        </p>

    </div>

    <!-- PREDICTION -->
    <div class="bg-white p-4 rounded-lg shadow">

        <h3 class="font-semibold mb-2">
            🔮 Growth Prediction
        </h3>

        <p class="text-sm text-gray-600">
            {{ $prediction }}
        </p>

    </div>

</div>


<!-- ANOMALY + PERFORMANCE -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    <div class="bg-white p-4 rounded-lg shadow">

        <h3 class="font-semibold mb-2">
            ⚠️ Anomaly Detection
        </h3>

        <p class="text-sm text-gray-600">
            {{ $anomalies }} unusual growth patterns detected.
        </p>

    </div>

    <div class="bg-white p-4 rounded-lg shadow">

        <h3 class="font-semibold mb-2">
            🏆 Top Performing Farm
        </h3>

        <p class="text-sm text-gray-600">
            {{ $topFarm }}
        </p>

    </div>

</div>


<!-- INSIGHTS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

    <div class="bg-white p-4 rounded-lg shadow md:col-span-2">

        <h3 class="font-semibold mb-2">
            🧠 Intelligence Insight
        </h3>

        <p class="text-sm text-gray-600">
            System is analyzing farms, growth patterns, health risks,
            and financial performance in real time.

            Current growth average:
            <b>{{ number_format($growthAvg, 2) }}</b>.

            Health risk level:
            <b>{{ $healthIssues }}</b>.
        </p>

    </div>

    <div class="bg-white p-4 rounded-lg shadow">

        <h3 class="font-semibold mb-2">
            🚨 Smart Alerts
        </h3>

        <ul class="text-sm space-y-2 text-gray-600">

            @forelse($alerts as $alert)

                <li>⚠ {{ $alert }}</li>

            @empty

                <li class="text-gray-400">
                    No alerts
                </li>

            @endforelse

        </ul>

    </div>

</div>


<!-- CHARTS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

    <div class="bg-white p-4 rounded-lg shadow">
        <h3 class="font-semibold mb-3">📈 Finance</h3>
        <canvas id="financeChart"></canvas>
    </div>

    <div class="bg-white p-4 rounded-lg shadow">
        <h3 class="font-semibold mb-3">🌱 Growth Trend</h3>
        <canvas id="growthChart"></canvas>
    </div>

    <div class="bg-white p-4 rounded-lg shadow">
        <h3 class="font-semibold mb-3">📊 Input Usage</h3>
        <canvas id="inputChart"></canvas>
    </div>

</div>


<!-- BREAKDOWN -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    <div class="bg-white p-4 rounded-lg shadow">

        <h3 class="font-semibold mb-3">
            📦 Unit Breakdown
        </h3>

        <ul class="text-sm space-y-2 text-gray-600">

            <li>🐔 Poultry: {{ $poultryUnits }}</li>
            <li>🌽 Crop: {{ $cropUnits }}</li>
            <li>🐄 Dairy: {{ $dairyUnits }}</li>
            <li>🐖 Livestock: {{ $livestockUnits }}</li>

        </ul>

    </div>

    <div class="bg-white p-4 rounded-lg shadow">

        <h3 class="font-semibold mb-3">
            🧾 Recent Activity
        </h3>

        <ul class="text-sm space-y-2 text-gray-600">

            @forelse($recentActivities as $activity)

                <li>
                    🔹 {{ $activity->type }}
                    -
                    {{ $activity->farm->name ?? 'System' }}
                </li>

            @empty

                <li class="text-gray-400">
                    No activity yet
                </li>

            @endforelse

        </ul>

    </div>

</div>


<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

new Chart(document.getElementById('financeChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($months) !!},
        datasets: [
            {
                label: 'Revenue',
                data: {!! json_encode($revenueData) !!},
                borderColor: '#16a34a'
            },
            {
                label: 'Expenses',
                data: {!! json_encode($expenseData) !!},
                borderColor: '#dc2626'
            }
        ]
    }
});

new Chart(document.getElementById('growthChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($growthLabels) !!},
        datasets: [{
            label: 'Growth',
            data: {!! json_encode($growthValues) !!},
            borderColor: '#2563eb'
        }]
    }
});

new Chart(document.getElementById('inputChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($growthLabels) !!},
        datasets: [{
            label: 'Inputs Proxy',
            data: {!! json_encode($growthValues) !!},
            backgroundColor: '#f59e0b'
        }]
    }
});

</script>

@endsection