@extends('layouts.app')

@section('title', $item->title . ' - Lost & Fine')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4">
            @if($item->photos->count() > 0)
                <div id="itemCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" style="height: 400px;">
                        @foreach($item->photos as $index => $photo)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }} h-100">
                                <img src="{{ asset('storage/' . $photo->path) }}" class="d-block w-100 h-100" style="object-fit: cover;" alt="Foto Barang">
                            </div>
                        @endforeach
                    </div>
                    @if($item->photos->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#itemCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#itemCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    @endif
                </div>
            @else
                <div class="bg-light text-center py-5" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                    <span class="text-muted"><i class="fas fa-camera me-2"></i>Tidak ada foto</span>
                </div>
            @endif

            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge {{ $item->type == 'lost' ? 'bg-danger' : 'bg-success' }} mb-2 px-3 py-2">
                            <i class="fas {{ $item->type == 'lost' ? 'fa-search' : 'fa-check-circle' }} me-1"></i> Laporan {{ $item->type_label }}
                        </span>
                        <span class="badge bg-secondary mb-2 px-3 py-2 ms-1">
                            {{ $item->category }}
                        </span>
                        @if($item->status != 'active')
                            <span class="badge bg-dark mb-2 px-3 py-2 ms-1">
                                Status: {{ $item->status_label }}
                            </span>
                        @endif
                        <h2 class="card-title fw-bold mb-0">{{ $item->title }}</h2>
                    </div>
                    
                    @can('update', $item)
                        <div class="dropdown">
                            <button class="btn btn-light" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('items.edit', $item) }}"><i class="fas fa-pencil-alt me-2"></i>Edit</a></li>
                                <li>
                                    <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger"><i class="fas fa-trash me-2"></i>Hapus</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endcan
                </div>

                <p class="text-muted mb-4">
                    <i class="fas fa-clock me-1"></i> Diposting {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                    <span class="mx-2">•</span>
                    <i class="fas fa-map-marker-alt me-1"></i> Lokasi: <strong>{{ $item->location }}</strong>
                </p>

                <h5 class="fw-bold">Deskripsi</h5>
                <p class="card-text" style="white-space: pre-wrap;">{{ $item->description }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Informasi Pelapor</h5>
                <div class="d-flex align-items-center mb-4">
                    <img src="{{ $item->user->avatar_url }}" class="rounded-circle me-3" width="60" height="60" alt="Avatar">
                    <div>
                        <h6 class="mb-1 fw-bold">{{ $item->user->name }}</h6>
                        @if($item->user->nim_nik)
                            <p class="text-muted mb-0 small">{{ $item->user->nim_nik }}</p>
                        @endif
                    </div>
                </div>

                <div class="d-grid gap-2">
                    @if($item->user->phone)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->user->phone) }}" target="_blank" class="btn btn-success">
                            <i class="fab fa-whatsapp me-2"></i>Hubungi WhatsApp
                        </a>
                    @endif
                    <a href="mailto:{{ $item->user->email }}" class="btn btn-outline-primary">
                        <i class="fas fa-envelope me-2"></i>Kirim Email
                    </a>
                </div>
            </div>
        </div>

        @auth
            @if(Auth::id() !== $item->user_id)
                <div class="text-center mt-4">
                    <button type="button" class="btn btn-link text-danger text-decoration-none" data-bs-toggle="modal" data-bs-target="#reportModal">
                        <i class="bi bi-flag me-1"></i> Laporkan Postingan Ini
                    </button>
                </div>

                <!-- Report Modal -->
                <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title fw-bold" id="reportModalLabel"><i class="bi bi-flag me-2"></i>Laporkan Postingan</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('items.report', $item) }}" method="POST">
                                @csrf
                                <div class="modal-body p-4">
                                    <p class="text-muted small mb-4">Laporan Anda bersifat anonim dan akan ditinjau oleh Admin. Jika postingan ini melanggar aturan atau merupakan penipuan, harap beri tahu kami.</p>
                                    
                                    <div class="mb-3">
                                        <label for="reason" class="form-label fw-bold">Alasan Pelaporan</label>
                                        <select class="form-select" id="reason" name="reason" required>
                                            <option value="">Pilih Alasan...</option>
                                            <option value="Penipuan / Spam">Penipuan / Spam</option>
                                            <option value="Informasi Palsu">Informasi Palsu</option>
                                            <option value="Konten Tidak Pantas">Konten Tidak Pantas</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="details" class="form-label fw-bold">Detail Tambahan</label>
                                        <textarea class="form-control" id="details" name="details" rows="3" placeholder="Jelaskan secara singkat mengapa postingan ini bermasalah..." required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer bg-light">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger">Kirim Laporan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endauth
    </div>
</div>
@endsection
