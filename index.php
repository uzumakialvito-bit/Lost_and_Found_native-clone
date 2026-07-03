<?php
// index.php - Home page with items listing, search and filters
require_once 'includes/auth.php';

// Pagination setup
$limit = 8;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Filter inputs
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$type = isset($_GET['type']) ? trim($_GET['type']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

// Build dynamic query
$whereClauses = ["i.status = 'active'"];
$params = [];

if ($search !== '') {
    $whereClauses[] = "(i.title LIKE :search OR i.description LIKE :search OR i.location LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

if ($type === 'lost' || $type === 'found') {
    $whereClauses[] = "i.type = :type";
    $params[':type'] = $type;
}

if ($category !== '') {
    $whereClauses[] = "i.category = :category";
    $params[':category'] = $category;
}

$whereSQL = implode(' AND ', $whereClauses);

try {
    // 1. Get total records count for pagination
    $countQuery = "SELECT COUNT(*) FROM items i WHERE $whereSQL";
    $countStmt = $pdo->prepare($countQuery);
    // Bind parameters for count query
    foreach ($params as $key => $val) {
        $countStmt->bindValue($key, $val);
    }
    $countStmt->execute();
    $totalItems = $countStmt->fetchColumn();
    $totalPages = ceil($totalItems / $limit);
    
    // 2. Fetch items
    $query = "SELECT i.*, u.name as user_name, u.avatar as user_avatar, ip.first_path
              FROM items i
              JOIN users u ON u.id = i.user_id
              LEFT JOIN (
                  SELECT item_id, MIN(path) as first_path
                  FROM item_photos
                  GROUP BY item_id
              ) ip ON ip.item_id = i.id
              WHERE $whereSQL
              ORDER BY i.created_at DESC
              LIMIT :limit OFFSET :offset";
              
    $stmt = $pdo->prepare($query);
    
    // Bind filters
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    
    // Bind pagination params as INT (crucial for PDO prepared limit statements)
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $items = $stmt->fetchAll();
    
} catch (PDOException $e) {
    die("Error fetching data: " . $e->getMessage());
}

$pageTitle = "Beranda - Lost & Found";
include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="position-relative" style="margin-top: -80px; padding-top: 140px; padding-bottom: 80px; background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/images/amikom-building.jpg') top center/cover no-repeat; background-color: #2c3e50;">
    <div class="container position-relative z-index-1 text-center">
        <h1 class="display-4 fw-bold text-white mb-3">Kehilangan atau Menemukan Barang?</h1>
        <p class="lead text-light mb-5 mx-auto" style="max-width: 600px;">Platform komunitas Amikom untuk membantu menemukan kembali barang berharga Anda dengan cepat dan mudah.</p>
        
        <!-- Search & Filter Container -->
        <div class="card-custom mx-auto p-2 p-md-3" style="max-width: 800px;">
            <form action="index.php" method="GET">
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-0 ps-3 pe-1"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="q" class="form-control border-0 shadow-none" placeholder="Cari barang, deskripsi, atau lokasi..." value="<?= htmlspecialchars($search) ?>">
                        </div>
                    </div>
                    <div class="col-md-3 border-start">
                        <select name="type" class="form-select border-0 shadow-none">
                            <option value="">Semua Jenis</option>
                            <option value="lost" <?= $type == 'lost' ? 'selected' : '' ?>>Kehilangan</option>
                            <option value="found" <?= $type == 'found' ? 'selected' : '' ?>>Penemuan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary-custom w-100 py-2">Cari Barang</button>
                    </div>
                </div>
                <!-- Preserve category if selected -->
                <?php if ($category !== ''): ?>
                    <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<div class="container my-5">
    
    <!-- Category Pills -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
        <?php
        $categoryList = [
            '' => ['label' => 'Semua', 'icon' => 'fa-box'],
            'Elektronik' => ['label' => 'Elektronik', 'icon' => 'fa-laptop'],
            'Dokumen' => ['label' => 'Dokumen', 'icon' => 'fa-file-alt'],
            'Aksesoris' => ['label' => 'Aksesoris', 'icon' => 'fa-ring'],
            'Pakaian' => ['label' => 'Pakaian', 'icon' => 'fa-tshirt'],
            'Kartu Identitas' => ['label' => 'Kartu Identitas', 'icon' => 'fa-id-card'],
            'Lainnya' => ['label' => 'Lainnya', 'icon' => 'fa-box-open']
        ];
        
        foreach ($categoryList as $catKey => $catVal) {
            $isActive = ($category === $catKey);
            // Construct query URL
            $urlParams = $_GET;
            if ($catKey === '') {
                unset($urlParams['category']);
            } else {
                $urlParams['category'] = $catKey;
            }
            // Always reset page when changing category
            unset($urlParams['page']);
            $queryString = http_build_query($urlParams);
            $url = 'index.php' . ($queryString ? '?' . $queryString : '');
            
            echo '<a href="' . htmlspecialchars($url) . '" class="pill-category ' . ($isActive ? 'active' : '') . '">';
            echo '<i class="fas ' . $catVal['icon'] . ' me-1"></i> ' . $catVal['label'];
            echo '</a>';
        }
        ?>
    </div>

    <!-- Items Grid -->
    <div class="row g-4">
        <?php if(empty($items)): ?>
            <div class="col-12 text-center py-5">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty" height="200" class="mb-4 opacity-75">
                <h4 class="fw-bold text-muted">Belum ada laporan barang</h4>
                <p class="text-secondary">Jadilah yang pertama membuat laporan kehilangan atau penemuan barang.</p>
                <a href="create.php" class="btn btn-primary-custom mt-2">Buat Laporan Sekarang</a>
            </div>
        <?php else: ?>
            <?php foreach($items as $item): ?>
                <?php 
                    $typeLabel = ($item->type == 'lost') ? 'Kehilangan' : 'Penemuan';
                    $typeClass = ($item->type == 'lost') ? 'badge-lost' : 'badge-found';
                    $typeIcon = ($item->type == 'lost') ? 'fa-search' : 'fa-check-circle';
                    $photoUrl = !empty($item->first_path) ? $item->first_path : 'https://placehold.co/600x400/eef2ff/6366f1?text=Tanpa+Foto';
                    
                    // User avatar check
                    $userAvatar = !empty($item->user_avatar) ? $item->user_avatar : 'https://ui-avatars.com/api/?name=' . urlencode($item->user_name) . '&background=random';
                ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card card-custom h-100">
                        <div class="position-relative card-img-top bg-light" style="height: 220px; overflow: hidden;">
                            <img src="<?= htmlspecialchars($photoUrl) ?>" class="w-100 h-100" alt="<?= htmlspecialchars($item->title) ?>" style="object-fit: cover;" onerror="this.onerror=null;this.src='https://placehold.co/600x400/eef2ff/6366f1?text=Tanpa+Foto';">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge badge-custom <?= $typeClass ?> shadow-sm">
                                    <i class="fas <?= $typeIcon ?> me-1"></i> <?= htmlspecialchars($typeLabel) ?>
                                </span>
                            </div>
                            <div class="position-absolute bottom-0 start-0 m-3">
                                <span class="badge bg-dark bg-opacity-75 rounded-pill px-3 py-2 border border-white border-opacity-25">
                                    <?= htmlspecialchars($item->category) ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <h5 class="card-title fw-bold mb-3 text-truncate"><?= htmlspecialchars($item->title) ?></h5>
                            <div class="mb-3">
                                <div class="d-flex align-items-center text-muted small mb-2">
                                    <i class="fas fa-map-marker-alt text-danger me-2"></i> 
                                    <span class="text-truncate"><?= htmlspecialchars($item->location) ?></span>
                                </div>
                                <div class="d-flex align-items-center text-muted small">
                                    <i class="fas fa-clock text-primary me-2"></i> 
                                    <span><?= time_elapsed_string($item->created_at) ?></span>
                                </div>
                            </div>
                            <div class="mt-auto d-flex align-items-center justify-content-between pt-3 border-top">
                                <div class="d-flex align-items-center">
                                    <img src="<?= htmlspecialchars($userAvatar) ?>" class="rounded-circle me-2" width="24" height="24" style="object-fit:cover;">
                                    <span class="small text-muted text-truncate" style="max-width: 100px;"><?= htmlspecialchars($item->user_name) ?></span>
                                </div>
                                <a href="detail.php?id=<?= $item->id ?>" class="btn btn-sm btn-light rounded-pill px-3 fw-bold text-primary">Detail <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <div class="d-flex justify-content-center mt-5">
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    <!-- Previous Page -->
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <?php
                        $prevParams = $_GET;
                        $prevParams['page'] = max(1, $page - 1);
                        ?>
                        <a class="page-link" href="index.php?<?= http_build_query($prevParams) ?>">&laquo; Previous</a>
                    </li>
                    
                    <!-- Page Numbers -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                            <?php
                            $pageParams = $_GET;
                            $pageParams['page'] = $i;
                            ?>
                            <a class="page-link" href="index.php?<?= http_build_query($pageParams) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <!-- Next Page -->
                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                        <?php
                        $nextParams = $_GET;
                        $nextParams['page'] = min($totalPages, $page + 1);
                        ?>
                        <a class="page-link" href="index.php?<?= http_build_query($nextParams) ?>">Next &raquo;</a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
