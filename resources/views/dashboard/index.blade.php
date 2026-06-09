@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard</h1>
            <p class="text-slate-500 mt-1">Welcome back, <span class="font-medium text-slate-700">{{ auth()->user()->name }}</span></p>
        </div>
        <a href="{{ route('links.create') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-5 py-2.5 rounded-xl hover:from-indigo-700 hover:to-purple-700 font-medium transition-all shadow-lg shadow-indigo-200 flex items-center gap-2">
            <x-icon name="plus" class="w-4 h-4" />
            New Link
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="relative bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-sm">
                        <x-icon name="link" class="w-5 h-5 text-white" />
                    </div>
                    <span class="text-sm font-medium text-slate-500">Total Links</span>
                </div>
                <p class="text-3xl font-bold text-slate-900 tracking-tight">{{ $totalLinks }}</p>
            </div>
        </div>

        <div class="relative bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                        <x-icon name="eye" class="w-5 h-5 text-white" />
                    </div>
                    <span class="text-sm font-medium text-slate-500">Total Clicks</span>
                </div>
                <p class="text-3xl font-bold text-slate-900 tracking-tight">{{ $totalClicks }}</p>
            </div>
        </div>

        <div class="relative bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute top-0 right-0 w-32 h-32 bg-amber-50 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center shadow-sm">
                        <x-icon name="chart" class="w-5 h-5 text-white" />
                    </div>
                    <span class="text-sm font-medium text-slate-500">Today</span>
                </div>
                <p class="text-3xl font-bold text-slate-900 tracking-tight">{{ $todayClicks }}</p>
            </div>
        </div>

        <div class="relative bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute top-0 right-0 w-32 h-32 bg-purple-50 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-sm">
                        <x-icon name="shield" class="w-5 h-5 text-white" />
                    </div>
                    <span class="text-sm font-medium text-slate-500">Avg / Link</span>
                </div>
                <p class="text-3xl font-bold text-slate-900 tracking-tight">{{ $totalLinks > 0 ? round($totalClicks / $totalLinks, 1) : 0 }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Click Trends</h2>
                    <p class="text-sm text-slate-400">Last 30 days</p>
                </div>
                @if($clicksChart['data']->count())
                <div class="flex items-center gap-2 text-sm">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                    <span class="text-slate-500">{{ $clicksChart['data']->sum() }} total clicks</span>
                </div>
                @endif
            </div>
            <canvas id="clicksChart" height="240" class="w-full"></canvas>
            @if(!$clicksChart['data']->count())
            <div class="text-center py-16 text-slate-400">
                <x-icon name="chart" class="w-16 h-16 mx-auto mb-4 text-slate-200" />
                <p class="font-medium">No data yet</p>
                <p class="text-sm mt-1">Create a link and share it to start tracking.</p>
            </div>
            @endif
        </div>

        <div class="grid grid-rows-2 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60">
                <h2 class="text-lg font-semibold text-slate-900 mb-4">Weekly Activity</h2>
                <canvas id="weeklyChart" height="100"></canvas>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60">
                <h2 class="text-lg font-semibold text-slate-900 mb-4">Redirect Types</h2>
                <canvas id="typeChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Top Links</h2>
                    <p class="text-sm text-slate-400">By click count</p>
                </div>
                <a href="{{ route('links.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">View all</a>
            </div>
            @if($topLinksChart['labels']->count())
            <div class="space-y-4">
                @foreach($topLinksChart['labels'] as $i => $subdomain)
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-sm font-medium text-slate-700 truncate max-w-[160px]">{{ $subdomain }}.{{ config('app.domain') }}</span>
                        <span class="text-sm font-bold text-slate-900">{{ $topLinksChart['data'][$i] }}</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full transition-all" style="width: {{ $topLinksChart['data']->max() > 0 ? ($topLinksChart['data'][$i] / $topLinksChart['data']->max()) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-10 text-slate-400">
                <x-icon name="link" class="w-12 h-12 mx-auto mb-3 text-slate-200" />
                <p class="font-medium">No links yet</p>
                <a href="{{ route('links.create') }}" class="text-indigo-600 text-sm font-medium mt-1 inline-block hover:text-indigo-700">Create your first link</a>
            </div>
            @endif
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Top Countries</h2>
                    <p class="text-sm text-slate-400">Visitor origins</p>
                </div>
            </div>
            @if($countries->count())
            <div class="space-y-4">
                @foreach($countries as $c)
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-sm text-slate-700">{{ $c->country ?: 'Unknown' }}</span>
                        <span class="text-sm font-bold text-slate-900">{{ $c->total }}</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-emerald-500 to-emerald-400 rounded-full transition-all" style="width: {{ $countries->max('total') > 0 ? ($c->total / $countries->max('total')) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-10 text-slate-400">
                <x-icon name="external" class="w-12 h-12 mx-auto mb-3 text-slate-200" />
                <p class="font-medium">No location data</p>
                <p class="text-sm mt-1">Data appears after clicks come in.</p>
            </div>
            @endif
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Recent Links</h2>
                    <p class="text-sm text-slate-400">Latest activity</p>
                </div>
                <a href="{{ route('links.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">View all</a>
            </div>
            @if($recentLinks->count())
            <div class="space-y-2">
                @foreach($recentLinks as $link)
                <a href="{{ route('links.show', $link) }}" class="block p-3.5 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-200">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-semibold text-indigo-600 truncate max-w-[150px]">{{ $link->subdomain }}.{{ config('app.domain') }}</span>
                        <span class="text-[11px] px-2 py-0.5 rounded-full font-semibold uppercase tracking-wider
                            {{ $link->redirect_type === 'instant' ? 'bg-emerald-100 text-emerald-700' : '' }}
                            {{ $link->redirect_type === 'time' ? 'bg-amber-100 text-amber-700' : '' }}
                            {{ $link->redirect_type === 'prompt' ? 'bg-blue-100 text-blue-700' : '' }}">
                            {{ $link->redirect_type }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 truncate">{{ $link->original_url }}</p>
                    <div class="flex items-center gap-3 text-xs text-slate-400 mt-1.5">
                        <span class="flex items-center gap-1">
                            <x-icon name="eye" class="w-3.5 h-3.5" />
                            {{ $link->clicks }}
                        </span>
                        <span>&middot;</span>
                        <span>{{ $link->created_at->diffForHumans() }}</span>
                    </div>
                </a>
                @endforeach
            </div>
            @else
            <div class="text-center py-10 text-slate-400">
                <x-icon name="link" class="w-12 h-12 mx-auto mb-3 text-slate-200" />
                <p class="font-medium mb-1">No links yet</p>
                <a href="{{ route('links.create') }}" class="text-indigo-600 text-sm font-medium">Create your first link</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const gridColor = 'rgba(148,163,184,0.12)';

@if($clicksChart['data']->count())
new Chart(document.getElementById('clicksChart'), {
    type: 'line',
    data: {
        labels: @json($clicksChart['labels']),
        datasets: [{
            label: 'Clicks',
            data: @json($clicksChart['data']),
            borderColor: '#6366f1',
            backgroundColor: (ctx) => {
                const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 240);
                g.addColorStop(0, 'rgba(99,102,241,0.25)');
                g.addColorStop(1, 'rgba(99,102,241,0)');
                return g;
            },
            borderWidth: 2.5,
            fill: true,
            tension: 0.4,
            pointRadius: 3,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#6366f1',
            pointBorderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: gridColor }, ticks: { stepSize: 1, font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { maxTicksLimit: 10, font: { size: 11 } } }
        },
        interaction: { intersect: false, mode: 'index' }
    }
});
@endif

new Chart(document.getElementById('weeklyChart'), {
    type: 'bar',
    data: {
        labels: @json($weeklyChart['labels']),
        datasets: [{
            label: 'Clicks',
            data: @json($weeklyChart['data']),
            backgroundColor: ['#a5b4fc','#818cf8','#6366f1','#4f46e5','#4338ca','#3730a3','#a5b4fc'],
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: gridColor }, ticks: { stepSize: 1, font: { size: 10 } } },
            x: { grid: { display: false }, ticks: { font: { size: 10 } } }
        }
    }
});

new Chart(document.getElementById('typeChart'), {
    type: 'doughnut',
    data: {
        labels: @json($redirectTypeStats->keys()->map(fn($v) => ucfirst($v))),
        datasets: [{
            data: @json($redirectTypeStats->values()),
            backgroundColor: ['#22c55e', '#f59e0b', '#3b82f6'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { padding: 14, usePointStyle: true, pointStyle: 'circle', font: { size: 11 } }
            }
        }
    }
});
</script>
@endpush
