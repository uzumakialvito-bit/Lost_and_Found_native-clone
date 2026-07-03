<?php
// my_items.php - Manage my reports
require_once 'includes/auth.php';
require_login();

$userId = $_SESSION['user_id'];
$error = '';

// Handle POST actions: update status or delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;

    if ($itemId > 0) {
        try {
            // First verify this item belongs to the logged-in user
            $verifyStmt = $pdo->prepare("SELECT id FROM items WHERE id = :id AND user_id = :user_id");
            $verifyStmt->execute([':id' => $itemId, ':user_id' => $userId]);

            if ($verifyStmt->fetch()) {
                if ($action === 'delete') {
                    // Delete photos from disk first
                    $photoStmt = $pdo->prepare("SELECT path FROM item_photos WHERE item_id = :item_id");
                    $photoStmt->execute([':item_id' => $itemId]);
                    $photos = $photoStmt->fetchAll();
                    foreach ($photos as $photo) {
                        $filePath = __DIR__ . '/' . $photo->path;
                        if (file_exists($filePath)) {
                            unlink($filePath);
                        }
                    }
                    // Delete item (cascades to photos in DB)
                    $pdo->prepare("DELETE FROM items WHERE id = :id")->execute([':id' => $itemId]);
                    $_SESSION['success'] = "Laporan berhasil dihapus.";
                } elseif (in_array($action, ['resolved', 'active', 'closed'])) {
                    $pdo->prepare("UPDATE items SET status = :status WHERE id = :id")
                        ->execute([':status' => $action, ':id' => $itemId]);
                    $_SESSION['success'] = "Status laporan berhasil diperbarui.";
                }
            } else {
                $_SESSION['error'] = "Aksi tidak diizinkan.";
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Gagal memproses aksi: " . $e->getMessage();
        }
    }
    header("Location: my_items.php");
    exit();
}

// Fetch user's items
try {
    $stmt = $pdo->prepare("SELECT i.*, ip.first_path
                           FROM items i
                           LEFT JOIN (
                               SELECT item_id, MIN(path) as first_path
                               FROM item_photos
                               GROUP BY item_id
                           ) ip ON ip.item_id = i.id
                           WHERE i.user_id = :user_id
                           ORDER BY i.created_at DESC");
    $stmt->execute([':user_id' => $userId]);
    $items = $stmt->fetchAll();
} catch (PDOException $e) {
    $items = [];
    $error = "Gagal memuat data: " . $e->getMessage();
}

$pageTitle = "Laporan Saya - Lost & Found";
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-1">Laporan Saya</h2>
            <p class="text-muted mb-0">Kelola semua laporan kehilangan dan penemuan Anda</p>
        </div>
        <a href="create.php" class="btn btn-primary-custom">
            <i class="fas fa-plus me-2"></i>Buat Laporan
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger rounded-4 border-0 shadow-sm small"><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <div class="card card-custom p-5 text-center">
            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" height="180" class="mb-4 mx-auto opacity-75" alt="Empty">
            <h5 class="fw-bold text-muted">Anda belum memiliki laporan</h5>
            <p class="text-secondary mb-4">Mulai buat laporan kehilangan atau penemuan barang sekarang.</p>
            <div><a href="create.php" class="btn btn-primary-custom px-5">Buat Laporan Pertama</a></div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($items as $item): ?>
                <?php
                    $typeLabel = ($item->type == 'lost') ? 'Kehilangan' : 'Penemuan';
                    $typeClass = ($item->type == 'lost') ? 'badge-lost' : 'badge-found';
                    $typeIcon  = ($item->type == 'lost') ? 'fa-search' : 'fa-check-circle';
                    $photoUrl  = !empty($item->first_path) ? $item->first_path : 'https://placehold.co/600x400/eef2ff/6366f1?text=Tanpa+Foto';
                    $statusBadge = match($item->status) {
                        'active'   => ['label' => 'Aktif',      'class' => 'bg-success'],
                        'resolved' => ['label' => 'Terselesaikan','class' => 'bg-info text-dark'],
                        'closed'   => ['label' => 'Ditutup',    'class' => 'bg-secondary'],
                        default    => ['label' => 'Aktif',      'class' => 'bg-success'],
                    };
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-custom h-100">
                        <div class="position-relative" style="height:180px; overflow:hidden;">
                            <img src="<?= htmlspecialchars($photoUrl) ?>" class="w-100 h-100" style="object-fit:cover;"
                                 alt="<?= htmlspecialchars($item->title) ?>"
                                 onerror="this.src='https://placehold.co/600x400/eef2ff/6366f1?text=Tanpa+Foto';">
                            <div class="position-absolute top-0 end-0 m-2 d-flex gap-1 flex-column align-items-end">
                                <span class="badge badge-custom <?= $typeClass ?>"><i class="fas <?= $typeIcon ?> me-1"></i><?= $typeLabel ?></span>
                                <span class="badge <?= $statusBadge['class'] ?> px-2 py-1 rounded-pill"><?= $statusBadge['label'] ?></span>
                            </div>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <h6 class="fw-bold mb-2 text-truncate"><?= htmlspecialchars($item->title) ?></h6>
                            <p class="text-muted small mb-3"><i class="fas fa-map-marker-alt text-danger me-1"></i><?= htmlspecialchars($item->location) ?></p>
                            <p class="text-muted small mb-4"><i class="fas fa-clock text-primary me-1"></i><?= time_elapsed_string($item->created_at) ?></p>

                            <div class="mt-auto d-flex flex-column gap-2">
                                <a href="detail.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-primary rounded-pill fw-bold">
                                    <i class="fas fa-eye me-1"></i> Lihat Detail
                                </a>
                                <!-- Status Actions -->
                                <div class="d-flex gap-2">
                                    <?php if ($item->status !== 'resolved'): ?>
                                        <form method="POST" class="flex-fill">
                                            <input type="hidden" name="item_id" value="<?= $item->id ?>">
                                            <input type="hidden" name="action" value="resolved">
                                            <button class="btn btn-sm btn-success w-100 rounded-pill fw-bold" onclick="return confirm('Tandai sebagai terselesaikan?')">
                                                <i class="fas fa-check me-1"></i> Selesai
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" class="flex-fill">
                                            <input type="hidden" name="item_id" value="<?= $item->id ?>">
                                            <input type="hidden" name="action" value="active">
                                            <button class="btn btn-sm btn-warning w-100 rounded-pill fw-bold">
                                                <i class="fas fa-undo me-1"></i> Aktifkan
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini? Tindakan tidak dapat dibatalkan.')">
                                        <input type="hidden" name="item_id" value="<?= $item->id ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button class="btn btn-sm btn-danger rounded-pill fw-bold px-3">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
