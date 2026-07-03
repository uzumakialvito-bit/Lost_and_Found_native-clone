<?php
/**
 * setup_db.php
 * ============
 * Jalankan SEKALI dari browser: http://localhost/native-clone/setup_db.php
 * Script ini akan:
 *  1. Membaca konfigurasi dari .env
 *  2. Membuat database jika belum ada
 *  3. Mengeksekusi skema dari database.sql
 *  4. Mengisi data awal (seeding) pengguna & barang
 *  5. Menyalin gambar dari folder gambar/ ke uploads/items/
 */

// ── Helper: baca .env ──────────────────────────────────────────────────────
function parseEnv(string $path): array {
    $env = [];
    if (!file_exists($path)) return $env;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) continue;
        [$key, $val] = explode('=', $line, 2);
        $val = trim($val, " \t\"'");
        $env[trim($key)] = $val;
    }
    return $env;
}

$env    = parseEnv(__DIR__ . '/.env');
$host   = $env['DB_HOST']     ?? '127.0.0.1';
$port   = $env['DB_PORT']     ?? '3306';
$user   = $env['DB_USERNAME'] ?? 'root';
$pass   = $env['DB_PASSWORD'] ?? '';
$dbName = $env['DB_DATABASE'] ?? 'lost_and_fine';

// ── Helper: output with styling ────────────────────────────────────────────
function out(string $msg, string $type = 'info'): void {
    $colors = ['info' => '#0ea5e9', 'ok' => '#22c55e', 'warn' => '#f59e0b', 'error' => '#ef4444'];
    $color  = $colors[$type] ?? '#64748b';
    echo "<p style='font-family:monospace;margin:4px 0;color:$color;'>$msg</p>";
    ob_flush(); flush();
}

header('Content-Type: text/html; charset=utf-8');
echo "<!DOCTYPE html><html><head><meta charset='utf-8'>
  <title>Setup DB - Lost & Found</title>
  <style>body{font-family:sans-serif;max-width:700px;margin:40px auto;background:#0f172a;color:#e2e8f0;padding:20px}
    h2{color:#818cf8}pre{background:#1e293b;padding:16px;border-radius:12px;overflow:auto}</style>
</head><body>
<h2>🚀 Lost & Found — Database Setup</h2><pre>";

try {
    // 1. Connect tanpa pilih database dulu
    out("Menghubungkan ke MySQL ($host:$port)...");
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // 2. Buat database jika belum ada
    out("Membuat database `$dbName` (jika belum ada)...");
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // 3. Pilih database
    $pdo->exec("USE `$dbName`");
    out("Database `$dbName` dipilih.", 'ok');

    // 4. Jalankan skema dari database.sql
    out("Menjalankan skema dari database.sql...");
    $sql = file_get_contents(__DIR__ . '/database.sql');
    
    // Eksekusi per statement (PDO tidak bisa multi-statement langsung)
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        fn($s) => $s !== '' && !preg_match('/^--/', $s)
    );
    foreach ($statements as $statement) {
        if (trim($statement) !== '') {
            $pdo->exec($statement);
        }
    }
    out("Skema tabel berhasil dibuat.", 'ok');

    // 5. Seed Users
    out("Menyemai data pengguna...");
    $hash = password_hash('password', PASSWORD_DEFAULT);

    $seedUsers = [
        ['Administrator',       'admin@amikom.ac.id',   'admin', '11.01.0001', '08122334455'],
        ['Fahru Alvito',        'fahru@students.amikom.ac.id', 'user', '25.22.2561', '089876543210'],
        ['Gefa Lintang Permata','gefa@students.amikom.ac.id',  'user', '25.22.2567', '087766554433'],
        ['Tsania Alfina Nur',   'tsania@students.amikom.ac.id','user', '25.22.2570', '081122334455'],
    ];

    $insertUser = $pdo->prepare("INSERT IGNORE INTO users (name,email,password,role,nim_nik,phone,avatar) VALUES (?,?,?,?,?,?,?)");
    $userIds    = [];
    foreach ($seedUsers as [$name, $email, $role, $nim, $phone]) {
        $avatar = 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=4a148c&color=fff';
        $insertUser->execute([$name, $email, $hash, $role, $nim, $phone, $avatar]);
        // Ambil ID (bisa baru atau existing)
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $userIds[$email] = $stmt->fetchColumn();
        out("  ✓ User: $name", 'ok');
    }

    // 6. Seed Items & Photos
    out("Menyemai data barang...");
    $itemTypes = [
        ['Gelang Perak Cantik',       'Aksesoris',       'gelang.jpg',             'lost'],
        ['Tumbler Starbucks Hitam',    'Lainnya',         'tumbler.jpg',            'found'],
        ['Map Dokumen Penting',        'Dokumen',         'dokumen.jpg',            'lost'],
        ['Cardigan Rajut Coklat',      'Pakaian',         'cardigan.jpg',           'found'],
        ['Korsa HMIF Amikom',          'Pakaian',         'korsa (1).jpg',          'lost'],
        ['Jaket Hoodie Hitam Polos',   'Pakaian',         'jaket.jpg',              'found'],
        ['Kunci Motor Honda Vario',    'Aksesoris',       'kunci motor hilang.jpg', 'lost'],
        ['KTM Mahasiswa Amikom',       'Kartu Identitas', 'ktm.jpg',                'found'],
        ['Jam Tangan Casio G-Shock',   'Aksesoris',       'jam tangan hilang.jpg',  'lost'],
        ['Laptop Asus ROG Zephyrus',   'Elektronik',      'laptop.jpg',             'found'],
        ['Buku Pemrograman Web PHP',   'Lainnya',         'buku.jpg',               'lost'],
    ];
    $locations = ['Parkiran Gedung 1','Perpustakaan','Kantin Universitas','Lab Komputer 4','Masjid Kampus','Gedung BSC'];

    $targetDir = __DIR__ . '/uploads/items';
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

    $insertItem  = $pdo->prepare("INSERT INTO items (user_id,type,title,description,category,location,status) VALUES (?,?,?,?,?,?,'active')");
    $insertPhoto = $pdo->prepare("INSERT INTO item_photos (item_id,path) VALUES (?,?)");

    $ownerEmails = ['fahru@students.amikom.ac.id','gefa@students.amikom.ac.id','tsania@students.amikom.ac.id'];

    foreach ($itemTypes as $idx => [$title, $category, $image, $type]) {
        $email  = $ownerEmails[$idx % count($ownerEmails)];
        $userId = $userIds[$email];
        $desc   = "Barang ini " . ($type === 'lost' ? 'hilang' : 'ditemukan') . " di sekitar area kampus Amikom pada pagi hari. Mohon hubungi saya segera jika ada info.";
        $loc    = $locations[array_rand($locations)];

        $insertItem->execute([$userId, $type, $title, $desc, $category, $loc]);
        $itemId = $pdo->lastInsertId();

        // Copy image
        $src = __DIR__ . '/gambar/' . $image;
        if (file_exists($src)) {
            $newName = uniqid() . '_' . preg_replace('/\s+/', '_', $image);
            copy($src, $targetDir . '/' . $newName);
            $insertPhoto->execute([$itemId, 'uploads/items/' . $newName]);
            out("  ✓ Item: $title (gambar ✓)", 'ok');
        } else {
            out("  ✓ Item: $title (gambar tidak ditemukan di /gambar/$image)", 'warn');
        }
    }

    out("", 'ok');
    out("✅ Setup selesai! Database, tabel, dan data awal sudah siap.", 'ok');
    out("🔐 Login admin: admin@amikom.ac.id / password", 'ok');
    out("🔐 Login user : fahru@students.amikom.ac.id / password", 'ok');
    out("", 'ok');
    out("⚠️  HAPUS atau ganti nama file ini (setup_db.php) setelah selesai digunakan!", 'warn');

} catch (PDOException $e) {
    out("❌ Error: " . htmlspecialchars($e->getMessage()), 'error');
}

echo "</pre></body></html>";
