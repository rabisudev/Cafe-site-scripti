<?php
$pageTitle = 'Site Ayarları — Kariyer';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/settings-helper.php';
$keys = ['career_title','career_subtitle','career_intro','career_how_title','career_how_text'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $pdo;
    foreach ($keys as $k) {
        $val = trim($_POST[$k] ?? '');
        $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')->execute([$k, $val]);
    }
    if (function_exists('logActivity')) { try { logActivity('settings', 'update', 'Kariyer ayarları'); } catch (Throwable $e) {} }
    header('Location: /admin/settings-career?saved=1');
    exit;
}
$__settingsTab = 'career';
?>
<div class="admin-top"><div><div class="admin-label">AYARLAR</div><h1>Kariyer</h1></div></div>
<?php if (isset($_GET['saved'])): ?><div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:8px;margin-bottom:20px">Kaydedildi.</div><?php endif; ?>
<?php require __DIR__ . '/partials/settings-tabs.php'; ?>
<div class="form-panel">
<form method="post">
  <div class="form-grid">
    <label>Başlık<input name="career_title" value="<?=sfield('career_title')?>"></label>
    <label>Alt başlık<input name="career_subtitle" value="<?=sfield('career_subtitle')?>"></label>
    <label>Nasıl başlık<input name="career_how_title" value="<?=sfield('career_how_title')?>"></label>
  </div>
  <label>Giriş metni<textarea name="career_intro" rows="4"><?=sfield('career_intro')?></textarea></label>
  <label>Nasıl metin<textarea name="career_how_text" rows="4"><?=sfield('career_how_text')?></textarea></label>
  <div class="form-actions" style="margin-top:28px"><button class="btn primary" type="submit">Kaydet</button></div>
</form>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
