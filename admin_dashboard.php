<?php
// admin_dashboard.php - Admin panel to manage all reports
require_once 'includes/auth.php';
require_admin();

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;

    if ($itemId > 0) {
        try {
            if ($action === 'delete') {
                $photoStmt = $pdo->prepare("SELECT path FROM item_photos WHERE item_id = :id");
                $photoStmt->execute([':id' => $itemId]);
                foreach ($photoStmt->fetchAll() as $photo) {
                    $fp = __DIR__ . '/' . $photo->path;
                    if (file_exists($fp)) unlink($fp);
                }
                $pdo->prepare("DELETE FROM items WHERE id = :id")->execute([':id' => $itemId]);
                $_SESSION['success'] = "Laporan berhasil dihapus.";
            } elseif (in_array($action, ['active', 'resolved', 'closed'])) {
                $pdo->prepare("UPDATE items SET status = :status WHERE id = :id")
                    ->execute([':status' => $action, ':id' => $itemId]);
                $_SESSION['success'] = "Status berhasil diperbarui.";
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Gagal memproses: " . $e->getMessage();
        }
    }
    header("Location: admin_dashboard.php");
    exit();
}

// Filters
$filterStatus   = $_GET['status'] ?? '';
$filterType     = $_GET['type'] ?? '';
$filterCategory = $_GET['category'] ?? '';
$search         = $_GET['q'] ?? '';
$page           = max(1, (int)($_GET['page'] ?? 1));
$limit          = 10;
$offset         = ($page - 1) * $limit;

$where  = [];
$params = [];

if ($filterStatus !== '')   { $where[] = "i.status = :status";     $params[':status']   = $filterStatus; }
if ($filterType !== '')     { $where[] = "i.type = :type";         $params[':type']     = $filterType; }
if ($filterCategory !== '') { $where[] = "i.category = :category"; $params[':category'] = $filterCategory; }
if ($search !== '') {
    $where[] = "(i.title LIKE :q OR u.name LIKE :q)";
    $params[':q'] = '%'.$search.'%';
}

$whereSQL = $where ? 'WHERE '.implode(' AND ', $where) : '';

try {
    // Stats
    $totalAll      = $pdo->query("SELECT COUNT(*) FROM items")->fetchColumn();
    $totalLost     = $pdo->query("SELECT COUNT(*) FROM items WHERE type='lost'")->fetchColumn();
    $totalFound    = $pdo->query("SELECT COUNT(*) FROM items WHERE type='found'")->fetchColumn();
    $totalResolved = $pdo->query("SELECT COUNT(*) FROM items WHERE status='resolved'")->fetchColumn();
    $totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();

    // Count for pagination
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM items i JOIN users u ON u.id=i.user_id $whereSQL");
    foreach ($params as $k => $v) $countStmt->bindValue($k, $v);
    $countStmt->execute();
    $totalItems = $countStmt->fetchColumn();
    $totalPages = ceil($totalItems / $limit);

    // Fetch items
    $stmt = $pdo->prepare("SELECT i.*, u.name as user_name, u.email as user_email, ip.first_path
                           FROM items i
                           JOIN users u ON u.id=i.user_id
                           LEFT JOIN (SELECT item_id, MIN(path) as first_path FROM item_photos GROUP BY item_id) ip ON ip.item_id=i.id
                           $whereSQL
                           ORDER BY i.created_at DESC
                           LIMIT :limit OFFSET :offset");
    foreach ($params as $k => $v) $stmt->bindValue($k, $v);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $items = $stmt->fetchAll();

} catch (PDOException $e) {
    die("DB error: " . $e->getMessage());
}

$pageTitle = "Dashboard Admin - Lost & Found";
include 'includes/header.php';
?>

<div class="container py-5">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-1"><i class="fas fa-shield-alt me-2"></i>Dashboard Admin</h2>
            <p class="text-muted mb-0">Kelola semua laporan barang hilang dan temuan</p>
        </div>
        <a href="create.php" class="btn btn-primary-custom"><i class="fas fa-plus me-2"></i>Buat Laporan</a>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-5">
        <?php
        $statCards = [
            ['label' => 'Total Laporan', 'value' => $totalAll,      'icon' => 'fa-clipboard-list', 'color' => 'primary'],
            ['label' => 'Kehilangan',    'value' => $totalLost,     'icon' => 'fa-search',         'color' => 'danger'],
            ['label' => 'Penemuan',      'value' => $totalFound,    'icon' => 'fa-check-circle',   'color' => 'success'],
            ['label' => 'Terselesaikan', 'value' => $totalResolved, 'icon' => 'fa-trophy',         'color' => 'info'],
            ['label' => 'Pengguna',      'value' => $totalUsers,    'icon' => 'fa-users',          'color' => 'warning'],
        ];
        foreach ($statCards as $sc):
        ?>
            <div class="col-6 col-md-4 col-lg-2-4">
                <div class="card card-custom p-3 text-center h-100">
                    <div class="text-<?= $sc['color'] ?> mb-2"><i class="fas <?= $sc['icon'] ?> fa-2x"></i></div>
                    <div class="fw-bold fs-4"><?= $sc['value'] ?></div>
                    <div class="text-muted small"><?= $sc['label'] ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Filters -->
    <div class="card card-custom p-3 mb-4">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0 shadow-none" name="q" placeholder="Cari judul atau pelapor..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select shadow-none">
                    <option value="">Semua Status</option>
                    <option value="active"   <?= $filterStatus==='active'   ? 'selected':'' ?>>Aktif</option>
                    <option value="resolved" <?= $filterStatus==='resolved' ? 'selected':'' ?>>Terselesaikan</option>
                    <option value="closed"   <?= $filterStatus==='closed'   ? 'selected':'' ?>>Ditutup</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select shadow-none">
                    <option value="">Semua Jenis</option>
                    <option value="lost"  <?= $filterType==='lost'  ? 'selected':'' ?>>Kehilangan</option>
                    <option value="found" <?= $filterType==='found' ? 'selected':'' ?>>Penemuan</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="category" class="form-select shadow-none">
                    <option value="">Semua Kategori</option>
                    <?php foreach (['Elektronik','Dokumen','Aksesoris','Pakaian','Kartu Identitas','Lainnya'] as $cat): ?>
                        <option value="<?= $cat ?>" <?= $filterCategory===$cat ? 'selected':'' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-fill">Filter</button>
                <a href="admin_dashboard.php" class="btn btn-light rounded-pill">Reset</a>
            </div>
        </form>
    </div>

    <!-- Items Table -->
    <div class="card card-custom p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-muted small fw-bold">#</th>
                        <th class="px-4 py-3 text-muted small fw-bold">BARANG</th>
                        <th class="px-4 py-3 text-muted small fw-bold">PELAPOR</th>
                        <th class="px-4 py-3 text-muted small fw-bold">KATEGORI</th>
                        <th class="px-4 py-3 text-muted small fw-bold">JENIS</th>
                        <th class="px-4 py-3 text-muted small fw-bold">STATUS</th>
                        <th class="px-4 py-3 text-muted small fw-bold">TANGGAL</th>
                        <th class="px-4 py-3 text-muted small fw-bold">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                        <tr><td colspan="8" class="text-center py-5 text-muted">Tidak ada data yang ditemukan.</td></tr>
                    <?php else: foreach ($items as $i => $item):
                        $tClass = $item->type === 'lost' ? 'badge-lost' : 'badge-found';
                        $tLabel = $item->type === 'lost' ? 'Kehilangan' : 'Penemuan';
                        $sClass = match($item->status) {
                            'active'   => 'bg-success',
                            'resolved' => 'bg-info text-dark',
                            'closed'   => 'bg-secondary',
                            default    => 'bg-success'
                        };
                        $sLabel = match($item->status) {
                            'active'   => 'Aktif',
                            'resolved' => 'Selesai',
                            'closed'   => 'Ditutup',
                            default    => 'Aktif'
                        };
                        $thumb = !empty($item->first_path) ? $item->first_path : 'https://placehold.co/50/eef2ff/6366f1?text=?';
                    ?>
                    <tr>
                        <td class="px-4 text-muted small"><?= $offset + $i + 1 ?></td>
                        <td class="px-4">
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= htmlspecialchars($thumb) ?>" width="46" height="46" style="object-fit:cover;border-radius:10px;"
                                     onerror="this.src='https://placehold.co/50/eef2ff/6366f1?text=?';">
                                <div>
                                    <div class="fw-bold small"><?= htmlspecialchars($item->title) ?></div>
                                    <div class="text-muted" style="font-size:.75rem;"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($item->location) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4">
                            <div class="small fw-bold"><?= htmlspecialchars($item->user_name) ?></div>
                            <div class="text-muted" style="font-size:.75rem;"><?= htmlspecialchars($item->user_email) ?></div>
                        </td>
                        <td class="px-4"><span class="badge bg-light text-dark border rounded-pill px-2"><?= htmlspecialchars($item->category) ?></span></td>
                        <td class="px-4"><span class="badge badge-custom <?= $tClass ?>"><?= $tLabel ?></span></td>
                        <td class="px-4"><span class="badge <?= $sClass ?> rounded-pill px-2"><?= $sLabel ?></span></td>
                        <td class="px-4 text-muted small"><?= date('d/m/Y', strtotime($item->created_at)) ?></td>
                        <td class="px-4">
                            <div class="d-flex gap-1">
                                <a href="detail.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Lihat"><i class="fas fa-eye"></i></a>
                                <!-- Status toggle -->
                                <?php if ($item->status === 'active'): ?>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="item_id" value="<?= $item->id ?>">
                                        <input type="hidden" name="action" value="resolved">
                                        <button class="btn btn-sm btn-success rounded-pill px-2" title="Tandai Selesai" onclick="return confirm('Tandai selesai?')"><i class="fas fa-check"></i></button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="item_id" value="<?= $item->id ?>">
                                        <input type="hidden" name="action" value="active">
                                        <button class="btn btn-sm btn-warning rounded-pill px-2" title="Aktifkan"><i class="fas fa-undo"></i></button>
                                    </form>
                                <?php endif; ?>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Hapus laporan ini?')">
                                    <input type="hidden" name="item_id" value="<?= $item->id ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button class="btn btn-sm btn-danger rounded-pill px-2" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="d-flex justify-content-center p-4">
                <nav><ul class="pagination mb-0">
                    <li class="page-item <?= $page<=1 ? 'disabled' : '' ?>">
                        <?php $pp = $_GET; $pp['page'] = $page-1; ?>
                        <a class="page-link" href="?<?= http_build_query($pp) ?>">&laquo;</a>
                    </li>
                    <?php for ($pg=1; $pg<=$totalPages; $pg++): ?>
                        <li class="page-item <?= $page==$pg ? 'active' : '' ?>">
                            <?php $pp = $_GET; $pp['page'] = $pg; ?>
                            <a class="page-link" href="?<?= http_build_query($pp) ?>"><?= $pg ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page>=$totalPages ? 'disabled' : '' ?>">
                        <?php $pp = $_GET; $pp['page'] = $page+1; ?>
                        <a class="page-link" href="?<?= http_build_query($pp) ?>">&raquo;</a>
                    </li>
                </ul></nav>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
