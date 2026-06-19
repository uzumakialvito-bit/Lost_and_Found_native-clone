@extends('layouts.app')

@section('title', 'Manajemen Postingan - Admin Lost & Fine')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Manajemen Postingan Barang</h2>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Barang & Deskripsi</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td class="ps-4">#{{ $item->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($item->photos->count() > 0)
                                        <img src="{{ $item->first_photo_url }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;" alt="{{ $item->title }}">
                                    @else
                                        <div class="rounded me-3 bg-light d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 50px;">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('items.show', $item) }}" class="text-decoration-none text-dark fw-bold d-block" target="_blank">
                                            {{ \Illuminate\Support\Str::limit($item->title, 40) }}
                                        </a>
                                        <span class="badge {{ $item->type == 'lost' ? 'bg-danger' : 'bg-success' }} small">
                                            {{ $item->type_label }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $item->user->name }}</div>
                                <div class="text-muted small">{{ $item->user->email }}</div>
                            </td>
                            <td>{{ $item->category }}</td>
                            <td>
                                @if($item->status == 'active')
                                    <span class="badge bg-primary">Aktif</span>
                                @elseif($item->status == 'resolved')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">Ditutup</span>
                                @endif
                                
                                @if($item->reports->count() > 0)
                                    <div class="mt-1">
                                        <span class="badge bg-danger">
                                            <i class="bi bi-flag-fill me-1"></i> {{ $item->reports->count() }} Laporan
                                        </span>
                                    </div>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <form action="{{ route('admin.items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus postingan ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus Permanen">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Tidak ada data postingan barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($items->hasPages())
        <div class="card-footer bg-white pt-3 pb-0">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection
