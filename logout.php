<?php
// logout.php - Logout handler

require_once 'includes/auth.php';

// Unset all session variables
$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect to home page
session_start();
$_SESSION['success'] = "Anda berhasil keluar sesi.";
header("Location: index.php");
exit();
