<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard with statistics.
     */
    public function dashboard(): View
    {
        $stats = [
            'total_users'       => User::count(),
            'total_items'       => Item::count(),
            'active_items'      => Item::where('status', 'active')->count(),
            'resolved_items'    => Item::where('status', 'resolved')->count(),
            'lost_items'        => Item::where('type', 'lost')->count(),
            'found_items'       => Item::where('type', 'found')->count(),
            'pending_reports'   => Report::count(),
        ];

        $recentItems = Item::with('user')->latest()->limit(10)->get();
        $recentUsers = User::latest()->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'recentItems', 'recentUsers'));
    }

    /**
     * List all items for admin moderation.
     */
    public function items(Request $request): View
    {
        $items = Item::with(['user', 'photos', 'reports'])
            ->latest()
            ->paginate(20);

        return view('admin.items', compact('items'));
    }

    /**
     * Delete an item (admin moderation).
     */
    public function destroyItem(Item $item): RedirectResponse
    {
        foreach ($item->photos as $photo) {
            \Storage::disk('public')->delete($photo->path);
        }
        $item->delete();

        return redirect()->route('admin.items')->with('success', 'Postingan berhasil dihapus.');
    }

    /**
     * List all users for admin management.
     */
    public function users(): View
    {
        $users = User::withCount('items')->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    /**
     * Suspend or unsuspend a user (toggle role between user and suspended).
     */
    public function toggleSuspend(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Tidak dapat menangguhkan akun Admin.');
        }

        $user->update(['role' => $user->role === 'user' ? 'suspended' : 'user']);
        $action = $user->role === 'suspended' ? 'ditangguhkan' : 'diaktifkan kembali';

        return back()->with('success', "Akun {$user->name} berhasil {$action}.");
    }

    /**
     * List all flagged reports.
     */
    public function reports(): View
    {
        $reports = Report::with(['reporter', 'item.user'])->latest()->paginate(20);
        return view('admin.reports', compact('reports'));
    }

    /**
     * Dismiss (delete) a report.
     */
    public function dismissReport(Report $report): RedirectResponse
    {
        $report->delete();
        return back()->with('success', 'Laporan berhasil diabaikan.');
    }
}
