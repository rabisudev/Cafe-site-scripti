<?php
$pageTitle = 'Site Ayarları — Uygulama & Delivery';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/settings-helper.php';
$keys = ['delivery_getir','delivery_trendyol','delivery_yemeksepeti','delivery_migros','app_store_url','play_store_url'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $pdo;
    foreach ($keys as $k) {
        $val = trim($_POST[$k] ?? '');
        $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')->execute([$k, $val]);
    }
    if (function_exists('logActivity')) { try { logActivity('settings', 'update', 'Uygulama & delivery ayarları'); } catch (Throwable $e) {} }
    header('Location: /admin/settings-app?saved=1');
    exit;
}
$__settingsTab = 'app';
?>
<div class="admin-top"><div><div class="admin-label">AYARLAR</div><h1>Uygulama & Delivery</h1></div></div>
<?php if (isset($_GET['saved'])): ?><div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:8px;margin-bottom:20px">Kaydedildi.</div><?php endif; ?>
<?php require __DIR__ . '/partials/settings-tabs.php'; ?>
<div class="form-panel">
<form method="post">
  <h3 style="margin:0 0 16px;font-size:15px;color:#666">Delivery linkleri</h3>
  <div class="form-grid">
    <label>Getir URL<input name="delivery_getir" value="<?=sfield('delivery_getir')?>"></label>
    <label>Trendyol URL<input name="delivery_trendyol" value="<?=sfield('delivery_trendyol')?>"></label>
    <label>Yemeksepeti URL<input name="delivery_yemeksepeti" value="<?=sfield('delivery_yemeksepeti')?>"></label>
    <label>Migros URL<input name="delivery_migros" value="<?=sfield('delivery_migros')?>"></label>
  </div>
  <hr style="margin:28px 0;border:0;border-top:1px solid #eee">
  <h3 style="margin:0 0 8px;font-size:16px;color:#222">Mobil Uygulama</h3>
  <p class="form-help" style="margin-bottom:16px">Link boşsa footer’daki rozet gizlenir.</p>
  <div class="form-grid">
    <label>App Store URL<input name="app_store_url" value="<?=sfield('app_store_url')?>" placeholder="https://apps.apple.com/..."></label>
    <label>Google Play URL<input name="play_store_url" value="<?=sfield('play_store_url')?>" placeholder="https://play.google.com/..."></label>
  </div>
  <div class="form-actions" style="margin-top:28px"><button class="btn primary" type="submit">Kaydet</button></div>
</form>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
