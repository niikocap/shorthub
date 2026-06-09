@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold flex items-center gap-2"><x-icon name="warning" class="w-6 h-6 text-indigo-600" /> Link Reports</h1>
    <a href="{{ route('admin.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center gap-1"><x-icon name="dashboard" class="w-4 h-4" /> Back</a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    @if($reports->count())
    <table class="min-w-full">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="text-left py-3 px-4">Link</th>
                <th class="text-left py-3 px-4">Owner</th>
                <th class="text-left py-3 px-4">Reason</th>
                <th class="text-left py-3 px-4">Reporter</th>
                <th class="text-center py-3 px-4">Resolved</th>
                <th class="text-right py-3 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4">
                    <a href="{{ route('admin.links') }}" class="text-indigo-600">{{ $report->link->subdomain }}</a>
                </td>
                <td class="py-3 px-4">{{ $report->link->user->name }}</td>
                <td class="py-3 px-4">
                    <span class="px-2 py-1 text-xs rounded {{ $report->reason === 'virus' ? 'bg-red-100 text-red-700' : ($report->reason === 'illegal' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-700') }}">
                        {{ ucfirst($report->reason) }}
                    </span>
                </td>
                <td class="py-3 px-4 text-sm">{{ $report->reporter_email ?: 'Anonymous' }}</td>
                <td class="py-3 px-4 text-center">
                    @if($report->resolved)
                    <span class="text-green-600">Yes</span>
                    @else
                    <span class="text-red-600">No</span>
                    @endif
                </td>
                <td class="py-3 px-4 text-right">
                    @if(!$report->resolved)
                    <form method="POST" action="{{ route('admin.reports.resolve', $report) }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-green-600 hover:underline">Mark Resolved</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4">
        {{ $reports->links() }}
    </div>
    @else
    <div class="p-8 text-center text-gray-500">
        No reports yet.
    </div>
    @endif
</div>
@endsection
