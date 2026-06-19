@extends('layouts.app')

@section('title', 'Daftar - Lost & Found')

@section('content')
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card card-custom p-3 p-md-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" width="80" height="80" class="rounded-circle shadow-sm" style="object-fit: cover; border: 3px solid var(--bg-soft-purple);">
                        </div>
                        <h3 class="fw-bold mb-1">Buat Akun Baru</h3>
                        <p class="text-muted">Bergabung dengan komunitas Lost & Found Amikom.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-lg bg-light border-0 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Budi Santoso" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold text-secondary">Email Institusi (@students.amikom.ac.id)</label>
                            <input type="email" class="form-control form-control-lg bg-light border-0 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nim@students.amikom.ac.id" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="nim_nik" class="form-label fw-semibold text-secondary">NIM / NIK <span class="text-muted fw-normal">(Opsional)</span></label>
                                <input type="text" class="form-control form-control-lg bg-light border-0 @error('nim_nik') is-invalid @enderror" id="nim_nik" name="nim_nik" value="{{ old('nim_nik') }}" placeholder="24.11.1234">
                                @error('nim_nik')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="phone" class="form-label fw-semibold text-secondary">No. WhatsApp <span class="text-muted fw-normal">(Opsional)</span></label>
                                <input type="text" class="form-control form-control-lg bg-light border-0 @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08123456789">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="password" class="form-label fw-semibold text-secondary">Password</label>
                                <input type="password" class="form-control form-control-lg bg-light border-0 @error('password') is-invalid @enderror" id="password" name="password" placeholder="Min. 8 karakter" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold text-secondary">Konfirmasi Password</label>
                                <input type="password" class="form-control form-control-lg bg-light border-0" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom btn-lg w-100 mb-3 mt-2">Daftar Sekarang</button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: var(--secondary-color);">Masuk di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
