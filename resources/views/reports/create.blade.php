@extends('layouts.guest')

@section('title', 'Report a Link')

@section('content')
<div class="max-w-lg mx-auto">
    <h1 class="text-2xl font-bold mb-6">Report a Link</h1>

    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-4 rounded mb-6 text-sm">
        Use this form to report links that contain malicious content, illegal material, spam, or anything that violates our terms of service.
    </div>

    <form method="POST" action="{{ route('report.store') }}" class="bg-white p-6 rounded-lg shadow-md">
        @csrf

        <div class="mb-4">
            <label for="subdomain" class="block text-sm font-medium text-gray-700 mb-1">Link Subdomain *</label>
            <input type="text" name="subdomain" id="subdomain" value="{{ old('subdomain', $subdomain ?? '') }}" required
                placeholder="abc123"
                class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">
            <p class="text-xs text-gray-500 mt-1">e.g. if the link is <strong>abc.example.com</strong>, enter <strong>abc</strong></p>
        </div>

        <div class="mb-4">
            <label for="reporter_email" class="block text-sm font-medium text-gray-700 mb-1">Your Email (optional)</label>
            <input type="email" name="reporter_email" id="reporter_email" value="{{ old('reporter_email') }}"
                class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Reason *</label>
            <div class="space-y-2">
                @foreach(['virus' => 'Virus / Malware', 'illegal' => 'Illegal Content', 'spam' => 'Spam', 'other' => 'Other'] as $val => $label)
                <label class="flex items-center p-3 border rounded cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="reason" value="{{ $val }}" required class="mr-3">
                    <span>{{ $label }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description (optional)</label>
            <textarea name="description" id="description" rows="4"
                class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="w-full bg-red-600 text-white py-2 px-4 rounded hover:bg-red-700">Submit Report</button>
    </form>
</div>
@endsection
