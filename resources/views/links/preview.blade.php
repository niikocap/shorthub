<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $link->title ?: 'Redirect Preview' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-lg w-full mx-4">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            @if($link->image)
            <img src="{{ $link->image }}" alt="{{ $link->title }}" class="w-full h-48 object-cover">
            @endif
            <div class="p-6">
                @if($link->title)
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $link->title }}</h1>
                @endif
                @if($link->description)
                <p class="text-gray-600 mb-6">{{ $link->description }}</p>
                @endif
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm text-gray-500">You are being redirected to:</span>
                    <span class="text-sm text-indigo-600 truncate ml-2">{{ parse_url($link->original_url, PHP_URL_HOST) }}</span>
                </div>
                <div class="flex gap-3">
                    <a href="/go"
                       class="flex-1 text-center bg-indigo-600 text-white py-3 px-4 rounded-lg hover:bg-indigo-700 font-medium">
                        Continue to Website
                    </a>
                    <a href="javascript:history.back()"
                       class="flex-1 text-center bg-gray-200 text-gray-700 py-3 px-4 rounded-lg hover:bg-gray-300 font-medium">
                        Go Back
                    </a>
                </div>
                <div class="mt-4 text-center">
                    <a href="{{ route('report.create', ['link' => $link->subdomain]) }}" class="text-xs text-red-500 hover:text-red-700">Report this link</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
