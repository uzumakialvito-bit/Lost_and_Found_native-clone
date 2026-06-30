@extends('layouts.app')

@section('title', 'Laporan Saya - Lost & Fine')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="fw-bold">Laporan Saya</h2>
        <p class="text-muted">Kelola barang yang Anda laporkan hilang atau ditemukan.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <a href="{{ route('items.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Buat Laporan Baru
        </a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Barang</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    @if($item->photos->count() > 0)
                                        <img src="{{ $item->first_photo_url }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;" alt="{{ $item->title }}">
                                    @else
                                        <div class="rounded me-3 bg-light d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 50px;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h6 class="mb-1">
                                            <a href="{{ route('items.show', $item) }}" class="text-decoration-none text-dark fw-bold">
                                                {{ $item->title }}
                                            </a>
                                        </h6>
                                        <span class="badge {{ $item->type == 'lost' ? 'bg-danger' : 'bg-success' }} small">
                                            {{ $item->type_label }}
                                        </span>
                                    </div>
                                </div>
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
                            </td>
                            <td>
                                <div class="small">{{ $item->created_at->format('d M Y') }}</div>
                                <div class="text-muted small">{{ $item->created_at->format('H:i') }}</div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-outline-secondary" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-inbox fs-1 d-block mb-3"></i>
                                    <p class="mb-0">Belum ada laporan yang Anda buat.</p>
                                </div>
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
