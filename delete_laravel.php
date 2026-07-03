<?php
/**
 * delete_laravel.php
 * ==================
 * Buka sekali di browser: http://localhost/native-clone/delete_laravel.php
 * Script ini akan menghapus semua folder dan file Laravel.
 * HAPUS file ini setelah selesai!
 */

// Konfirmasi via GET parameter
$confirmed = isset($_GET['confirm']) && $_GET['confirm'] === 'yes';

// Daftar folder yang akan dihapus
$foldersToDelete = [
    'app', 'bootstrap', 'config', 'database',
    'public', 'resources', 'routes', 'storage',
    'tests', 'vendor', 'html_views'
];

// Daftar file yang akan dihapus
$filesToDelete = [
    'artisan', 'composer.json', 'composer.lock',
    'package.json', 'vite.config.js', 'phpunit.xml',
    'test.html', '.editorconfig', '.env.example',
    '.gitattributes', 'cleanup_laravel.bat'
];

// Helper: hapus folder secara rekursif
function deleteFolder(string $path): bool {
    if (!is_dir($path)) return false;
    $files = array_diff(scandir($path), ['.', '..']);
    foreach ($files as $file) {
        $full = $path . DIRECTORY_SEPARATOR . $file;
        is_dir($full) ? deleteFolder($full) : unlink($full);
    }
    return rmdir($path);
}

$results = [];
$base = __DIR__;

if ($confirmed) {
    // Hapus folders
    foreach ($foldersToDelete as $folder) {
        $fullPath = $base . '/' . $folder;
        if (is_dir($fullPath)) {
            $ok = deleteFolder($fullPath);
            $results[] = ['type' => 'folder', 'name' => $folder, 'ok' => $ok];
        } else {
            $results[] = ['type' => 'folder', 'name' => $folder, 'ok' => null]; // skip: tidak ada
        }
    }
    // Hapus files
    foreach ($filesToDelete as $file) {
        $fullPath = $base . '/' . $file;
        if (file_exists($fullPath)) {
            $ok = unlink($fullPath);
            $results[] = ['type' => 'file', 'name' => $file, 'ok' => $ok];
        } else {
            $results[] = ['type' => 'file', 'name' => $file, 'ok' => null]; // skip: tidak ada
        }
    }
}

// Tampilkan sisa isi folder
$remaining = [];
if ($confirmed) {
    $allItems = array_diff(scandir($base), ['.', '..']);
    foreach ($allItems as $item) {
        $remaining[] = $item . (is_dir($base . '/' . $item) ? '/' : '');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cleanup Laravel - Lost & Found</title>
<style>
  * { box-sizing: border-box; }
  body { font-family: 'Segoe UI', sans-serif; background: #0f172a; color: #e2e8f0; max-width: 750px; margin: 40px auto; padding: 20px; }
  h1 { color: #818cf8; font-size: 1.6rem; margin-bottom: 4px; }
  p.sub { color: #94a3b8; font-size: .9rem; margin-top: 0; }
  .card { background: #1e293b; border-radius: 16px; padding: 24px; margin-bottom: 20px; }
  .btn { display: inline-block; background: #ef4444; color: white; padding: 14px 32px; border-radius: 50px; text-decoration: none; font-weight: 700; font-size: 1rem; transition: transform .2s; }
  .btn:hover { transform: translateY(-2px); background: #dc2626; }
  .btn-safe { background: #22c55e; }
  .btn-safe:hover { background: #16a34a; }
  .result-item { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid #334155; font-size: .9rem; }
  .result-item:last-child { border-bottom: none; }
  .icon { font-size: 1.1rem; }
  .ok   { color: #22c55e; }
  .fail { color: #ef4444; }
  .skip { color: #64748b; }
  .tag  { font-size: .7rem; padding: 2px 8px; border-radius: 20px; background: #334155; color: #94a3b8; font-weight: 600; }
  .remaining { background: #0f172a; border-radius: 10px; padding: 16px; font-family: monospace; font-size: .85rem; line-height: 1.8; }
  .remaining span.dir  { color: #818cf8; }
  .remaining span.file { color: #94a3b8; }
  .warning { background: #7c2d12; border-radius: 12px; padding: 14px 18px; color: #fef3c7; font-size: .9rem; margin-bottom: 20px; }
</style>
</head>
<body>
<h1>🧹 Cleanup Laravel — Lost & Found</h1>
<p class="sub">Script ini menghapus semua direktori dan file Laravel dari folder native-clone.</p>

<?php if (!$confirmed): ?>
  <div class="card">
    <div class="warning">⚠️ <strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan. Pastikan semua file PHP Native sudah benar sebelum melanjutkan.</div>
    
    <p><strong>Folder yang akan dihapus:</strong></p>
    <div class="remaining">
      <?php foreach ($foldersToDelete as $f): ?>
        <?php $exists = is_dir(__DIR__.'/'.$f); ?>
        <span class="<?= $exists ? 'dir' : '' ?>" style="<?= $exists ? '' : 'opacity:.4' ?>">
          <?= $exists ? '📁' : '✖' ?> <?= $f ?>/
        </span><br>
      <?php endforeach; ?>
    </div>

    <p style="margin-top:16px"><strong>File yang akan dihapus:</strong></p>
    <div class="remaining">
      <?php foreach ($filesToDelete as $f): ?>
        <?php $exists = file_exists(__DIR__.'/'.$f); ?>
        <span class="file" style="<?= $exists ? '' : 'opacity:.4' ?>">
          <?= $exists ? '📄' : '✖' ?> <?= $f ?>
        </span><br>
      <?php endforeach; ?>
    </div>

    <div style="margin-top: 24px; display:flex; gap:12px; flex-wrap:wrap;">
      <a href="?confirm=yes" class="btn">🗑️ Ya, Hapus Sekarang!</a>
      <a href="index.php" class="btn btn-safe">↩ Kembali ke Beranda</a>
    </div>
  </div>

<?php else: ?>
  <div class="card">
    <h2 style="color:#22c55e; margin-top:0">✅ Proses Selesai!</h2>
    
    <?php foreach ($results as $r): ?>
      <div class="result-item">
        <?php if ($r['ok'] === true): ?>
          <span class="icon ok">✓</span>
          <span class="ok">Dihapus</span>
        <?php elseif ($r['ok'] === false): ?>
          <span class="icon fail">✗</span>
          <span class="fail">Gagal dihapus</span>
        <?php else: ?>
          <span class="icon skip">—</span>
          <span class="skip">Tidak ditemukan</span>
        <?php endif; ?>
        <span class="tag"><?= $r['type'] === 'folder' ? '📁 Folder' : '📄 File' ?></span>
        <code style="color:#cbd5e1"><?= htmlspecialchars($r['name']) ?></code>
      </div>
    <?php endforeach; ?>

    <hr style="border-color:#334155; margin: 20px 0;">
    <h3 style="margin-bottom:10px; color:#94a3b8">📂 Sisa isi folder sekarang:</h3>
    <div class="remaining">
      <?php foreach ($remaining as $item): ?>
        <?php $isDir = str_ends_with($item, '/'); ?>
        <span class="<?= $isDir ? 'dir' : 'file' ?>"><?= $isDir ? '📁' : '📄' ?> <?= htmlspecialchars($item) ?></span><br>
      <?php endforeach; ?>
    </div>

    <div style="margin-top:24px; background:#1c3a1e; padding:14px 18px; border-radius:12px; color:#bbf7d0; font-size:.9rem;">
      ⚠️ <strong>Hapus file ini</strong> (<code>delete_laravel.php</code>) setelah selesai! Jangan biarkan tersedia di server produksi.<br><br>
      🚀 Langkah berikutnya: <a href="setup_db.php" style="color:#4ade80">Buka setup_db.php</a> untuk inisialisasi database.
    </div>

    <div style="margin-top:16px;">
      <a href="index.php" class="btn btn-safe">🏠 Buka Beranda App</a>
    </div>
  </div>
<?php endif; ?>

</body>
</html>
