@extends('layouts.app')

@section('title', 'Admin Dashboard - Lost & Fine')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Dashboard Admin</h2>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-primary text-white h-100">
            <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                <i class="bi bi-people fs-1 mb-2"></i>
                <h5 class="card-title">Total Pengguna</h5>
                <h2 class="fw-bold mb-0">{{ $stats['total_users'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-info text-white h-100">
            <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                <i class="bi bi-box-seam fs-1 mb-2"></i>
                <h5 class="card-title">Total Laporan Barang</h5>
                <h2 class="fw-bold mb-0">{{ $stats['total_items'] }}</h2>
                <div class="small mt-2">
                    <span class="me-2 text-danger"><i class="bi bi-search me-1"></i> {{ $stats['lost_items'] }} Hilang</span>
                    <span class="text-success"><i class="bi bi-check-circle me-1"></i> {{ $stats['found_items'] }} Ditemukan</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-success text-white h-100">
            <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                <i class="bi bi-check2-all fs-1 mb-2"></i>
                <h5 class="card-title">Kasus Selesai</h5>
                <h2 class="fw-bold mb-0">{{ $stats['resolved_items'] }}</h2>
                <div class="small mt-2">Dari {{ $stats['total_items'] }} total laporan</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-danger text-white h-100">
            <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                <i class="bi bi-exclamation-triangle fs-1 mb-2"></i>
                <h5 class="card-title">Laporan Masalah</h5>
                <h2 class="fw-bold mb-0">{{ $stats['pending_reports'] }}</h2>
                <a href="{{ route('admin.reports') }}" class="text-white small text-decoration-none mt-2">Lihat detail <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Laporan Barang Terbaru -->
    <div class="col-md-8 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center pt-3 pb-2 border-bottom-0">
                <h5 class="fw-bold mb-0">Laporan Barang Terbaru</h5>
                <a href="{{ route('admin.items') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Barang</th>
                                <th>Pelapor</th>
                                <th>Status</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentItems as $item)
                                <tr>
                                    <td class="ps-4">
                                        <a href="{{ route('items.show', $item) }}" class="text-decoration-none text-dark fw-bold">
                                            {{ $item->title }}
                                        </a>
                                        <br>
                                        <span class="badge {{ $item->type == 'lost' ? 'bg-danger' : 'bg-success' }} small">
                                            {{ $item->type_label }}
                                        </span>
                                    </td>
                                    <td>{{ $item->user->name }}</td>
                                    <td>
                                        @if($item->status == 'active')
                                            <span class="badge bg-primary">Aktif</span>
                                        @elseif($item->status == 'resolved')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-secondary">Ditutup</span>
                                        @endif
                                    </td>
                                    <td><small class="text-muted">{{ $item->created_at->diffForHumans() }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada laporan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengguna Terbaru -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center pt-3 pb-2 border-bottom-0">
                <h5 class="fw-bold mb-0">Pengguna Baru</h5>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($recentUsers as $user)
                        <li class="list-group-item d-flex align-items-center py-3">
                            <img src="{{ $user->avatar_url }}" class="rounded-circle me-3" width="40" height="40" alt="Avatar">
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $user->name }}</h6>
                                <small class="text-muted">{{ $user->email }}</small>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-center py-4 text-muted">Belum ada pengguna.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
