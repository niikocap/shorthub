@extends('layouts.app')

@section('title', 'Link Stats')

@section('content')
<div class="mb-6">
    <a href="{{ route('links.index') }}" class="text-indigo-600 hover:text-indigo-800">&larr; Back to Links</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-500">Total Clicks</h3>
        <p class="text-3xl font-bold">{{ $link->clicks }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-500">Redirect Type</h3>
        <p class="text-xl font-bold capitalize">{{ $link->redirect_type }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-500">Status</h3>
        <p class="text-xl font-bold {{ $link->is_active ? 'text-green-600' : 'text-red-600' }}">
            {{ $link->is_active ? 'Active' : 'Inactive' }}
        </p>
    </div>
</div>

<div class="bg-white p-6 rounded-lg shadow-md mb-8">
    <h2 class="text-xl font-bold mb-4">Link Details</h2>
    <div class="space-y-2">
        <p><span class="font-medium">Short URL:</span>
            <a href="//{{ $link->subdomain }}.{{ config('app.domain') }}" target="_blank" class="text-indigo-600">
                {{ $link->subdomain }}.{{ config('app.domain') }}
            </a>
        </p>
        <p><span class="font-medium">Destination:</span> <a href="{{ $link->original_url }}" target="_blank" class="text-indigo-600 truncate inline-block max-w-xl">{{ $link->original_url }}</a></p>
        @if($link->title)<p><span class="font-medium">Title:</span> {{ $link->title }}</p>@endif
        @if($link->description)<p><span class="font-medium">Description:</span> {{ $link->description }}</p>@endif
        @if($link->scheduled_at)<p><span class="font-medium">Scheduled:</span> {{ $link->scheduled_at->format('Y-m-d H:i') }}</p>@endif
        @if($link->expires_at)<p><span class="font-medium">Expires:</span> {{ $link->expires_at->format('Y-m-d H:i') }}</p>@endif
        <p><span class="font-medium">Created:</span> {{ $link->created_at->format('Y-m-d H:i') }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Clicks by Day</h2>
        @if($clicksByDay->count())
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Date</th>
                        <th class="text-right py-2">Clicks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clicksByDay as $day)
                    <tr class="border-b">
                        <td class="py-2">{{ $day->date }}</td>
                        <td class="text-right py-2">{{ $day->total }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-gray-500">No clicks yet.</p>
        @endif
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Top Countries</h2>
        @if($countries->count())
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Country</th>
                        <th class="text-right py-2">Clicks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($countries as $c)
                    <tr class="border-b">
                        <td class="py-2">{{ $c->country ?: 'Unknown' }}</td>
                        <td class="text-right py-2">{{ $c->total }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-gray-500">No country data available.</p>
        @endif
    </div>
</div>

<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-bold mb-4">Recent Clicks</h2>
    @if($clicks->count())
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-2">Time</th>
                    <th class="text-left py-2">IP</th>
                    <th class="text-left py-2">User Agent</th>
                    <th class="text-left py-2">Referer</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clicks as $click)
                <tr class="border-b text-sm">
                    <td class="py-2">{{ $click->created_at->diffForHumans() }}</td>
                    <td class="py-2">{{ $click->ip_address }}</td>
                    <td class="py-2 max-w-xs truncate" title="{{ $click->user_agent }}">{{ $click->user_agent }}</td>
                    <td class="py-2 max-w-xs truncate">{{ $click->referer ?: '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $clicks->links() }}
    </div>
    @else
    <p class="text-gray-500">No clicks recorded yet.</p>
    @endif
</div>
@endsection
