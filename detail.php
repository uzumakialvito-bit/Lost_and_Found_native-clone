<?php
// detail.php - Item detail page
require_once 'includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = "ID barang tidak valid.";
    header("Location: index.php");
    exit();
}

try {
    // 1. Fetch item details with user contact info
    $stmt = $pdo->prepare("SELECT i.*, u.name as user_name, u.email as user_email, u.phone as user_phone, u.avatar as user_avatar, u.created_at as user_created_at 
                           FROM items i 
                           JOIN users u ON u.id = i.user_id 
                           WHERE i.id = :id");
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();
    
    if (!$item) {
        $_SESSION['error'] = "Barang tidak ditemukan.";
        header("Location: index.php");
        exit();
    }
    
    // 2. Fetch all photos for this item
    $photoStmt = $pdo->prepare("SELECT * FROM item_photos WHERE item_id = :item_id");
    $photoStmt->execute([':item_id' => $id]);
    $photos = $photoStmt->fetchAll();
    
} catch (PDOException $e) {
    $_SESSION['error'] = "Kesalahan database: " . $e->getMessage();
    header("Location: index.php");
    exit();
}

// Convert type labels
$typeLabel = ($item->type == 'lost') ? 'Kehilangan' : 'Penemuan';
$typeClass = ($item->type == 'lost') ? 'badge-lost' : 'badge-found';
$typeIcon = ($item->type == 'lost') ? 'fa-search' : 'fa-check-circle';

// Format user creation date
$userSince = isset($item->user_created_at) ? date('M Y', strtotime($item->user_created_at)) : 'Okt 2023';

$pageTitle = "Detail " . htmlspecialchars($item->title) . " - Lost & Found";
include 'includes/header.php';
?>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-primary">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail <?= htmlspecialchars($item->title) ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Bagian Foto & Deskripsi -->
        <div class="col-lg-8 mb-4">
            <div class="card card-custom p-0 border-0 mb-4">
                <!-- Carousel Foto -->
                <div id="itemPhotoCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" style="max-height: 400px; border-radius: 24px 24px 0 0;">
                        <?php if(empty($photos)): ?>
                            <div class="carousel-item active">
                                <img src="https://placehold.co/800x400/eef2ff/6366f1?text=Tanpa+Foto" class="d-block w-100 object-fit-cover" alt="Tanpa Foto" style="height: 400px;">
                            </div>
                        <?php else: ?>
                            <?php foreach($photos as $index => $photo): ?>
                                <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                                    <img src="<?= htmlspecialchars($photo->path) ?>" class="d-block w-100 object-fit-cover" alt="Foto Barang" style="height: 400px;" onerror="this.src='https://placehold.co/800x400/eef2ff/6366f1?text=Gagal+Memuat+Foto';">
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <?php if(count($photos) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#itemPhotoCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#itemPhotoCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    <?php endif; ?>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge badge-custom <?= $typeClass ?> me-2">
                            <i class="fas <?= $typeIcon ?> me-1"></i> Laporan <?= htmlspecialchars($typeLabel) ?>
                        </span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><?= htmlspecialchars($item->category) ?></span>
                        <span class="badge bg-secondary ms-2 text-white px-3 py-2 rounded-pill"><?= strtoupper(htmlspecialchars($item->status)) ?></span>
                    </div>
                    
                    <h2 class="fw-bold mb-4"><?= htmlspecialchars($item->title) ?></h2>
                    
                    <div class="row mb-4 bg-light rounded-4 p-4 mx-0">
                        <div class="col-sm-6 mb-3 mb-sm-0">
                            <p class="text-muted small fw-bold mb-1"><i class="fas fa-map-marker-alt text-danger me-1"></i> Lokasi Kejadian</p>
                            <p class="fw-bold mb-0"><?= htmlspecialchars($item->location) ?></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small fw-bold mb-1"><i class="fas fa-calendar-alt text-primary me-1"></i> Dilaporkan Pada</p>
                            <p class="fw-bold mb-0"><?= date('d F Y', strtotime($item->created_at)) ?></p>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3">Deskripsi Detail</h5>
                    <p class="text-secondary" style="line-height: 1.8; white-space: pre-line;">
                        <?= htmlspecialchars($item->description) ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Bagian Pelapor & Kontak -->
        <div class="col-lg-4">
            <div class="card card-custom p-4 border-0 mb-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4 pb-3 border-bottom">Informasi Pelapor</h5>
                
                <div class="d-flex align-items-center mb-4">
                    <?php 
                        $userAvatar = !empty($item->user_avatar) ? $item->user_avatar : 'https://ui-avatars.com/api/?name=' . urlencode($item->user_name) . '&background=random';
                    ?>
                    <img src="<?= htmlspecialchars($userAvatar) ?>" alt="Avatar" class="rounded-circle me-3" width="60" height="60" style="object-fit:cover;">
                    <div>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($item->user_name) ?></h6>
                        <p class="text-muted small mb-0">Anggota sejak <?= $userSince ?></p>
                    </div>
                </div>

                <div class="d-grid gap-3">
                    <?php if (!empty($item->user_phone)): ?>
                        <?php 
                            // Format number to international format 62xxx
                            $cleanPhone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $item->user_phone));
                        ?>
                        <a href="https://wa.me/<?= $cleanPhone ?>" target="_blank" class="btn btn-success rounded-pill fw-bold py-2">
                            <i class="fab fa-whatsapp me-2"></i> Hubungi WhatsApp
                        </a>
                    <?php endif; ?>
                    <a href="mailto:<?= htmlspecialchars($item->user_email) ?>" class="btn btn-outline-primary rounded-pill fw-bold py-2">
                        <i class="fas fa-envelope me-2"></i> Kirim Email
                    </a>
                </div>

                <div class="mt-4 pt-3 border-top text-center">
                    <p class="text-muted small mb-0"><i class="fas fa-shield-alt text-success me-1"></i> Pastikan untuk bertemu di tempat ramai dan aman kampus saat mengembalikan barang.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
