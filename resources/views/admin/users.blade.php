@extends('layouts.app')

@section('title', 'Manajemen Pengguna - Admin Lost & Fine')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Manajemen Pengguna</h2>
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
                        <th class="ps-4">Pengguna</th>
                        <th>Kontak</th>
                        <th>Role / Status</th>
                        <th>Total Postingan</th>
                        <th>Terdaftar</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $user->avatar_url }}" class="rounded-circle me-3" style="width: 40px; height: 40px; object-fit: cover;" alt="Avatar">
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $user->name }}</h6>
                                        <small class="text-muted">{{ $user->nim_nik ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><a href="mailto:{{ $user->email }}" class="text-decoration-none">{{ $user->email }}</a></div>
                                @if($user->phone)
                                    <div class="small text-muted">{{ $user->phone }}</div>
                                @endif
                            </td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-dark">Admin</span>
                                @elseif($user->role === 'suspended')
                                    <span class="badge bg-danger">Ditangguhkan</span>
                                @else
                                    <span class="badge bg-success">Aktif</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary rounded-pill">{{ $user->items_count }}</span>
                            </td>
                            <td>
                                <small>{{ $user->created_at->format('d M Y') }}</small>
                            </td>
                            <td class="text-end pe-4">
                                @if(!$user->isAdmin())
                                    <form action="{{ route('admin.users.suspend', $user) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        @if($user->role === 'suspended')
                                            <button type="submit" class="btn btn-sm btn-success" title="Aktifkan Akun">
                                                <i class="bi bi-check-circle me-1"></i> Aktifkan
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-warning" title="Tangguhkan Akun" onclick="return confirm('Yakin ingin menangguhkan pengguna ini? Mereka tidak akan bisa login.')">
                                                <i class="bi bi-slash-circle me-1"></i> Tangguhkan
                                            </button>
                                        @endif
                                    </form>
                                @else
                                    <span class="badge bg-light text-dark border">Tidak ada aksi</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
        <div class="card-footer bg-white pt-3 pb-0">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
