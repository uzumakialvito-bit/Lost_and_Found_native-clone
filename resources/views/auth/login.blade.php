@extends('layouts.app')

@section('title', 'Masuk - Lost & Found')

@section('content')
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card card-custom p-3 p-md-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" width="80" height="80" class="rounded-circle shadow-sm" style="object-fit: cover; border: 3px solid var(--bg-soft-purple);">
                        </div>
                        <h3 class="fw-bold mb-1">Selamat Datang Kembali!</h3>
                        <p class="text-muted">Masuk ke akun Lost & Found Amikom Anda.</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold text-secondary">Email Institusi</label>
                            <input type="email" class="form-control form-control-lg bg-light border-0 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nim@students.amikom.ac.id" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label fw-semibold text-secondary mb-0">Password</label>
                            </div>
                            <input type="password" class="form-control form-control-lg bg-light border-0 @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input shadow-none" id="remember" name="remember">
                            <label class="form-check-label text-muted" for="remember">Ingat Saya</label>
                        </div>

                        <button type="submit" class="btn btn-primary-custom btn-lg w-100 mb-3">Masuk Sekarang</button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: var(--secondary-color);">Daftar di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
