@extends('layouts.app')

@section('title', 'Create Link')

@section('content')
<div class="w-full">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 p-8 mb-8">
        <div class="absolute inset-0 bg-white/10 [mask-image:radial-gradient(ellipse_at_top_right,transparent_40%,black_70%)]"></div>
        <div class="relative flex items-center gap-5">
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm shadow-lg ring-1 ring-white/30">
                <x-icon name="link" class="h-8 w-8 text-white" />
            </div>
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Create Short Link</h1>
                <p class="text-indigo-100 mt-1 text-sm">Generate a secure, trackable short link in seconds.</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('links.store') }}" class="rounded-2xl border border-white/20 bg-white/70 backdrop-blur-xl p-8 shadow-2xl shadow-indigo-500/10">
        @csrf

        <div class="mb-6">
            <label for="original_url" class="block text-sm font-semibold text-gray-800 mb-1.5">
                <div class="flex items-center gap-2">
                    <x-icon name="external" class="h-4 w-4 text-indigo-500" />
                    Destination URL <span class="text-red-500">*</span>
                </div>
            </label>
            <input type="url" name="original_url" id="original_url" value="{{ old('original_url') }}" required
                placeholder="https://example.com"
                class="w-full rounded-xl border border-gray-200 bg-white/80 px-4 py-3 text-sm shadow-sm transition-all placeholder:text-gray-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200/50 focus:shadow-lg focus:shadow-indigo-100">
            <p class="text-xs text-gray-400 mt-1.5 flex items-center gap-1">
                <x-icon name="shield" class="h-3.5 w-3.5 text-emerald-400" />
                The URL will be checked for security before creating.
            </p>
        </div>

        <div class="mb-6">
            <label for="subdomain" class="block text-sm font-semibold text-gray-800 mb-1.5">
                <div class="flex items-center gap-2">
                    <x-icon name="flag" class="h-4 w-4 text-indigo-500" />
                    Custom Subdomain
                    <span class="text-xs font-normal text-gray-400">(optional)</span>
                </div>
            </label>
            <div class="flex items-center">
                <input type="text" name="subdomain" id="subdomain" value="{{ old('subdomain') }}"
                    placeholder="mylink"
                    class="w-full rounded-l-xl border border-gray-200 bg-white/80 px-4 py-3 text-sm shadow-sm transition-all placeholder:text-gray-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200/50 focus:shadow-lg focus:shadow-indigo-100">
                <span class="inline-flex items-center rounded-r-xl border border-l-0 border-gray-200 bg-gray-50/80 px-4 py-3 text-sm text-gray-500 backdrop-blur-sm">.{{ config('app.domain') }}</span>
            </div>
            <p class="text-xs text-gray-400 mt-1.5">Leave empty for auto-generated. Only letters, numbers, dashes, underscores.</p>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-800 mb-3">
                <div class="flex items-center gap-2">
                    <x-icon name="dashboard" class="h-4 w-4 text-indigo-500" />
                    Redirect Type <span class="text-red-500">*</span>
                </div>
            </label>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <label class="group relative cursor-pointer rounded-xl border-2 border-transparent bg-white/60 p-4 shadow-sm transition-all has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50/80 has-[:checked]:shadow-md has-[:checked]:shadow-indigo-200/50 hover:border-gray-300 hover:shadow-md">
                    <input type="radio" name="redirect_type" value="instant" checked class="sr-only peer">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600 transition-all group-has-[:checked]:bg-indigo-600 group-has-[:checked]:text-white">
                            <x-icon name="eye" class="h-5 w-5" />
                        </div>
                        <div class="min-w-0">
                            <span class="block text-sm font-semibold text-gray-800">Instant Redirect</span>
                            <p class="text-xs text-gray-500 mt-0.5">Users are redirected immediately.</p>
                        </div>
                    </div>
                </label>
                <label class="group relative cursor-pointer rounded-xl border-2 border-transparent bg-white/60 p-4 shadow-sm transition-all has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50/80 has-[:checked]:shadow-md has-[:checked]:shadow-indigo-200/50 hover:border-gray-300 hover:shadow-md">
                    <input type="radio" name="redirect_type" value="time" class="sr-only peer">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-600 transition-all group-has-[:checked]:bg-amber-600 group-has-[:checked]:text-white">
                            <x-icon name="warning" class="h-5 w-5" />
                        </div>
                        <div class="min-w-0">
                            <span class="block text-sm font-semibold text-gray-800">Time Redirect</span>
                            <p class="text-xs text-gray-500 mt-0.5">Redirect activates at a scheduled time.</p>
                        </div>
                    </div>
                </label>
                <label class="group relative cursor-pointer rounded-xl border-2 border-transparent bg-white/60 p-4 shadow-sm transition-all has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50/80 has-[:checked]:shadow-md has-[:checked]:shadow-indigo-200/50 hover:border-gray-300 hover:shadow-md">
                    <input type="radio" name="redirect_type" value="prompt" class="sr-only peer">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-rose-100 text-rose-600 transition-all group-has-[:checked]:bg-rose-600 group-has-[:checked]:text-white">
                            <x-icon name="users" class="h-5 w-5" />
                        </div>
                        <div class="min-w-0">
                            <span class="block text-sm font-semibold text-gray-800">Prompt Redirect</span>
                            <p class="text-xs text-gray-500 mt-0.5">Users see a preview before proceeding.</p>
                        </div>
                    </div>
                </label>
            </div>
        </div>

        <div id="prompt-fields" class="hidden mb-6 rounded-xl border border-rose-200/60 bg-rose-50/60 p-5 backdrop-blur-sm space-y-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-rose-700 mb-1">
                <x-icon name="eye" class="h-4 w-4" />
                Prompt Preview Settings
            </div>
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Preview Title *</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}"
                    class="w-full rounded-xl border border-gray-200 bg-white/80 px-4 py-3 text-sm shadow-sm transition-all placeholder:text-gray-400 focus:border-rose-400 focus:ring-2 focus:ring-rose-200/50 focus:shadow-lg focus:shadow-rose-100">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Preview Description</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full rounded-xl border border-gray-200 bg-white/80 px-4 py-3 text-sm shadow-sm transition-all placeholder:text-gray-400 focus:border-rose-400 focus:ring-2 focus:ring-rose-200/50 focus:shadow-lg focus:shadow-rose-100">{{ old('description') }}</textarea>
            </div>
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Preview Image URL</label>
                <input type="url" name="image" id="image" value="{{ old('image') }}"
                    class="w-full rounded-xl border border-gray-200 bg-white/80 px-4 py-3 text-sm shadow-sm transition-all placeholder:text-gray-400 focus:border-rose-400 focus:ring-2 focus:ring-rose-200/50 focus:shadow-lg focus:shadow-rose-100">
            </div>
        </div>

        <div id="time-fields" class="hidden mb-6 rounded-xl border border-amber-200/60 bg-amber-50/60 p-5 backdrop-blur-sm space-y-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-amber-700 mb-1">
                <x-icon name="warning" class="h-4 w-4" />
                Time Redirect Settings
            </div>
            <div>
                <label for="scheduled_at" class="block text-sm font-medium text-gray-700 mb-1">Scheduled Date/Time</label>
                <input type="datetime-local" name="scheduled_at" id="scheduled_at" value="{{ old('scheduled_at') }}"
                    class="w-full rounded-xl border border-gray-200 bg-white/80 px-4 py-3 text-sm shadow-sm transition-all placeholder:text-gray-400 focus:border-amber-400 focus:ring-2 focus:ring-amber-200/50 focus:shadow-lg focus:shadow-amber-100">
            </div>
        </div>

        <div class="mb-8">
            <label for="expires_at" class="block text-sm font-semibold text-gray-800 mb-1.5">
                <div class="flex items-center gap-2">
                    <x-icon name="warning" class="h-4 w-4 text-indigo-500" />
                    Expires At
                    <span class="text-xs font-normal text-gray-400">(optional)</span>
                </div>
            </label>
            <input type="datetime-local" name="expires_at" id="expires_at" value="{{ old('expires_at') }}"
                class="w-full rounded-xl border border-gray-200 bg-white/80 px-4 py-3 text-sm shadow-sm transition-all placeholder:text-gray-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200/50 focus:shadow-lg focus:shadow-indigo-100">
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ route('links.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white/60 px-6 py-3 text-sm font-semibold text-gray-700 shadow-sm transition-all hover:bg-white hover:shadow-md hover:border-gray-300">
                <x-icon name="home" class="h-4 w-4" />
                Cancel
            </a>
            <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 transition-all hover:shadow-xl hover:shadow-indigo-500/30 hover:scale-[1.01] active:scale-[0.99]">
                <x-icon name="plus" class="h-5 w-5" />
                Create Link
            </button>
        </div>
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
