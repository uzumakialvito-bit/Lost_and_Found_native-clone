<?php
// create.php - Create report for lost/found item
require_once 'includes/auth.php';

// Require user to be logged in
require_login();

$error = '';
$type = 'lost';
$title = '';
$category = '';
$location = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = sanitize($_POST['type']);
    $title = sanitize($_POST['title']);
    $category = sanitize($_POST['category']);
    $location = sanitize($_POST['location']);
    $description = sanitize($_POST['description']);
    $date = sanitize($_POST['date']); // Optional but stored or pre-pended to description
    
    // Append event date to description for completeness in native version
    if (!empty($date)) {
        $formattedDate = date('d F Y', strtotime($date));
        $description = "[Waktu kejadian: $formattedDate]\n" . $description;
    }
    
    if (empty($type) || empty($title) || empty($category) || empty($location) || empty($description)) {
        $error = "Semua bidang wajib diisi kecuali foto.";
    } elseif (!in_array($type, ['lost', 'found'])) {
        $error = "Jenis laporan tidak valid.";
    } elseif (!in_array($category, ['Elektronik', 'Dokumen', 'Aksesoris', 'Pakaian', 'Kartu Identitas', 'Lainnya'])) {
        $error = "Kategori tidak valid.";
    } else {
        try {
            $pdo->beginTransaction();
            
            // 1. Insert item
            $stmt = $pdo->prepare("INSERT INTO items (user_id, type, title, description, category, location, status) VALUES (:user_id, :type, :title, :description, :category, :location, 'active')");
            $stmt->execute([
                ':user_id' => $_SESSION['user_id'],
                ':type' => $type,
                ':title' => $title,
                ':description' => $description,
                ':category' => $category,
                ':location' => $location
            ]);
            
            $itemId = $pdo->lastInsertId();
            
            // 2. Handle file uploads
            if (isset($_FILES['photos']) && !empty($_FILES['photos']['name'][0])) {
                $targetDir = __DIR__ . '/uploads/items';
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                
                $files = $_FILES['photos'];
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                
                for ($i = 0; $i < count($files['name']); $i++) {
                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                        $fileName = $files['name'][$i];
                        $fileTmp = $files['tmp_name'][$i];
                        
                        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                        
                        if (in_array($fileExt, $allowedExtensions)) {
                            $newFileName = uniqid() . '_' . str_replace(' ', '_', $fileName);
                            $destPath = $targetDir . '/' . $newFileName;
                            
                            if (move_uploaded_file($fileTmp, $destPath)) {
                                $photoPath = 'uploads/items/' . $newFileName;
                                
                                $photoStmt = $pdo->prepare("INSERT INTO item_photos (item_id, path) VALUES (:item_id, :path)");
                                $photoStmt->execute([
                                    ':item_id' => $itemId,
                                    ':path' => $photoPath
                                ]);
                            }
                        }
                    }
                }
            }
            
            $pdo->commit();
            $_SESSION['success'] = "Laporan berhasil diterbitkan!";
            header("Location: detail.php?id=" . $itemId);
            exit();
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Terjadi kesalahan database: " . $e->getMessage();
        }
    }
}

$pageTitle = "Lapor Barang - Lost & Found";
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="fw-bold mb-4 text-primary">Buat Laporan Baru</h2>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 small" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <div class="card card-custom p-4">
                <div class="card-body">
                    <form action="create.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Jenis Laporan</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="type_lost" value="lost" <?= $type == 'lost' ? 'checked' : '' ?>>
                                    <label class="form-check-label text-danger fw-bold" for="type_lost">
                                        Saya Kehilangan Barang
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="type_found" value="found" <?= $type == 'found' ? 'checked' : '' ?>>
                                    <label class="form-check-label text-success fw-bold" for="type_found">
                                        Saya Menemukan Barang
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Barang</label>
                            <input type="text" class="form-control" name="title" required placeholder="Contoh: Dompet Hitam, Kunci Motor Honda" value="<?= htmlspecialchars($title) ?>">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kategori</label>
                                <select class="form-select" name="category" required>
                                    <option value="" disabled <?= empty($category) ? 'selected' : '' ?>>Pilih Kategori...</option>
                                    <option value="Elektronik" <?= $category == 'Elektronik' ? 'selected' : '' ?>>Elektronik</option>
                                    <option value="Dokumen" <?= $category == 'Dokumen' ? 'selected' : '' ?>>Dokumen</option>
                                    <option value="Aksesoris" <?= $category == 'Aksesoris' ? 'selected' : '' ?>>Aksesoris</option>
                                    <option value="Pakaian" <?= $category == 'Pakaian' ? 'selected' : '' ?>>Pakaian</option>
                                    <option value="Kartu Identitas" <?= $category == 'Kartu Identitas' ? 'selected' : '' ?>>Kartu Identitas</option>
                                    <option value="Lainnya" <?= $category == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Waktu Kejadian</label>
                                <input type="date" class="form-control" name="date" required value="<?= isset($_POST['date']) ? htmlspecialchars($_POST['date']) : date('Y-m-d') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Lokasi (Terakhir dilihat / Ditemukan)</label>
                            <input type="text" class="form-control" name="location" required placeholder="Contoh: Gedung 4 Lantai 2, Kantin Amikom" value="<?= htmlspecialchars($location) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Detail</label>
                            <textarea class="form-control" name="description" rows="4" required placeholder="Sebutkan ciri-ciri khusus barang (warna, merek, isi dalam dompet, dsb)..."><?= htmlspecialchars($description) ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Upload Foto Barang (Jika ada)</label>
                            <input type="file" class="form-control" name="photos[]" accept="image/*" multiple>
                            <div class="form-text">Bisa pilih lebih dari satu foto. Format: JPG, JPEG, PNG, GIF.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="index.php" class="btn btn-light rounded-pill px-4 fw-bold">Batal</a>
                            <button type="submit" class="btn btn-primary-custom px-5">Simpan Laporan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
