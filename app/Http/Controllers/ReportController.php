<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function create(Request $request)
    {
        $subdomain = $request->query('link');
        $link = null;
        if ($subdomain) {
            $link = Link::where('subdomain', $subdomain)->first();
        }
        return view('reports.create', compact('link', 'subdomain'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subdomain' => 'required|string|exists:links,subdomain',
            'reporter_email' => 'nullable|email',
            'reason' => 'required|in:virus,illegal,spam,other',
            'description' => 'nullable|string|max:2000',
        ]);

        $link = Link::where('subdomain', $validated['subdomain'])->firstOrFail();

        Report::create([
            'link_id' => $link->id,
            'reporter_email' => $validated['reporter_email'] ?? null,
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('report.thanks')->with('success', 'Report submitted successfully. Thank you for helping keep the internet safe.');
    }

    public function thanks()
    {
        return view('reports.thanks');
    }
}
