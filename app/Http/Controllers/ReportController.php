<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Store a newly created report in storage.
     */
    public function store(Request $request, Item $item): RedirectResponse
    {
        $request->validate([
            'reason'  => ['required', 'string', 'max:100'],
            'details' => ['required', 'string', 'max:1000'],
        ]);

        // Prevent users from reporting their own items
        if ($item->user_id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat melaporkan postingan Anda sendiri.');
        }

        // Prevent duplicate reports from the same user for the same item
        $existingReport = Report::where('item_id', $item->id)
            ->where('reporter_id', $request->user()->id)
            ->first();

        if ($existingReport) {
            return back()->with('error', 'Anda sudah melaporkan postingan ini sebelumnya.');
        }

        Report::create([
            'item_id'     => $item->id,
            'reporter_id' => $request->user()->id,
            'reason'      => $request->reason,
            'details'     => $request->details,
        ]);

        return back()->with('success', 'Laporan berhasil dikirim dan akan ditinjau oleh Admin.');
    }
}
