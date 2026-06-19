@php
    $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
    $notifications = auth()->user()->notifications()->latest()->take(5)->get();
@endphp

<li class="nav-item dropdown me-3">
    <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-bell fs-5"></i>
        @if($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                <span class="visually-hidden">notifikasi belum dibaca</span>
            </span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="notificationDropdown" style="width: 320px; max-height: 400px; overflow-y: auto;">
        <li class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center bg-light">
            <span class="fw-bold">Notifikasi</span>
            @if($unreadCount > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST" class="m-0 p-0">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 text-decoration-none small">Tandai semua dibaca</button>
                </form>
            @endif
        </li>
        
        @forelse($notifications as $notif)
            <li>
                <div class="dropdown-item py-3 border-bottom {{ !$notif->is_read ? 'bg-light' : '' }}" style="white-space: normal;">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $notif->created_at->diffForHumans() }}</small>
                        @if(!$notif->is_read)
                            <form action="{{ route('notifications.read', $notif) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-link p-0 text-primary" title="Tandai dibaca"><i class="bi bi-check2-all"></i></button>
                            </form>
                        @endif
                    </div>
                    <p class="mb-1 small text-wrap">{{ $notif->message }}</p>
                    @if($notif->item_id)
                        <a href="{{ route('items.show', $notif->item_id) }}" class="btn btn-sm btn-outline-primary mt-2">Lihat Postingan</a>
                    @endif
                </div>
            </li>
        @empty
            <li class="text-center py-4 text-muted">
                <i class="bi bi-bell-slash fs-4 d-block mb-2"></i>
                <small>Tidak ada notifikasi</small>
            </li>
        @endforelse
        
        @if($notifications->count() > 0)
            <li class="text-center py-2 bg-light">
                <small class="text-muted">Menampilkan 5 notifikasi terbaru</small>
            </li>
        @endif
    </ul>
</li>
