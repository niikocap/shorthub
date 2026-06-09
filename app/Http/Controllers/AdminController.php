<?php

namespace App\Http\Controllers;

use App\Models\ExcludedSubdomain;
use App\Models\Link;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalLinks = Link::count();
        $totalReports = Report::count();
        $pendingReports = Report::where('resolved', false)->count();
        $excludedCount = ExcludedSubdomain::count();

        return view('admin.index', compact(
            'totalUsers', 'totalLinks', 'totalReports', 'pendingReports', 'excludedCount'
        ));
    }

    public function users()
    {
        $users = User::withCount('links')->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function toggleUserRole(User $user)
    {
        $user->update([
            'role' => $user->isAdmin() ? 'user' : 'admin',
        ]);

        return back()->with('success', 'User role updated.');
    }

    public function links()
    {
        $links = Link::with('user')->latest()->paginate(20);
        return view('admin.links', compact('links'));
    }

    public function deactivateLink(Link $link)
    {
        $link->update(['is_active' => !$link->is_active]);
        return back()->with('success', 'Link status toggled.');
    }

    public function reports()
    {
        $reports = Report::with('link.user')->latest()->paginate(20);
        return view('admin.reports', compact('reports'));
    }

    public function resolveReport(Report $report)
    {
        $report->update(['resolved' => true]);
        return back()->with('success', 'Report marked as resolved.');
    }

    public function excludedSubdomains()
    {
        $subdomains = ExcludedSubdomain::latest()->paginate(20);
        return view('admin.excluded-subdomains', compact('subdomains'));
    }

    public function storeExcludedSubdomain(Request $request)
    {
        $validated = $request->validate([
            'subdomain' => 'required|alpha_dash|min:2|max:50|unique:excluded_subdomains,subdomain',
            'reason' => 'nullable|string|max:500',
        ]);

        ExcludedSubdomain::create($validated);

        return back()->with('success', 'Subdomain excluded successfully.');
    }

    public function deleteExcludedSubdomain(ExcludedSubdomain $excludedSubdomain)
    {
        $excludedSubdomain->delete();
        return back()->with('success', 'Excluded subdomain removed.');
    }
}
