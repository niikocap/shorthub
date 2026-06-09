@extends('layouts.app')

@section('title', 'Manage Links')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold flex items-center gap-2"><x-icon name="link" class="w-6 h-6 text-indigo-600" /> All Links</h1>
    <a href="{{ route('admin.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center gap-1"><x-icon name="dashboard" class="w-4 h-4" /> Back</a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="min-w-full">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="text-left py-3 px-4">Subdomain</th>
                <th class="text-left py-3 px-4">Owner</th>
                <th class="text-left py-3 px-4">Destination</th>
                <th class="text-center py-3 px-4">Clicks</th>
                <th class="text-center py-3 px-4">Status</th>
                <th class="text-right py-3 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($links as $link)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4 font-medium">{{ $link->subdomain }}</td>
                <td class="py-3 px-4">{{ $link->user->name }}</td>
                <td class="py-3 px-4 max-w-xs truncate">{{ $link->original_url }}</td>
                <td class="py-3 px-4 text-center">{{ $link->clicks }}</td>
                <td class="py-3 px-4 text-center">
                    @if($link->is_active)
                    <span class="text-green-600">Active</span>
                    @else
                    <span class="text-red-600">Inactive</span>
                    @endif
                </td>
                <td class="py-3 px-4 text-right">
                    <form method="POST" action="{{ route('admin.links.toggle', $link) }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm {{ $link->is_active ? 'text-red-600' : 'text-green-600' }} hover:underline">
                            {{ $link->is_active ? 'Deactivate' : 'Activate' }}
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
</div>
@endsection
