@extends('layouts.app')

@section('title', 'Buat Laporan - Lost & Fine')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h4 class="mb-0">Buat Laporan Baru</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label d-block fw-bold">Jenis Laporan</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="type" id="type_lost" value="lost" {{ old('type') == 'lost' ? 'checked' : '' }} required>
                            <label class="btn btn-outline-danger" for="type_lost">
                                <i class="bi bi-search me-2"></i>Kehilangan Barang
                            </label>

                            <input type="radio" class="btn-check" name="type" id="type_found" value="found" {{ old('type') == 'found' ? 'checked' : '' }} required>
                            <label class="btn btn-outline-success" for="type_found">
                                <i class="bi bi-box-seam me-2"></i>Menemukan Barang
                            </label>
                        </div>
                        @error('type')
                            <div class="text-danger mt-1 small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold">Nama/Judul Barang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Kunci Motor Honda, Dompet Hitam" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                <option value="">Pilih Kategori...</option>
                                @foreach(['Elektronik', 'Dokumen', 'Aksesoris', 'Pakaian', 'Kartu Identitas', 'Lainnya'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="location" class="form-label fw-bold">Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}" placeholder="Contoh: Parkiran Depan, Gedung 4 Lantai 2" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Deskripsi Detail <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Jelaskan ciri-ciri khusus, warna, merek, waktu kejadian, dll." required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="photos" class="form-label fw-bold">Foto Barang (Maksimal 3)</label>
                        <input class="form-control @error('photos') is-invalid @enderror @error('photos.*') is-invalid @enderror" type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/jpg" multiple>
                        <div class="form-text">Format yang didukung: JPG, PNG. Maksimal 2MB per foto.</div>
                        @error('photos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @error('photos.*')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('home') }}" class="btn btn-light me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
