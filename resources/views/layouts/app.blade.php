<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmIQ System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->

    <style>
        .menu-item {
            transition: all 0.2s ease-in-out;
        }
        .menu-item:hover {
            transform: translateX(3px);
        }

        .sidebar-text {
            transition: opacity 0.2s ease;
        }

        .sidebar-collapsed {
            width: 80px !important;
        }
    </style>
</head>

<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- SIDEBAR -->
    <aside id="sidebar"
        class="w-72 text-white flex flex-col bg-gradient-to-b from-green-800 via-green-700 to-green-900 transition-all duration-300">

        <!-- LOGO -->
        <div class="p-5 text-xl font-bold border-b border-green-600 flex justify-between items-center">

            <div>
                <img src="{{ asset('images/logo.png') }}" class="w-12 h-12 inline-block object-contain tb-logo-img">
                <span class="sidebar-text">FarmIQ System</span>
                <p class="text-xs font-normal text-green-200 sidebar-text">
                    Agricultural Management Platform
                </p>
            </div>

            <button onclick="toggleSidebar()" class="text-white text-xl">☰</button>
        </div>


        <!-- MENU -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">

            @php
                $active = fn($route) => request()->is($route) ? 'bg-green-950' : '';
            @endphp

            <a href="/dashboard"
               class="menu-item block px-4 py-2 rounded-lg {{ $active('dashboard') }}">
                📊 Dashboard
            </a>

            <p class="mt-4 text-green-200 uppercase text-xs">Production</p>

            <a href="/farms" class="menu-item block px-4 py-2 rounded-lg {{ $active('farms*') }}">🚜 Farms</a>
            <a href="/units" class="menu-item block px-4 py-2 rounded-lg {{ $active('units*') }}">🌿 Units</a>
            <a href="/activities" class="menu-item block px-4 py-2 rounded-lg {{ $active('activities*') }}">📋 Activities</a>
            <a href="/entities" class="menu-item block px-4 py-2 rounded-lg {{ $active('entities*') }}">🐄 Entities</a>
            <a href="/health" class="menu-item block px-4 py-2 rounded-lg {{ $active('health*') }}">🩺 Health</a>
            <a href="/inputs" class="menu-item block px-4 py-2 rounded-lg {{ $active('inputs*') }}">📦 Inputs</a>
            <a href="/growth" class="menu-item block px-4 py-2 rounded-lg {{ $active('growth*') }}">🌱 Growth</a>

            <p class="mt-4 text-green-200 uppercase text-xs">Business</p>

            <a href="/sales" class="menu-item block px-4 py-2 rounded-lg {{ $active('sales*') }}">💰 Sales</a>
            <a href="/deliveries" class="menu-item block px-4 py-2 rounded-lg {{ $active('deliveries*') }}">🚚 Deliveries</a>
            <a href="/expenses" class="menu-item block px-4 py-2 rounded-lg {{ $active('expenses*') }}">📉 Expenses</a>
            <a href="/profit" class="menu-item block px-4 py-2 rounded-lg {{ $active('profit*') }}">📊 Profit & Loss</a>
            <a href="/customers" class="menu-item block px-4 py-2 rounded-lg {{ $active('customers*') }}">👥 Customers</a>
            <a href="/suppliers" class="menu-item block px-4 py-2 rounded-lg {{ $active('suppliers*') }}">📦 Suppliers</a>
            <a href="/inventory" class="menu-item block px-4 py-2 rounded-lg {{ $active('inventory*') }}">📦 Inventory</a>
            <a href="/payroll" class="menu-item block px-4 py-2 rounded-lg {{ $active('payroll*') }}">👤 Payroll</a>

            <p class="mt-4 text-green-200 uppercase text-xs">Bookings</p>

            <a href="/bookings" class="menu-item block px-4 py-2 rounded-lg {{ $active('bookings*') }}">📅 Bookings</a>
            <a href="/booking-link" class="menu-item block px-4 py-2 rounded-lg {{ $active('booking-link*') }}">🔗 Booking Link</a>

            <p class="mt-4 text-green-200 uppercase text-xs">Admin</p>

            <a href="/reports" class="menu-item block px-4 py-2 rounded-lg {{ $active('reports*') }}">📑 Reports</a>
            <a href="/users" class="menu-item block px-4 py-2 rounded-lg {{ $active('users*') }}">👤 Users & Roles</a>
            <a href="/settings" class="menu-item block px-4 py-2 rounded-lg {{ $active('settings*') }}">⚙️ Settings</a>

        </nav>


    </aside>

    <!-- MAIN AREA -->
    <div class="flex-1 flex flex-col">

        <!-- TOP BAR -->
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">

            <h1 class="text-xl font-bold text-gray-700">
                @yield('title', 'Dashboard')
            </h1>

            <div class="flex items-center space-x-4">

                <!-- CLOCK -->
                <div id="clock" class="text-sm text-gray-500"></div>

                <!-- NOTIFICATIONS -->
                <div class="relative text-gray-600">
                    <i class="fa-solid fa-bell text-lg"></i>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-1 rounded-full">3</span>
                </div>

                <!-- DARK MODE -->
                <button onclick="toggleDark()" class="text-xl">🌙</button>

                <!-- PROFILE (FIXED CLICK DROPDOWN) -->
                <div class="relative">

                    <button onclick="toggleProfile()" class="flex items-center space-x-2">
                        <span class="text-sm text-gray-500">
                            {{ auth()->user()->name ?? 'Guest' }}
                        </span>

                        <div class="w-9 h-9 rounded-full bg-green-600 text-white flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->name ?? 'G', 0, 1)) }}
                        </div>
                    </button>

                    <div id="profileMenu"
                        class="hidden absolute right-0 mt-2 w-48 bg-white border rounded shadow z-50">

                        <a href="/profile" class="block px-4 py-2 hover:bg-gray-100">👤 Edit Profile</a>
                        <a href="/settings" class="block px-4 py-2 hover:bg-gray-100">⚙️ Settings</a>

                        <form method="POST" action="/logout">
                            @csrf
                            <button class="w-full text-left px-4 py-2 hover:bg-red-100 text-red-600">
                                🚪 Logout
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <main class="p-6 overflow-y-auto">
            @yield('content')
        </main>

    </div>

</div>

<!-- SCRIPTS -->
<script>

// CLOCK
function updateClock() {
    document.getElementById("clock").innerHTML = new Date().toLocaleString();
}
setInterval(updateClock, 1000);
updateClock();

// SIDEBAR COLLAPSE
function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    sidebar.classList.toggle("w-72");
    sidebar.classList.toggle("w-20");

    document.querySelectorAll(".sidebar-text").forEach(el => {
        el.classList.toggle("hidden");
    });
}

// PROFILE DROPDOWN
function toggleProfile() {
    document.getElementById("profileMenu").classList.toggle("hidden");
}

// DARK MODE
function toggleDark() {
    document.body.classList.toggle("dark");
}

</script>

</body>
</html>