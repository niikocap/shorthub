<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\LinkClick;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $userLinkIds = null;
        $linkScope = null;

        if (!$user->isAdmin()) {
            $userLinkIds = Link::where('user_id', $user->id)->pluck('id');
            if ($userLinkIds->isEmpty()) {
                return view('dashboard.index', $this->emptyStats());
            }
            $linkScope = fn($q) => $q->where('user_id', $user->id);
        }

        $totalLinks = Link::when($linkScope, $linkScope)->count();
        $totalClicks = Link::when($linkScope, $linkScope)->sum('clicks');

        $recentLinks = Link::when($linkScope, $linkScope)
            ->latest()->take(5)->get();

        $clickQuery = $userLinkIds
            ? LinkClick::whereIn('link_id', $userLinkIds)
            : LinkClick::query();

        $clicksByDay = (clone $clickQuery)
            ->select(DB::raw("strftime('%Y-%m-%d', created_at) as date"), DB::raw('count(*) as total'))
            ->groupBy('date')->orderBy('date')->take(30)->get();

        $clicksChart = [
            'labels' => $clicksByDay->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d')),
            'data' => $clicksByDay->pluck('total'),
        ];

        $todayClicks = $clicksByDay->firstWhere('date', now()->format('Y-m-d'))->total ?? 0;

        $topLinks = Link::when($linkScope, $linkScope)
            ->orderByDesc('clicks')->take(5)->get(['subdomain', 'clicks', 'original_url']);

        $topLinksChart = [
            'labels' => $topLinks->pluck('subdomain'),
            'data' => $topLinks->pluck('clicks'),
        ];

        $redirectTypeStats = Link::select('redirect_type', DB::raw('count(*) as total'))
            ->when($linkScope, $linkScope)
            ->groupBy('redirect_type')->pluck('total', 'redirect_type');

        $countries = (clone $clickQuery)
            ->select('country', DB::raw('count(*) as total'))
            ->whereNotNull('country')
            ->groupBy('country')->orderByDesc('total')->take(6)->get();

        $weeklyClicks = (clone $clickQuery)
            ->select(DB::raw("strftime('%w', created_at) as day"), DB::raw('count(*) as total'))
            ->groupBy('day')->orderBy('day')->get();

        $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $weeklyChart = [
            'labels' => $days,
            'data' => collect($days)->map(fn($d, $i) => $weeklyClicks->firstWhere('day', (string)$i)->total ?? 0),
        ];

        return view('dashboard.index', compact(
            'totalLinks', 'totalClicks', 'todayClicks', 'recentLinks',
            'clicksChart', 'topLinksChart', 'redirectTypeStats', 'countries', 'weeklyChart'
        ));
    }

    private function emptyStats(): array
    {
        $empty = collect();
        $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        return compact('days') + [
            'totalLinks' => 0,
            'totalClicks' => 0,
            'todayClicks' => 0,
            'recentLinks' => $empty,
            'clicksChart' => ['labels' => $empty, 'data' => $empty],
            'topLinksChart' => ['labels' => $empty, 'data' => $empty],
            'redirectTypeStats' => $empty,
            'countries' => $empty,
            'weeklyChart' => [
                'labels' => $days,
                'data' => [0, 0, 0, 0, 0, 0, 0],
            ],
        ];
    }
}
