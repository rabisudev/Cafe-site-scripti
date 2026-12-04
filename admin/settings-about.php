<?php
$pageTitle = 'Site Ayarları — Hakkımızda';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/settings-helper.php';
$keys = [
    'about_hero_sub','about_story_kicker','about_story_title',
    'about_mission_title','about_mission_text','about_promise_title','about_promise_text',
    'about_values_title','about_values_sub',
    'about_gallery_title','about_gallery_sub','about_visit_title','about_visit_text',
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $pdo;
    foreach ($keys as $k) {
        $val = trim($_POST[$k] ?? '');
        $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')->execute([$k, $val]);
    }
    if (function_exists('logActivity')) { try { logActivity('settings', 'update', 'Hakkımızda ayarları'); } catch (Throwable $e) {} }
    header('Location: /admin/settings-about?saved=1');
    exit;
}
$__settingsTab = 'about';
?>
<div class="admin-top"><div><div class="admin-label">AYARLAR</div><h1>Hakkımızda</h1></div></div>
<?php if (isset($_GET['saved'])): ?><div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:8px;margin-bottom:20px">Kaydedildi.</div><?php endif; ?>
<?php require __DIR__ . '/partials/settings-tabs.php'; ?>
<div class="form-panel">
<form method="post">
  <div class="form-grid">
    <label>Hero alt yazı<input name="about_hero_sub" value="<?=sfield('about_hero_sub')?>"></label>
    <label>Hikâye kicker<input name="about_story_kicker" value="<?=sfield('about_story_kicker')?>"></label>
    <label>Hikâye başlık<input name="about_story_title" value="<?=sfield('about_story_title')?>"></label>
    <label>Misyon başlık<input name="about_mission_title" value="<?=sfield('about_mission_title')?>"></label>
    <label>Vaad başlık<input name="about_promise_title" value="<?=sfield('about_promise_title')?>"></label>
    <label>Değerler başlık<input name="about_values_title" value="<?=sfield('about_values_title')?>"></label>
    <label>Değerler alt<input name="about_values_sub" value="<?=sfield('about_values_sub')?>"></label>
    <label>Galeri başlık<input name="about_gallery_title" value="<?=sfield('about_gallery_title')?>"></label>
    <label>Galeri alt<input name="about_gallery_sub" value="<?=sfield('about_gallery_sub')?>"></label>
    <label>Ziyaret başlık<input name="about_visit_title" value="<?=sfield('about_visit_title')?>"></label>
  </div>
  <label>Misyon metin<textarea name="about_mission_text" rows="3"><?=sfield('about_mission_text')?></textarea></label>
  <label>Vaad metin<textarea name="about_promise_text" rows="3"><?=sfield('about_promise_text')?></textarea></label>
  <label>Ziyaret metin<textarea name="about_visit_text" rows="3"><?=sfield('about_visit_text')?></textarea></label>
  <div class="form-actions" style="margin-top:28px"><button class="btn primary" type="submit">Kaydet</button></div>
</form>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
