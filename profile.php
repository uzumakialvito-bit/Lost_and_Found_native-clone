<?php
// profile.php - User profile management
require_once 'includes/auth.php';
require_login();

$error = '';
$success = '';
$currentUser = get_logged_in_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = sanitize($_POST['name']);
    $phone  = sanitize($_POST['phone']);
    $nim    = sanitize($_POST['nim_nik']);
    $password        = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirmation'] ?? '';

    if (empty($name) || empty($phone)) {
        $error = "Nama dan nomor telepon wajib diisi.";
    } elseif (!empty($password) && $password !== $passwordConfirm) {
        $error = "Konfirmasi password tidak cocok.";
    } elseif (!empty($password) && strlen($password) < 6) {
        $error = "Password harus minimal 6 karakter.";
    } else {
        try {
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET name=:name, phone=:phone, nim_nik=:nim, password=:pass, avatar=:avatar WHERE id=:id")
                    ->execute([':name'=>$name, ':phone'=>$phone, ':nim'=>$nim, ':pass'=>$hash, ':avatar'=>'https://ui-avatars.com/api/?name='.urlencode($name).'&background=4a148c&color=fff', ':id'=>$_SESSION['user_id']]);
            } else {
                $pdo->prepare("UPDATE users SET name=:name, phone=:phone, nim_nik=:nim, avatar=:avatar WHERE id=:id")
                    ->execute([':name'=>$name, ':phone'=>$phone, ':nim'=>$nim, ':avatar'=>'https://ui-avatars.com/api/?name='.urlencode($name).'&background=4a148c&color=fff', ':id'=>$_SESSION['user_id']]);
            }
            $_SESSION['user_name'] = $name;
            $currentUser = get_logged_in_user(); // refresh
            $_SESSION['success'] = "Profil berhasil diperbarui!";
            header("Location: profile.php");
            exit();
        } catch (PDOException $e) {
            $error = "Gagal memperbarui profil: " . $e->getMessage();
        }
    }
}

// Stats
try {
    $statsStmt = $pdo->prepare("SELECT
        COUNT(*) as total,
        SUM(CASE WHEN type='lost' THEN 1 ELSE 0 END) as total_lost,
        SUM(CASE WHEN type='found' THEN 1 ELSE 0 END) as total_found,
        SUM(CASE WHEN status='resolved' THEN 1 ELSE 0 END) as total_resolved
        FROM items WHERE user_id = :uid");
    $statsStmt->execute([':uid' => $_SESSION['user_id']]);
    $stats = $statsStmt->fetch();
} catch (PDOException $e) {
    $stats = (object)['total'=>0,'total_lost'=>0,'total_found'=>0,'total_resolved'=>0];
}

$pageTitle = "Profil Saya - Lost & Found";
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row">

        <!-- Left column: avatar + stats -->
        <div class="col-lg-4 mb-4">
            <div class="card card-custom p-4 text-center mb-4">
                <?php
                    $avatarUrl = !empty($currentUser->avatar)
                        ? $currentUser->avatar
                        : 'https://ui-avatars.com/api/?name='.urlencode($currentUser->name).'&background=4a148c&color=fff';
                ?>
                <img src="<?= htmlspecialchars($avatarUrl) ?>" alt="Avatar" class="rounded-circle mx-auto mb-3 border border-3 border-primary" width="100" height="100" style="object-fit:cover;">
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($currentUser->name) ?></h5>
                <span class="badge <?= $currentUser->role==='admin' ? 'bg-danger' : 'bg-primary' ?> mb-2"><?= strtoupper($currentUser->role) ?></span>
                <p class="text-muted small mb-0"><?= htmlspecialchars($currentUser->email) ?></p>
                <?php if (!empty($currentUser->nim_nik)): ?>
                    <p class="text-muted small mt-1">NIM: <?= htmlspecialchars($currentUser->nim_nik) ?></p>
                <?php endif; ?>
            </div>

            <!-- Stats card -->
            <div class="card card-custom p-4">
                <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-chart-bar me-2"></i>Statistik Laporan</h6>
                <div class="row g-3 text-center">
                    <div class="col-6">
                        <div class="bg-light rounded-3 p-3">
                            <div class="fw-bold fs-4 text-primary"><?= (int)$stats->total ?></div>
                            <div class="small text-muted">Total</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light rounded-3 p-3">
                            <div class="fw-bold fs-4 text-danger"><?= (int)$stats->total_lost ?></div>
                            <div class="small text-muted">Kehilangan</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light rounded-3 p-3">
                            <div class="fw-bold fs-4 text-success"><?= (int)$stats->total_found ?></div>
                            <div class="small text-muted">Penemuan</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light rounded-3 p-3">
                            <div class="fw-bold fs-4 text-info"><?= (int)$stats->total_resolved ?></div>
                            <div class="small text-muted">Selesai</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right column: edit form -->
        <div class="col-lg-8">
            <div class="card card-custom p-4">
                <h5 class="fw-bold mb-4 pb-3 border-bottom text-primary"><i class="fas fa-user-edit me-2"></i>Edit Profil</h5>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger rounded-4 border-0 shadow-sm small mb-4">
                        <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" class="form-control" name="name" required value="<?= htmlspecialchars($currentUser->name) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alamat Email</label>
                        <input type="email" class="form-control bg-light" value="<?= htmlspecialchars($currentUser->email) ?>" disabled>
                        <div class="form-text text-muted">Email tidak dapat diubah.</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">No. Telepon / WhatsApp</label>
                            <input type="text" class="form-control" name="phone" required value="<?= htmlspecialchars($currentUser->phone ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIM / NIK</label>
                            <input type="text" class="form-control" name="nim_nik" value="<?= htmlspecialchars($currentUser->nim_nik ?? '') ?>">
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 text-muted"><i class="fas fa-lock me-2"></i>Ubah Password (kosongkan jika tidak ingin mengubah)</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Password Baru</label>
                            <input type="password" class="form-control" name="password" placeholder="••••••••">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" name="password_confirmation" placeholder="••••••••">
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="index.php" class="btn btn-light rounded-pill px-4 fw-bold">Batal</a>
                        <button type="submit" class="btn btn-primary-custom px-5">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
