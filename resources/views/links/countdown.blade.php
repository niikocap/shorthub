<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Redirect Scheduled</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4 text-center">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="text-6xl mb-4">&#9200;</div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">This redirect is scheduled</h1>
            <p class="text-gray-600 mb-6">The link will be available at the scheduled time.</p>
            @if($link->scheduled_at)
            <div class="text-lg text-indigo-600 font-semibold">
                Available from: {{ $link->scheduled_at->format('F j, Y H:i') }}
            </div>
            @endif
            <div class="mt-4 text-center">
                <a href="{{ route('report.create', ['link' => $link->subdomain]) }}" class="text-xs text-red-500 hover:text-red-700">Report this link</a>
            </div>
        </div>
    </div>
</body>
</html>
