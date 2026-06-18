@extends('layouts.app')

@section('title', 'Activities Calendar')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">📅 Activity Calendar</h2>
        <p class="text-sm text-gray-500">
            Visual timeline of farm operations
        </p>
    </div>

    <div class="flex gap-2">

        <a href="/activities"
           class="px-3 py-2 text-sm border rounded-md hover:bg-gray-100">
            ← Back to List
        </a>

    </div>

</div>

<!-- CALENDAR CARD -->
<div class="bg-white shadow rounded-lg p-4">

    <div id="calendar"></div>

</div>

<!-- FULLCALENDAR CDN -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {

        initialView: 'dayGridMonth',

        height: 'auto',

        events: '/activities/calendar/events',

        eventClick: function(info) {
            window.location.href = '/activities/' + info.event.id;
        },

        eventDisplay: 'block',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        }

    });

    calendar.render();

});
</script>

@endsection