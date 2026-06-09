@extends('layouts.app')

@section('title', 'Edit Link')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Link</h1>

    <form method="POST" action="{{ route('links.update', $link) }}" class="bg-white p-6 rounded-lg shadow-md">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Short URL</label>
            <div class="bg-gray-100 border rounded px-3 py-2 text-gray-600">
                {{ $link->subdomain }}.{{ config('app.domain') }}
            </div>
        </div>

        <div class="mb-4">
            <label for="original_url" class="block text-sm font-medium text-gray-700 mb-1">Destination URL *</label>
            <input type="url" name="original_url" id="original_url" value="{{ old('original_url', $link->original_url) }}" required
                class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Redirect Type *</label>
            <div class="space-y-2">
                @foreach(['instant' => 'Instant Redirect - Users are redirected immediately', 'time' => 'Time Redirect - Redirect activates at scheduled time', 'prompt' => 'Prompt Redirect - Users see a preview page first'] as $val => $desc)
                <label class="flex items-center p-3 border rounded cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="redirect_type" value="{{ $val }}" {{ $link->redirect_type === $val ? 'checked' : '' }} class="mr-3">
                    <div>
                        <span class="font-medium">{{ ucfirst($val) }}</span>
                        <p class="text-xs text-gray-500">{{ $desc }}</p>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <div id="prompt-fields" class="space-y-4 mb-4 p-4 bg-gray-50 rounded {{ $link->redirect_type !== 'prompt' ? 'hidden' : '' }}">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Preview Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $link->title) }}"
                    class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Preview Description</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">{{ old('description', $link->description) }}</textarea>
            </div>
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Preview Image URL</label>
                <input type="url" name="image" id="image" value="{{ old('image', $link->image) }}"
                    class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">
            </div>
        </div>

        <div id="time-fields" class="space-y-4 mb-4 p-4 bg-gray-50 rounded {{ $link->redirect_type !== 'time' ? 'hidden' : '' }}">
            <div>
                <label for="scheduled_at" class="block text-sm font-medium text-gray-700 mb-1">Scheduled Date/Time</label>
                <input type="datetime-local" name="scheduled_at" id="scheduled_at"
                    value="{{ old('scheduled_at', $link->scheduled_at?->format('Y-m-d\TH:i')) }}"
                    class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">
            </div>
        </div>

        <div class="mb-4">
            <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-1">Expires At (optional)</label>
            <input type="datetime-local" name="expires_at" id="expires_at"
                value="{{ old('expires_at', $link->expires_at?->format('Y-m-d\TH:i')) }}"
                class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">
        </div>

        <div class="mb-4">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ $link->is_active ? 'checked' : '' }} class="rounded border-gray-300">
                <span class="ml-2 text-sm">Active</span>
            </label>
        </div>

        <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 rounded hover:bg-indigo-700">Update Link</button>
    </form>
</div>

<script>
document.querySelectorAll('input[name="redirect_type"]').forEach(el => {
    el.addEventListener('change', function() {
        document.getElementById('prompt-fields').classList.toggle('hidden', this.value !== 'prompt');
        document.getElementById('time-fields').classList.toggle('hidden', this.value !== 'time');
    });
});
</script>
@endsection
