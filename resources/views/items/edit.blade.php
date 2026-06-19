@extends('layouts.app')

@section('title', 'Edit Laporan - Lost & Fine')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h4 class="mb-0">Edit Laporan</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    
                    <div class="mb-3">
                        <label class="form-label d-block fw-bold">Jenis Laporan</label>
                        <input type="text" class="form-control" value="{{ $item->type_label }}" disabled>
                        <div class="form-text">Jenis laporan tidak dapat diubah.</div>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold">Nama/Judul Barang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $item->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                @foreach(['Elektronik', 'Dokumen', 'Aksesoris', 'Pakaian', 'Kartu Identitas', 'Lainnya'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $item->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="location" class="form-label fw-bold">Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $item->location) }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Deskripsi Detail <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description', $item->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Foto Barang Saat Ini</label>
                        @if($item->photos->count() > 0)
                            <div class="row g-2 mb-3">
                                @foreach($item->photos as $photo)
                                    <div class="col-auto position-relative">
                                        <img src="{{ Storage::url($photo->path) }}" alt="Foto Barang" class="img-thumbnail" style="height: 100px; width: 100px; object-fit: cover;">
                                        <div class="form-check mt-1">
                                            <input class="form-check-input" type="checkbox" name="delete_photos[]" value="{{ $photo->id }}" id="delete_photo_{{ $photo->id }}">
                                            <label class="form-check-label text-danger small" for="delete_photo_{{ $photo->id }}">
                                                Hapus Foto
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted small">Belum ada foto.</p>
                        @endif

                        <label for="photos" class="form-label fw-bold">Tambah Foto Baru</label>
                        <input class="form-control @error('photos') is-invalid @enderror @error('photos.*') is-invalid @enderror" type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/jpg" multiple>
                        <div class="form-text">Format yang didukung: JPG, PNG. Maksimal 2MB per foto. Total foto (lama + baru) maksimal 3.</div>
                        @error('photos')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        @error('photos.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-bold">Status Laporan <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="active" {{ old('status', $item->status) == 'active' ? 'selected' : '' }}>Aktif (Belum Selesai)</option>
                            <option value="resolved" {{ old('status', $item->status) == 'resolved' ? 'selected' : '' }}>Selesai (Barang Telah Kembali/Ditemukan)</option>
                            <option value="closed" {{ old('status', $item->status) == 'closed' ? 'selected' : '' }}>Tutup (Batalkan Laporan)</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('items.show', $item) }}" class="btn btn-light me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
