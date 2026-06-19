<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemPhoto;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemController extends Controller
{
    /**
     * Show the form for creating a new item report.
     */
    public function create(): View
    {
        return view('items.create');
    }

    /**
     * Store a newly created item report.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'type'        => ['required', 'in:lost,found'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category'    => ['required', 'in:Elektronik,Dokumen,Aksesoris,Pakaian,Kartu Identitas,Lainnya'],
            'location'    => ['required', 'string', 'max:255'],
            'photos'      => ['nullable', 'array', 'max:3'],
            'photos.*'    => ['image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'type.required'        => 'Jenis laporan wajib dipilih.',
            'title.required'       => 'Judul barang wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'category.required'    => 'Kategori wajib dipilih.',
            'location.required'    => 'Lokasi wajib diisi.',
            'photos.max'           => 'Maksimal 3 foto per laporan.',
            'photos.*.image'       => 'File harus berupa gambar.',
            'photos.*.mimes'       => 'Format foto harus JPG atau PNG.',
            'photos.*.max'         => 'Ukuran setiap foto maksimal 2MB.',
        ]);

        $item = Item::create([
            'user_id'     => Auth::id(),
            'type'        => $request->type,
            'title'       => $request->title,
            'description' => $request->description,
            'category'    => $request->category,
            'location'    => $request->location,
            'status'      => 'active',
        ]);

        // Handle photo uploads (max 3)
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('items', 'public');
                ItemPhoto::create(['item_id' => $item->id, 'path' => $path]);
            }
        }

        // Notify users who posted the opposite type in the same category
        $oppositeType = $request->type === 'lost' ? 'found' : 'lost';
        $relatedItems = Item::where('type', $oppositeType)
            ->where('category', $request->category)
            ->where('status', 'active')
            ->where('user_id', '!=', Auth::id())
            ->get();

        foreach ($relatedItems as $relatedItem) {
            Notification::create([
                'user_id' => $relatedItem->user_id,
                'item_id' => $item->id,
                'message' => "Ada laporan baru pada kategori '{$item->category}' yang mungkin relevan dengan laporan Anda: \"{$item->title}\".",
            ]);
        }

        $typeLabel = $request->type === 'lost' ? 'kehilangan' : 'penemuan';
        return redirect()->route('items.show', $item)->with('success', "Laporan {$typeLabel} berhasil dikirim!");
    }

    /**
     * Display the specified item.
     */
    public function show(Item $item): View
    {
        $item->load(['user', 'photos']);
        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified item.
     */
    public function edit(Item $item): View
    {
        $this->authorize('update', $item);
        return view('items.edit', compact('item'));
    }

    /**
     * Update the specified item.
     */
    public function update(Request $request, Item $item): RedirectResponse
    {
        $this->authorize('update', $item);

        $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category'    => ['required', 'in:Elektronik,Dokumen,Aksesoris,Pakaian,Kartu Identitas,Lainnya'],
            'location'    => ['required', 'string', 'max:255'],
            'status'      => ['required', 'in:active,resolved,closed'],
            'photos'      => ['nullable', 'array', 'max:3'],
            'photos.*'    => ['image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'delete_photos' => ['nullable', 'array'],
            'delete_photos.*' => ['exists:item_photos,id'],
        ], [
            'photos.max'           => 'Maksimal 3 foto tambahan.',
            'photos.*.image'       => 'File harus berupa gambar.',
            'photos.*.mimes'       => 'Format foto harus JPG atau PNG.',
            'photos.*.max'         => 'Ukuran setiap foto maksimal 2MB.',
        ]);

        $item->update($request->only('title', 'description', 'category', 'location', 'status'));

        // Handle deleted photos
        if ($request->has('delete_photos')) {
            $photosToDelete = ItemPhoto::whereIn('id', $request->delete_photos)
                                       ->where('item_id', $item->id)
                                       ->get();
            foreach ($photosToDelete as $photo) {
                Storage::disk('public')->delete($photo->path);
                $photo->delete();
            }
        }

        // Handle new photo uploads
        if ($request->hasFile('photos')) {
            $currentPhotoCount = $item->photos()->count();
            $newPhotosCount = count($request->file('photos'));
            
            if ($currentPhotoCount + $newPhotosCount > 3) {
                return back()->withErrors(['photos' => 'Total foto tidak boleh lebih dari 3 (termasuk yang sudah ada).'])->withInput();
            }

            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('items', 'public');
                ItemPhoto::create(['item_id' => $item->id, 'path' => $path]);
            }
        }

        return redirect()->route('items.show', $item)->with('success', 'Laporan berhasil diperbarui.');
    }

    /**
     * Remove the specified item.
     */
    public function destroy(Item $item): RedirectResponse
    {
        $this->authorize('delete', $item);

        // Delete all related photos from storage
        foreach ($item->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }

        $item->delete();

        return redirect()->route('home')->with('success', 'Laporan berhasil dihapus.');
    }

    /**
     * Display items posted by the authenticated user.
     */
    public function myItems(): View
    {
        $items = Auth::user()->items()->with('photos')->latest()->paginate(10);
        return view('items.my-items', compact('items'));
    }
}
