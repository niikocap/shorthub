@extends('layouts.app')

@section('title', 'My Links')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">My Links</h1>
    <a href="{{ route('links.create') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-5 py-2.5 rounded-xl hover:from-indigo-700 hover:to-purple-700 font-medium transition-all shadow-lg shadow-indigo-200 flex items-center gap-2">
        <x-icon name="plus" class="w-4 h-4" />
        Create New Link
    </a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    @if($links->count())
    <table class="min-w-full">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="text-left py-3 px-4">Short URL</th>
                <th class="text-left py-3 px-4">Destination</th>
                <th class="text-left py-3 px-4">Type</th>
                <th class="text-center py-3 px-4">Clicks</th>
                <th class="text-center py-3 px-4">Status</th>
                <th class="text-right py-3 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($links as $link)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4">
                    <a href="//{{ $link->subdomain }}.{{ config('app.domain') }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-medium">
                        {{ $link->subdomain }}.{{ config('app.domain') }}
                    </a>
                </td>
                <td class="py-3 px-4 max-w-xs truncate">
                    <span class="text-sm text-gray-600" title="{{ $link->original_url }}">{{ $link->original_url }}</span>
                </td>
                <td class="py-3 px-4">
                    <span class="px-2 py-1 text-xs rounded {{ $link->redirect_type === 'instant' ? 'bg-green-100 text-green-700' : ($link->redirect_type === 'time' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700') }}">
                        {{ ucfirst($link->redirect_type) }}
                    </span>
                </td>
                <td class="py-3 px-4 text-center">{{ $link->clicks }}</td>
                <td class="py-3 px-4 text-center">
                    @if($link->is_active)
                    <span class="text-green-600">Active</span>
                    @else
                    <span class="text-red-600">Inactive</span>
                    @endif
                </td>
                <td class="py-3 px-4 text-right">
                    <a href="{{ route('links.show', $link) }}" class="text-indigo-600 hover:text-indigo-800 mr-2 inline-flex items-center gap-1">
                        <x-icon name="eye" class="w-4 h-4" /> Stats
                    </a>
                    <a href="{{ route('links.edit', $link) }}" class="text-yellow-600 hover:text-yellow-800 mr-2 inline-flex items-center gap-1">
                        <x-icon name="link" class="w-4 h-4" /> Edit
                    </a>
                    <form method="POST" action="{{ route('links.destroy', $link) }}" class="inline" onsubmit="return confirm('Delete this link?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 inline-flex items-center gap-1">
                            <x-icon name="warning" class="w-4 h-4" /> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4">
        {{ $links->links() }}
    </div>
    @else
    <div class="p-8 text-center">
        <p class="text-gray-500 mb-4">You haven't created any links yet.</p>
        <a href="{{ route('links.create') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-5 py-2.5 rounded-xl hover:from-indigo-700 hover:to-purple-700 font-medium transition-all shadow-lg shadow-indigo-200 inline-flex items-center gap-2">
            <x-icon name="plus" class="w-4 h-4" />
            Create Your First Link
        </a>
    </div>
    @endif
</div>
@endsection
