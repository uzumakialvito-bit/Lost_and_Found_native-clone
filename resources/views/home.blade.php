@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="position-relative" style="margin-top: -80px; padding-top: 140px; padding-bottom: 80px; background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('{{ asset('images/amikom-building.jpg') }}') top center/cover no-repeat;">
    <div class="container position-relative z-index-1 text-center">
        <h1 class="display-4 fw-bold text-white mb-3">Kehilangan atau Menemukan Barang?</h1>
        <p class="lead text-light mb-5 mx-auto" style="max-width: 600px;">Platform komunitas Amikom untuk membantu menemukan kembali barang berharga Anda dengan cepat dan mudah.</p>
        
        <!-- Search & Filter Container -->
        <div class="card-custom mx-auto p-2 p-md-3" style="max-width: 800px;">
            <form action="{{ route('home') }}" method="GET">
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-0 ps-3 pe-1"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="q" class="form-control border-0 shadow-none" placeholder="Cari barang, deskripsi, atau lokasi..." value="{{ request('q') }}">
                        </div>
                    </div>
                    <div class="col-md-3 border-start">
                        <select name="type" class="form-select border-0 shadow-none">
                            <option value="">Semua Jenis</option>
                            <option value="lost" {{ request('type') == 'lost' ? 'selected' : '' }}>Kehilangan</option>
                            <option value="found" {{ request('type') == 'found' ? 'selected' : '' }}>Penemuan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary-custom w-100 py-2">Cari Barang</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container my-5">
    
    <!-- Category Pills -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
        <a href="{{ route('home', array_merge(request()->query(), ['category' => ''])) }}" class="pill-category {{ request('category') == '' ? 'active' : '' }}">
            Semua
        </a>
        <a href="{{ route('home', array_merge(request()->query(), ['category' => 'Elektronik'])) }}" class="pill-category {{ request('category') == 'Elektronik' ? 'active' : '' }}">
            <i class="fas fa-laptop me-1"></i> Elektronik
        </a>
        <a href="{{ route('home', array_merge(request()->query(), ['category' => 'Dokumen'])) }}" class="pill-category {{ request('category') == 'Dokumen' ? 'active' : '' }}">
            <i class="fas fa-file-alt me-1"></i> Dokumen
        </a>
        <a href="{{ route('home', array_merge(request()->query(), ['category' => 'Aksesoris'])) }}" class="pill-category {{ request('category') == 'Aksesoris' ? 'active' : '' }}">
            <i class="fas fa-ring me-1"></i> Aksesoris
        </a>
        <a href="{{ route('home', array_merge(request()->query(), ['category' => 'Pakaian'])) }}" class="pill-category {{ request('category') == 'Pakaian' ? 'active' : '' }}">
            <i class="fas fa-tshirt me-1"></i> Pakaian
        </a>
        <a href="{{ route('home', array_merge(request()->query(), ['category' => 'Kartu Identitas'])) }}" class="pill-category {{ request('category') == 'Kartu Identitas' ? 'active' : '' }}">
            <i class="fas fa-id-card me-1"></i> Kartu Identitas
        </a>
        <a href="{{ route('home', array_merge(request()->query(), ['category' => 'Lainnya'])) }}" class="pill-category {{ request('category') == 'Lainnya' ? 'active' : '' }}">
            <i class="fas fa-box me-1"></i> Lainnya
        </a>
    </div>

    <!-- Items Grid -->
    <div class="row g-4">
        @forelse($items as $item)
            <div class="col-md-4 col-lg-3">
                <div class="card card-custom h-100">
                    <div class="position-relative card-img-top bg-light" style="height: 220px; overflow: hidden;">
                        <img src="{{ $item->first_photo_url }}" class="w-100 h-100" alt="{{ $item->title }}" style="object-fit: cover;" onerror="this.onerror=null;this.src='https://placehold.co/600x400/eef2ff/6366f1?text=Tanpa+Foto';">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge badge-custom {{ $item->type == 'lost' ? 'badge-lost' : 'badge-found' }} shadow-sm">
                                <i class="fas {{ $item->type == 'lost' ? 'fa-search' : 'fa-check-circle' }} me-1"></i> {{ $item->type_label }}
                            </span>
                        </div>
                        <div class="position-absolute bottom-0 start-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 rounded-pill px-3 py-2 border border-white border-opacity-25">
                                {{ $item->category }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="card-title fw-bold mb-3 text-truncate">{{ $item->title }}</h5>
                        <div class="mb-3">
                            <div class="d-flex align-items-center text-muted small mb-2">
                                <i class="fas fa-map-marker-alt text-danger me-2"></i> 
                                <span class="text-truncate">{{ $item->location }}</span>
                            </div>
                            <div class="d-flex align-items-center text-muted small">
                                <i class="fas fa-clock text-primary me-2"></i> 
                                <span>{{ $item->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="mt-auto d-flex align-items-center justify-content-between pt-3 border-top">
                            <div class="d-flex align-items-center">
                                <img src="{{ $item->user->avatar_url }}" class="rounded-circle me-2" width="24" height="24">
                                <span class="small text-muted text-truncate" style="max-width: 100px;">{{ $item->user->name }}</span>
                            </div>
                            <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-light rounded-pill px-3 fw-bold text-primary">Detail <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty" height="200" class="mb-4 opacity-75">
                <h4 class="fw-bold text-muted">Belum ada laporan barang</h4>
                <p class="text-secondary">Jadilah yang pertama membuat laporan kehilangan atau penemuan barang.</p>
                <a href="{{ route('items.create') }}" class="btn btn-primary-custom mt-2">Buat Laporan Sekarang</a>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $items->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
