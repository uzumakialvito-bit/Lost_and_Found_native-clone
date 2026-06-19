<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page with item listings and search/filter.
     */
    public function index(Request $request): View
    {
        $query = Item::with(['user', 'photos'])
            ->where('status', 'active')
            ->latest();

        // Filter by search keyword
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%")
                  ->orWhere('location', 'like', "%{$keyword}%");
            });
        }

        // Filter by type (lost/found)
        if ($request->filled('type') && in_array($request->type, ['lost', 'found'])) {
            $query->where('type', $request->type);
        }

        // Filter by category
        $validCategories = ['Elektronik', 'Dokumen', 'Aksesoris', 'Pakaian', 'Kartu Identitas', 'Lainnya'];
        if ($request->filled('category') && in_array($request->category, $validCategories)) {
            $query->where('category', $request->category);
        }

        $items = $query->paginate(20)->withQueryString();

        return view('home', compact('items'));
    }
}
