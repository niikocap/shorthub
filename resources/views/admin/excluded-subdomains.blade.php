@extends('layouts.app')

@section('title', 'Excluded Subdomains')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold flex items-center gap-2"><x-icon name="shield" class="w-6 h-6 text-indigo-600" /> Excluded Subdomains</h1>
    <a href="{{ route('admin.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center gap-1"><x-icon name="dashboard" class="w-4 h-4" /> Back</a>
</div>

<div class="bg-white p-6 rounded-lg shadow-md mb-6">
    <h2 class="text-lg font-bold mb-4">Add Excluded Subdomain</h2>
    <p class="text-sm text-gray-500 mb-4">Use this to exclude existing project subdomains from being treated as shortened links.</p>
    <form method="POST" action="{{ route('admin.excluded-subdomains.store') }}" class="flex gap-4 items-end">
        @csrf
        <div class="flex-1">
            <label for="subdomain" class="block text-sm font-medium text-gray-700 mb-1">Subdomain</label>
            <div class="flex">
                <input type="text" name="subdomain" id="subdomain" required placeholder="api"
                    class="w-full rounded-l border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">
                <span class="bg-gray-100 border border-l-0 border-gray-300 rounded-r px-3 py-2 text-sm text-gray-600">.{{ config('app.domain') }}</span>
            </div>
        </div>
        <div class="flex-1">
            <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Reason (optional)</label>
            <input type="text" name="reason" id="reason" placeholder="Existing API subdomain"
                class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Add</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    @if($subdomains->count())
    <table class="min-w-full">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="text-left py-3 px-4">Subdomain</th>
                <th class="text-left py-3 px-4">Reason</th>
                <th class="text-left py-3 px-4">Added</th>
                <th class="text-right py-3 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subdomains as $subdomain)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4 font-medium">{{ $subdomain->subdomain }}</td>
                <td class="py-3 px-4">{{ $subdomain->reason ?: '-' }}</td>
                <td class="py-3 px-4 text-sm">{{ $subdomain->created_at->format('Y-m-d H:i') }}</td>
                <td class="py-3 px-4 text-right">
                    <form method="POST" action="{{ route('admin.excluded-subdomains.destroy', $subdomain) }}" class="inline" onsubmit="return confirm('Remove this exclusion?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:underline">Remove</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4">
        {{ $subdomains->links() }}
    </div>
    @else
    <div class="p-8 text-center text-gray-500">
        No excluded subdomains.
    </div>
    @endif
</div>
@endsection
