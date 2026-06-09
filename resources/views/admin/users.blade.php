@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold flex items-center gap-2"><x-icon name="users" class="w-6 h-6 text-indigo-600" /> Manage Users</h1>
    <a href="{{ route('admin.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center gap-1"><x-icon name="dashboard" class="w-4 h-4" /> Back</a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="min-w-full">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="text-left py-3 px-4">Name</th>
                <th class="text-left py-3 px-4">Email</th>
                <th class="text-center py-3 px-4">Role</th>
                <th class="text-center py-3 px-4">Links</th>
                <th class="text-center py-3 px-4">Created</th>
                <th class="text-right py-3 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4">{{ $user->name }}</td>
                <td class="py-3 px-4">{{ $user->email }}</td>
                <td class="py-3 px-4 text-center">
                    @if($user->isAdmin())
                    <span class="px-2 py-1 text-xs rounded bg-purple-100 text-purple-700">Admin</span>
                    @else
                    <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-700">User</span>
                    @endif
                </td>
                <td class="py-3 px-4 text-center">{{ $user->links_count }}</td>
                <td class="py-3 px-4 text-center text-sm">{{ $user->created_at->format('Y-m-d') }}</td>
                <td class="py-3 px-4 text-right">
                    <form method="POST" action="{{ route('admin.users.toggle-role', $user) }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-indigo-600 hover:text-indigo-800">
                            {{ $user->isAdmin() ? 'Remove Admin' : 'Make Admin' }}
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
