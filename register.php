<?php
// register.php - User Registration Page and Action Handler
require_once 'includes/auth.php';

// Redirect if already logged in
if (is_logged_in()) {
    header("Location: index.php");
    exit();
}

$error = '';
$name = '';
$email = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    $password_confirmation = $_POST['password_confirmation'];
    
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($password_confirmation)) {
        $error = "Semua bidang wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif ($password !== $password_confirmation) {
        $error = "Konfirmasi password tidak cocok.";
    } elseif (strlen($password) < 6) {
        $error = "Password harus minimal 6 karakter.";
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch()) {
                $error = "Alamat email tersebut sudah terdaftar.";
            } else {
                // Insert new user
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $avatar = 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=random';
                
                $insertStmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role, avatar) VALUES (:name, :email, :phone, :password, 'user', :avatar)");
                $insertStmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':phone' => $phone,
                    ':password' => $passwordHash,
                    ':avatar' => $avatar
                ]);
                
                $_SESSION['success'] = "Pendaftaran berhasil! Silakan masuk dengan akun baru Anda.";
                header("Location: login.php");
                exit();
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    }
}

$pageTitle = "Daftar - Lost & Found";
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card card-custom p-4">
                <div class="card-body">
                    <h3 class="text-center fw-bold mb-4 text-primary">Buat Akun Baru</h3>
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 small" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="register.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control" name="name" required placeholder="Masukkan nama lengkap" value="<?= htmlspecialchars($name) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Email</label>
                            <input type="email" class="form-control" name="email" required placeholder="email@students.amikom.ac.id" value="<?= htmlspecialchars($email) ?>">
                            <div class="form-text">Gunakan email Amikom Anda jika ada.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Telepon/WhatsApp</label>
                            <input type="text" class="form-control" name="phone" required placeholder="08xxxxxxxxxx" value="<?= htmlspecialchars($phone) ?>">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" class="form-control" name="password" required placeholder="••••••••">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Konfirmasi Password</label>
                                <input type="password" class="form-control" name="password_confirmation" required placeholder="••••••••">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100 py-2">Daftar Akun</button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Sudah punya akun? <a href="login.php" class="text-primary fw-bold text-decoration-none">Masuk di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
