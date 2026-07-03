<?php
// includes/db.php - Database Connection Helper

if (!function_exists('loadEnv')) {
    function loadEnv($path) {
        if (!file_exists($path)) {
            return [];
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $env = [];
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue;
            if (strpos($line, '=') === false) continue;
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            // Remove quotes if present
            if (preg_match('/^"s*(.*?)s*"$/', $value, $matches)) {
                $value = $matches[1];
            } elseif (preg_match("/^'s*(.*?)s*'$/", $value, $matches)) {
                $value = $matches[1];
            }
            $env[$name] = $value;
        }
        return $env;
    }
}

$env = loadEnv(__DIR__ . '/../.env');
$dbHost = isset($env['DB_HOST']) ? $env['DB_HOST'] : '127.0.0.1';
$dbPort = isset($env['DB_PORT']) ? $env['DB_PORT'] : '3306';
$dbUser = isset($env['DB_USERNAME']) ? $env['DB_USERNAME'] : 'root';
$dbPass = isset($env['DB_PASSWORD']) ? $env['DB_PASSWORD'] : '';
$dbName = isset($env['DB_DATABASE']) ? $env['DB_DATABASE'] : 'lost_and_fine';

try {
    $pdo = new PDO("mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
