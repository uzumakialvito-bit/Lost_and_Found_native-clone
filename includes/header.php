<?php
// includes/header.php - Dynamic Header Navigation
require_once __DIR__ . '/auth.php';

// Set default title if not provided
$pageTitle = isset($pageTitle) ? $pageTitle : "Lost & Found - Universitas Amikom Yogyakarta";

$isLoggedIn = is_logged_in();
$currentUser = get_logged_in_user();

$avatarUrl = 'https://ui-avatars.com/api/?name=User&background=4a148c&color=fff';
if ($isLoggedIn && $currentUser) {
    if (!empty($currentUser->avatar)) {
        if (filter_var($currentUser->avatar, FILTER_VALIDATE_URL)) {
            $avatarUrl = $currentUser->avatar;
        } else {
            $avatarUrl = $currentUser->avatar;
        }
    } else {
        $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($currentUser->name) . '&background=4a148c&color=fff';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="public/images/logo.jpeg" alt="Logo" width="30" height="30" class="me-2 rounded-circle" style="object-fit: cover;" onerror="this.src='https://ui-avatars.com/api/?name=LF&background=4a148c&color=fff';">
                Lost & Found
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <?php if(!$isLoggedIn): ?>
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0"><a class="nav-link" href="login.php">Masuk</a></li>
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                            <a class="btn btn-primary-custom w-100" href="register.php">Daftar</a>
                        </li>
                    <?php else: ?>
                        <?php if(is_admin()): ?>
                            <li class="nav-item ms-lg-2 <?= basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : '' ?>">
                                <a class="nav-link" href="admin_dashboard.php">Dashboard</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                            <a class="btn btn-primary-custom w-100" href="create.php">
                                <i class="fas fa-plus me-1"></i> Lapor Barang
                            </a>
                        </li>
                        <li class="nav-item ms-lg-3 mt-3 mt-lg-0 dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center p-0" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <img src="<?= $avatarUrl ?>" alt="Profile" class="rounded-circle me-2" width="36" height="36" style="object-fit:cover;">
                                <span class="d-lg-none ms-2"><?= htmlspecialchars($currentUser->name) ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-4 mt-2">
                                <li><a class="dropdown-item py-2" href="profile.php"><i class="fas fa-user me-2"></i>Profil Saya</a></li>
                                <li><a class="dropdown-item py-2" href="my_items.php"><i class="fas fa-list-check me-2"></i>Laporan Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="logout.php" method="POST">
                                        <button type="submit" class="dropdown-item py-2 text-danger border-0 bg-transparent w-100 text-start"><i class="fas fa-sign-out-alt me-2"></i>Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="min-vh-100">
        <?php if(isset($_SESSION['success'])): ?>
            <div class="container mt-4">
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="container mt-4">
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>
