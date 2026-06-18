@extends('layouts.app')

@section('title', 'Activities')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">📋 Activities Management</h2>
        <p class="text-sm text-gray-500">Daily farm operations tracking</p>
    </div>

    <div class="flex gap-2">

        <a href="/activities/export"
        class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 flex items-center gap-1">
            ⬇ Export
        </a>

        <a href="/activities/create"
           class="px-3 py-2 text-sm bg-green-600 text-white rounded-md hover:bg-green-700">
            + Add Activity
        </a>

    </div>

</div>

<!-- VIEW SWITCH -->
<div class="flex gap-2 mb-4">

    <a href="/activities?view=table"
       class="px-3 py-2 text-sm rounded-md border {{ request('view') !== 'calendar' ? 'bg-gray-900 text-white' : '' }}">
        📋 Table View
    </a>

    <a href="/activities?view=calendar"
       class="px-3 py-2 text-sm rounded-md border {{ request('view') === 'calendar' ? 'bg-gray-900 text-white' : '' }}">
        📅 Calendar View
    </a>

</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif


<!-- CARDS -->
<div class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-4">

    <a href="/activities"
       class="bg-gray-50 p-3 rounded shadow hover:bg-gray-100">
        <p class="text-xs text-gray-500">All Activities</p>
        <h2 class="text-lg font-bold">{{ $total }}</h2>
    </a>

    <a href="/activities?status=planned"
       class="bg-blue-50 p-3 rounded shadow hover:bg-blue-100">
        <p class="text-xs text-gray-500">Planned</p>
        <h2 class="text-lg font-bold text-blue-700">{{ $planned }}</h2>
    </a>

    <a href="/activities?status=in_progress"
       class="bg-yellow-50 p-3 rounded shadow hover:bg-yellow-100">
        <p class="text-xs text-gray-500">In Progress</p>
        <h2 class="text-lg font-bold text-yellow-700">{{ $inProgress }}</h2>
    </a>

    <a href="/activities?status=completed"
       class="bg-green-50 p-3 rounded shadow hover:bg-green-100">
        <p class="text-xs text-gray-500">Completed</p>
        <h2 class="text-lg font-bold text-green-700">{{ $completed }}</h2>
    </a>

    <!-- QUICK FILTER BOX -->
    <div class="bg-gray-50 p-3 rounded shadow flex flex-col justify-center">

        <a href="/activities?status=planned" class="text-sm text-blue-600">🟦 Planned</a>
        <a href="/activities?status=in_progress" class="text-sm text-yellow-600">🟨 In Progress</a>
        <a href="/activities?status=completed" class="text-sm text-green-600">🟩 Completed</a>

    </div>

</div>


<!-- SEARCH -->
<form method="GET" action="/activities"
      class="mb-4 flex items-center justify-end gap-2">

    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Search activities..."
           class="w-full max-w-sm px-3 py-2 text-sm border rounded-md">

    <button class="px-3 py-2 text-sm bg-gray-900 text-white rounded-md">
        Search
    </button>

    @if(request('search') || request('status'))
        <a href="/activities" class="px-3 py-2 text-sm border rounded-md">
            Reset
        </a>
    @endif

</form>


<!-- TABLE VIEW -->
@if(request('view') !== 'calendar')

<div class="bg-white shadow rounded overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-gray-100 text-xs uppercase">
<tr>
    <th class="p-3 text-left">Farm</th>
    <th class="p-3 text-left">Unit</th>
    <th class="p-3 text-left">Type</th>
    <th class="p-3 text-left">Date</th>
    <th class="p-3 text-left">Qty</th>
    <th class="p-3 text-left">Cost</th>
    <th class="p-3 text-left">Status</th>
    <th class="p-3 text-center">Actions</th>
</tr>
</thead>

<tbody>

@forelse($activities as $activity)
<tr class="border-t hover:bg-gray-50">

    <td class="p-3 font-semibold text-green-700">
        {{ $activity->farm->name ?? '-' }}
    </td>

    <td class="p-3">
        {{ $activity->unit->name ?? '-' }}
    </td>

    <td class="p-3">
        {{ $activity->type }}
    </td>

    <td class="p-3">
        {{ $activity->activity_date }}
    </td>

    <td class="p-3">
        {{ $activity->quantity ?? '-' }} {{ $activity->unit_of_measure }}
    </td>

    <td class="p-3">
        {{ $activity->cost ? number_format($activity->cost, 2) : '-' }}
    </td>

    <td class="p-3">
        <span class="px-2 py-1 text-xs rounded
            {{ $activity->status == 'completed' ? 'bg-green-200 text-green-800' : '' }}
            {{ $activity->status == 'in_progress' ? 'bg-yellow-200 text-yellow-800' : '' }}
            {{ $activity->status == 'planned' ? 'bg-blue-200 text-blue-800' : '' }}">
            {{ $activity->status }}
        </span>
    </td>

    <td class="p-3 text-center space-x-2">

        <a href="/activities/{{ $activity->id }}"
           class="text-green-600 font-semibold">👁 View</a>

        <a href="/activities/{{ $activity->id }}/edit"
           class="text-blue-600 font-semibold">✏️ Edit</a>

        <form action="/activities/{{ $activity->id }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Delete?')" class="text-red-600 font-semibold">
                🗑 Delete
            </button>
        </form>

        <a href="/activities/{{ $activity->id }}/toggle-status"
           class="text-yellow-600 font-semibold">
            🔄 {{ $activity->status === 'completed' ? 'Reopen' : 'Advance' }}
        </a>

    </td>

</tr>

@empty
<tr>
    <td colspan="8" class="p-4 text-center text-gray-500">
        No activities found
    </td>
</tr>
@endforelse

</tbody>

</table>

</div>

@endif


<!-- CALENDAR VIEW -->
@if(request('view') === 'calendar')

<div class="bg-white shadow rounded p-4">
    <div id="calendar"></div>
</div>

<!-- FULLCALENDAR -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 650,
        events: '/activities/calendar/events',

        eventClick: function(info) {
            window.location.href = '/activities/' + info.event.id;
        }
    });

    calendar.render();
});
</script>

@endif


<!-- PAGINATION -->
@if(request('view') !== 'calendar')
<div class="mt-4 flex justify-end">
    {{ $activities->withQueryString()->links() }}
</div>
@endif

@endsection