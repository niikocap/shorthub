<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - URL Shortener</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-white/80 backdrop-blur-sm border-b sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <x-icon name="link" class="w-7 h-7 text-indigo-600" />
                    <span class="text-xl font-bold text-gray-900">{{ config('app.name') }}</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 font-medium">Log in</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 font-medium transition">Get Started</a>
                </div>
            </div>
        </div>
    </nav>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="text-center max-w-3xl mx-auto">
            <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                Shorten links.<br>
                <span class="text-indigo-600">Track everything.</span>
            </h1>
            <p class="mt-6 text-lg text-gray-600 leading-relaxed">
                Create short, memorable links with your own subdomain. Track clicks, locations, and referrers in real-time. Choose between instant, scheduled, or prompt redirects.
            </p>
            <div class="mt-10 flex items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-8 py-3.5 rounded-lg hover:bg-indigo-700 font-medium text-lg transition shadow-lg shadow-indigo-200">
                    Start for Free
                </a>
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 px-8 py-3.5 font-medium text-lg border border-gray-300 rounded-lg hover:border-gray-400 transition">
                    Sign In
                </a>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-5">
                    <x-icon name="link" class="w-6 h-6 text-indigo-600" />
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Custom Subdomains</h3>
                <p class="text-gray-600">Use your own subdomain as the short link. No ugly paths — just clean, branded URLs like <strong>go.your.site</strong>.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-5">
                    <x-icon name="chart" class="w-6 h-6 text-green-600" />
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Detailed Analytics</h3>
                <p class="text-gray-600">Track every click with IP, user agent, referrer, and location data. See daily, weekly trends for each link.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center mb-5">
                    <x-icon name="plus" class="w-6 h-6 text-amber-600" />
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">3 Redirect Types</h3>
                <p class="text-gray-600">Instant redirect, scheduled time-based redirect, or prompt with a custom preview page before proceeding.</p>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-3xl p-12 text-center text-white">
            <h2 class="text-3xl font-bold mb-4">Ready to shorten your first link?</h2>
            <p class="text-indigo-100 mb-8 max-w-lg mx-auto">Create an account and start sharing clean, trackable links in under a minute.</p>
            <a href="{{ route('register') }}" class="inline-block bg-white text-indigo-600 px-8 py-3.5 rounded-lg hover:bg-gray-100 font-medium text-lg transition shadow-lg">
                Get Started Free
            </a>
        </div>
    </section>

    <footer class="border-t bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
