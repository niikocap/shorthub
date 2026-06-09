<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 4px; }
        .main-scroll::-webkit-scrollbar { width: 6px; }
        .main-scroll::-webkit-scrollbar-track { background: transparent; }
        .main-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    </style>
</head>
<body class="bg-slate-50 antialiased">
    <div class="flex h-screen overflow-hidden">
        <aside id="sidebar" class="hidden lg:flex lg:flex-col w-64 bg-slate-900 shrink-0">
            <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-800">
                <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center">
                    <x-icon name="link" class="w-4 h-4 text-white" />
                </div>
                <span class="text-base font-bold text-white tracking-tight">{{ config('app.name') }}</span>
            </div>

            <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto sidebar-scroll">
                <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">Main</p>
                <x-nav-item href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" icon="home">Dashboard</x-nav-item>
                <x-nav-item href="{{ route('links.index') }}" :active="request()->routeIs('links.*') && !request()->routeIs('links.create')" icon="link">My Links</x-nav-item>
                <x-nav-item href="{{ route('links.create') }}" :active="request()->routeIs('links.create')" icon="plus">Create Link</x-nav-item>

                @if(auth()->user()->isAdmin())
                <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2 mt-6">Administration</p>
                <x-nav-item href="{{ route('admin.index') }}" :active="request()->routeIs('admin.index')" icon="chart">Overview</x-nav-item>
                <x-nav-item href="{{ route('admin.users') }}" :active="request()->routeIs('admin.users*')" icon="users">Users</x-nav-item>
                <x-nav-item href="{{ route('admin.links') }}" :active="request()->routeIs('admin.links*')" icon="link">All Links</x-nav-item>
                <x-nav-item href="{{ route('admin.reports') }}" :active="request()->routeIs('admin.reports*')" icon="warning">Reports</x-nav-item>
                <x-nav-item href="{{ route('admin.excluded-subdomains') }}" :active="request()->routeIs('admin.excluded-subdomains*')" icon="shield">Excluded</x-nav-item>
                @endif
            </nav>

            <div class="border-t border-slate-800 p-3">
                <a href="{{ route('report.create') }}" target="_blank" class="flex items-center gap-3 w-full px-3 py-2.5 rounded-lg text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 transition">
                    <x-icon name="flag" class="w-5 h-5" />
                    Report a Link
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-3 py-2.5 rounded-lg text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 transition">
                        <x-icon name="logout" class="w-5 h-5" />
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-6 sticky top-0 z-40">
                <div class="flex items-center gap-3 lg:hidden">
                    <button id="sidebarToggle" onclick="toggleSidebar()" class="text-slate-500 hover:text-slate-700 p-2 -ml-2 rounded-lg hover:bg-slate-100 transition">
                        <x-icon name="menu" class="w-5 h-5" />
                    </button>
                    <div class="w-7 h-7 bg-indigo-500 rounded flex items-center justify-center">
                        <x-icon name="link" class="w-3.5 h-3.5 text-white" />
                    </div>
                    <span class="text-base font-bold text-slate-900">{{ config('app.name') }}</span>
                </div>
                <div class="flex items-center gap-4 ml-auto">
                    @if(auth()->user()->isAdmin())
                    <span class="text-xs px-2.5 py-1 rounded-full bg-purple-100 text-purple-700 font-semibold">Admin</span>
                    @endif
                    <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium text-slate-900 leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-400">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="w-9 h-9 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center shadow-sm">
                            <span class="text-sm font-bold text-white">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 lg:p-8 main-scroll">
                @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-700 rounded-xl text-sm flex items-center gap-3 shadow-sm">
                    <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
                        <x-icon name="check" class="w-4 h-4 text-emerald-600" />
                    </div>
                    {{ session('success') }}
                </div>
                @endif
                @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200/60 text-red-700 rounded-xl text-sm shadow-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script>
    function toggleSidebar() {
        const s = document.getElementById('sidebar');
        const mobile = window.innerWidth < 1024;
        if (mobile) {
            const exists = document.getElementById('mobile-overlay');
            if (exists) { exists.remove(); s.classList.add('hidden'); return; }
            s.classList.remove('hidden');
            s.classList.add('fixed', 'inset-y-0', 'left-0', 'z-50');
            const o = document.createElement('div');
            o.id = 'mobile-overlay';
            o.className = 'fixed inset-0 bg-slate-900/50 z-40 lg:hidden';
            o.onclick = toggleSidebar;
            document.body.appendChild(o);
        }
    }
    </script>
    @stack('scripts')
</body>
</html>
