<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\LinkClick;
use App\Services\LinkSecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class LinkController extends Controller
{
    public function index()
    {
        $links = auth()->user()->links()->latest()->paginate(15);
        return view('links.index', compact('links'));
    }

    public function create()
    {
        return view('links.create');
    }

    public function store(Request $request, LinkSecurityService $security)
    {
        $validated = $request->validate([
            'original_url' => 'required|url',
            'subdomain' => 'nullable|alpha_dash|min:3|max:30|unique:links,subdomain',
            'redirect_type' => 'required|in:instant,time,prompt',
            'title' => 'required_if:redirect_type,prompt|nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|url',
            'scheduled_at' => 'nullable|date|after:now',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $result = $security->check($validated['original_url']);
        if (!$result['safe']) {
            return back()
                ->withInput()
                ->withErrors(['original_url' => 'URL failed security check: ' . implode('; ', $result['issues'])]);
        }

        if (empty($validated['subdomain'])) {
            $validated['subdomain'] = $this->generateSubdomain();
        }

        $validated['user_id'] = auth()->id();

        Link::create($validated);

        return redirect()->route('links.index')->with('success', 'Link created successfully.');
    }

    public function show(Link $link)
    {
        if ($link->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $clicks = $link->clicks()->latest()->paginate(50);

        $clicksByDay = $link->clicks()
            ->select(DB::raw("strftime('%Y-%m-%d', created_at) as date"), DB::raw('count(*) as total'))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        $countries = $link->clicks()
            ->select('country', DB::raw('count(*) as total'))
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderByDesc('total')
            ->get();

        return view('links.show', compact('link', 'clicks', 'clicksByDay', 'countries'));
    }

    public function edit(Link $link)
    {
        if ($link->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }
        return view('links.edit', compact('link'));
    }

    public function update(Request $request, Link $link, LinkSecurityService $security)
    {
        if ($link->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'original_url' => 'required|url',
            'redirect_type' => 'required|in:instant,time,prompt',
            'title' => 'required_if:redirect_type,prompt|nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|url',
            'scheduled_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:now',
            'is_active' => 'boolean',
        ]);

        if ($request->has('original_url') && $validated['original_url'] !== $link->original_url) {
            $result = $security->check($validated['original_url']);
            if (!$result['safe']) {
                return back()
                    ->withInput()
                    ->withErrors(['original_url' => 'URL failed security check: ' . implode('; ', $result['issues'])]);
            }
        }

        $link->update($validated);

        return redirect()->route('links.index')->with('success', 'Link updated successfully.');
    }

    public function destroy(Link $link)
    {
        if ($link->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $link->delete();

        return redirect()->route('links.index')->with('success', 'Link deleted successfully.');
    }

    public function redirect(Request $request)
    {
        $link = $request->attributes->get('shortlink');

        if (!$link || !$link->is_active) {
            abort(404);
        }

        if ($link->expires_at && now()->gt($link->expires_at)) {
            $link->update(['is_active' => false]);
            abort(410);
        }

        $this->trackClick($link, $request);

        if ($link->redirect_type === 'prompt') {
            return view('links.preview', compact('link'));
        }

        if ($link->redirect_type === 'time' && $link->scheduled_at && now()->lt($link->scheduled_at)) {
            return view('links.countdown', compact('link'));
        }

        return redirect()->away($link->original_url);
    }

    public function redirectGo(Request $request)
    {
        $link = $request->attributes->get('shortlink');

        if (!$link || !$link->is_active) {
            abort(404);
        }

        $this->trackClick($link, $request);

        return redirect()->away($link->original_url);
    }

    protected function trackClick(Link $link, Request $request)
    {
        LinkClick::create([
            'link_id' => $link->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referer' => $request->header('referer'),
        ]);

        $link->increment('clicks');
    }

    protected function generateSubdomain(): string
    {
        $length = 6;
        do {
            $subdomain = Str::random($length);
        } while (Link::where('subdomain', $subdomain)->exists());

        return $subdomain;
    }
}
