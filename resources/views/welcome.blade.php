<!DOCTYPE html>
<html lang="en">
<head>
    <title>FarmIQ - Smart Farming. Smarter Profits.</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white text-gray-800">

<!-- NAVBAR -->
<nav class="flex justify-between items-center px-6 py-4 shadow bg-white">

    <div class="flex items-center gap-3">
        <img src="{{ asset('images/logo.png') }}" class="h-10">
        <span class="font-bold text-xl text-green-700">FarmIQ</span>
    </div>

    <div class="space-x-4">
        <a href="/login" class="text-gray-600 hover:text-green-600">Login</a>
        <a href="/register" class="bg-green-600 text-white px-4 py-2 rounded-lg">
            Get Started
        </a>
    </div>

</nav>

<!-- HERO -->
<section class="bg-gradient-to-r from-green-600 to-green-800 text-white">

    <div class="max-w-6xl mx-auto px-6 py-24 grid md:grid-cols-2 gap-10 items-center">

        <!-- LEFT -->
        <div>

            <h1 class="text-5xl font-bold leading-tight">
                Smart Farming <br>
                <span class="text-yellow-300">Smarter Profits</span>
            </h1>

            <p class="mt-5 text-green-100 text-lg">
                Manage livestock, crops, production, sales, and farm analytics in one powerful system designed for modern agriculture.
            </p>

            <div class="mt-6 flex gap-4">
                <a href="/register"
                   class="bg-white text-green-700 px-6 py-3 rounded-lg font-semibold shadow">
                    Start Free
                </a>

                <a href="/login"
                   class="border border-white px-6 py-3 rounded-lg">
                    Login
                </a>
            </div>

        </div>

        <!-- RIGHT DASHBOARD MOCK -->
        <div>

            <div class="bg-white text-gray-800 rounded-2xl shadow-2xl p-6">

                <h3 class="font-bold mb-4">📊 Farm Overview</h3>

                <div class="space-y-3 text-sm">

                    <div class="flex justify-between">
                        <span>🐔 Poultry Units</span>
                        <span class="font-bold text-green-600">24</span>
                    </div>

                    <div class="flex justify-between">
                        <span>🌽 Crop Units</span>
                        <span class="font-bold text-green-600">12</span>
                    </div>

                    <div class="flex justify-between">
                        <span>🐄 Dairy Units</span>
                        <span class="font-bold text-green-600">8</span>
                    </div>

                    <div class="flex justify-between">
                        <span>🐖 Livestock Units</span>
                        <span class="font-bold text-green-600">15</span>
                    </div>

                    <div class="border-t pt-3 flex justify-between">
                        <span>💰 Profit</span>
                        <span class="font-bold text-blue-600">UGX 12M+</span>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FEATURES -->
<section class="py-20 bg-gray-50">

    <div class="max-w-6xl mx-auto px-6">

        <h2 class="text-center text-3xl font-bold mb-10">Why Choose FarmIQ?</h2>

        <div class="grid md:grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="font-bold text-lg">📦 Inventory Tracking</h3>
                <p class="text-gray-600 mt-2">Manage feeds, tools, and farm inputs easily.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="font-bold text-lg">🐄 Livestock Management</h3>
                <p class="text-gray-600 mt-2">Track animals, health, and productivity.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="font-bold text-lg">📊 Smart Analytics</h3>
                <p class="text-gray-600 mt-2">Understand profit, loss, and performance instantly.</p>
            </div>

        </div>

    </div>

</section>

<!-- STATS -->
<section class="bg-green-600 text-white py-16">

    <div class="max-w-6xl mx-auto grid md:grid-cols-4 text-center gap-6">

        <div>
            <h2 class="text-3xl font-bold">500+</h2>
            <p>Farm Units</p>
        </div>

        <div>
            <h2 class="text-3xl font-bold">120+</h2>
            <p>Farmers</p>
        </div>

        <div>
            <h2 class="text-3xl font-bold">98%</h2>
            <p>Efficiency</p>
        </div>

        <div>
            <h2 class="text-3xl font-bold">UGX 1B+</h2>
            <p>Tracked Revenue</p>
        </div>

    </div>

</section>

<!-- FINAL CTA -->
<section class="text-center py-20">

    <h2 class="text-3xl font-bold">Ready to Upgrade Your Farm?</h2>

    <p class="text-gray-600 mt-3">
        Join FarmIQ and manage your farm like a modern agribusiness.
    </p>

    <a href="/register"
       class="mt-6 inline-block bg-green-600 text-white px-8 py-3 rounded-lg font-semibold">
        Get Started Now
    </a>

</section>

</body>
</html>