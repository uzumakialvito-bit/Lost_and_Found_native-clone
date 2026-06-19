@extends('layouts.app')

@section('title', 'Laporan Masalah - Admin Lost & Fine')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Laporan Masalah dari Pengguna</h2>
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
                        <th class="ps-4">Pelapor</th>
                        <th>Barang yang Dilaporkan</th>
                        <th>Alasan Laporan</th>
                        <th>Tanggal</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">{{ $report->reporter->name }}</div>
                                <small class="text-muted">{{ $report->reporter->email }}</small>
                            </td>
                            <td>
                                @if($report->item)
                                    <a href="{{ route('items.show', $report->item) }}" target="_blank" class="text-decoration-none fw-bold">
                                        {{ \Illuminate\Support\Str::limit($report->item->title, 30) }}
                                    </a>
                                    <div class="small text-muted">Milik: {{ $report->item->user->name }}</div>
                                @else
                                    <span class="text-muted fst-italic">Barang telah dihapus</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-danger mb-1">{{ $report->reason }}</span>
                                <div class="small" style="max-width: 250px;">{{ $report->details }}</div>
                            </td>
                            <td>
                                <small>{{ $report->created_at->format('d M Y, H:i') }}</small>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    @if($report->item)
                                        <form action="{{ route('admin.items.destroy', $report->item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus postingan bermasalah ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Postingan">
                                                <i class="bi bi-trash"></i> Hapus Post
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <form action="{{ route('admin.reports.dismiss', $report) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Abaikan dan hapus laporan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Abaikan Laporan">
                                            <i class="bi bi-x-circle"></i> Abaikan
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-check-circle fs-1 d-block mb-3 text-success"></i>
                                Tidak ada laporan masalah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($reports->hasPages())
        <div class="card-footer bg-white pt-3 pb-0">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
