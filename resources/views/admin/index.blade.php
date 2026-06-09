@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Admin Dashboard</h1>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mb-8">
    <div class="relative bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden group hover:shadow-md transition-shadow">
        <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-11 h-11 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-sm">
                    <x-icon name="users" class="w-5 h-5 text-white" />
                </div>
                <span class="text-sm font-medium text-slate-500">Users</span>
            </div>
            <p class="text-3xl font-bold text-slate-900 tracking-tight">{{ $totalUsers }}</p>
        </div>
    </div>
    <div class="relative bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden group hover:shadow-md transition-shadow">
        <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-11 h-11 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                    <x-icon name="link" class="w-5 h-5 text-white" />
                </div>
                <span class="text-sm font-medium text-slate-500">Links</span>
            </div>
            <p class="text-3xl font-bold text-slate-900 tracking-tight">{{ $totalLinks }}</p>
        </div>
    </div>
    <div class="relative bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden group hover:shadow-md transition-shadow">
        <div class="absolute top-0 right-0 w-32 h-32 bg-amber-50 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-11 h-11 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center shadow-sm">
                    <x-icon name="warning" class="w-5 h-5 text-white" />
                </div>
                <span class="text-sm font-medium text-slate-500">Reports</span>
            </div>
            <p class="text-3xl font-bold text-slate-900 tracking-tight">{{ $totalReports }}</p>
        </div>
    </div>
    <div class="relative bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden group hover:shadow-md transition-shadow">
        <div class="absolute top-0 right-0 w-32 h-32 bg-rose-50 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-11 h-11 bg-gradient-to-br from-rose-500 to-red-600 rounded-xl flex items-center justify-center shadow-sm">
                    <x-icon name="flag" class="w-5 h-5 text-white" />
                </div>
                <span class="text-sm font-medium text-slate-500">Pending</span>
            </div>
            <p class="text-3xl font-bold text-slate-900 tracking-tight">{{ $pendingReports }}</p>
        </div>
    </div>
    <div class="relative bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden group hover:shadow-md transition-shadow">
        <div class="absolute top-0 right-0 w-32 h-32 bg-purple-50 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-11 h-11 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-sm">
                    <x-icon name="shield" class="w-5 h-5 text-white" />
                </div>
                <span class="text-sm font-medium text-slate-500">Excluded</span>
            </div>
            <p class="text-3xl font-bold text-slate-900 tracking-tight">{{ $excludedCount }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('admin.users') }}" class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
        <h2 class="text-xl font-bold mb-2">Manage Users</h2>
        <p class="text-gray-500">View and manage user roles.</p>
    </a>
    <a href="{{ route('admin.links') }}" class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
        <h2 class="text-xl font-bold mb-2">Manage Links</h2>
        <p class="text-gray-500">View all links and toggle activity.</p>
    </a>
    <a href="{{ route('admin.reports') }}" class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
        <h2 class="text-xl font-bold mb-2">Reports</h2>
        <p class="text-gray-500">Review reported links.</p>
    </a>
    <a href="{{ route('admin.excluded-subdomains') }}" class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
        <h2 class="text-xl font-bold mb-2">Excluded Subdomains</h2>
        <p class="text-gray-500">Manage subdomains excluded from the shortener.</p>
    </a>
</div>
@endsection
