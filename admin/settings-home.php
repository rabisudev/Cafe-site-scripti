<?php
$pageTitle = 'Site Ayarları — Ana Sayfa';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/settings-helper.php';

$keys = [
    'home_story_kicker','home_story_title','home_story_text','home_story_btn','home_story_url',
    'home_promo_kicker','home_promo_title','home_promo_text','home_promo_btn','home_promo_url',
    'home_values_title','home_values_sub',
    'home_v1_title','home_v1_text','home_v2_title','home_v2_text','home_v3_title','home_v3_text',
    'home_cta_title','home_cta_text','home_cta_btn','home_cta_url',
    'home_cats_title','home_cats_sub','home_feat_title','home_feat_sub',
    'home_gallery_title','home_gallery_sub','home_blog_title','home_blog_sub',
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $pdo;
    foreach ($keys as $k) {
        $val = trim($_POST[$k] ?? '');
        $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')->execute([$k, $val]);
    }
    if (!empty($_POST['remove_home_story_image'])) {
        $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')->execute(['home_story_image', '']);
    }
    if (!empty($_FILES['home_story_image']['name']) && $_FILES['home_story_image']['error'] === UPLOAD_ERR_OK) {
        $dir = __DIR__ . '/../uploads/home';
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        $ext = strtolower(pathinfo($_FILES['home_story_image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'], true)) {
            $name = 'home_story_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['home_story_image']['tmp_name'], $dir . '/' . $name)) {
                $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')->execute(['home_story_image', 'uploads/home/' . $name]);
            }
        }
    }
    if (function_exists('logActivity')) { try { logActivity('settings', 'update', 'Ana sayfa ayarları'); } catch (Throwable $e) {} }
    header('Location: /admin/settings-home?saved=1');
    exit;
}
$__settingsTab = 'home';
?>
<div class="admin-top"><div><div class="admin-label">AYARLAR</div><h1>Ana Sayfa</h1></div></div>
<?php if (isset($_GET['saved'])): ?><div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:8px;margin-bottom:20px">Kaydedildi.</div><?php endif; ?>
<?php require __DIR__ . '/partials/settings-tabs.php'; ?>
<div class="form-panel">
<form method="post" enctype="multipart/form-data">
  <h3 style="margin:0 0 8px;font-size:16px;color:#222">Marka Hikâyesi</h3>
  <div class="form-grid">
    <label>Kicker<input name="home_story_kicker" value="<?=sfield('home_story_kicker','Mila Hikâyesi')?>"></label>
    <label>Buton yazısı<input name="home_story_btn" value="<?=sfield('home_story_btn','Hikâyemizi Keşfet')?>"></label>
    <label>Buton linki<input name="home_story_url" value="<?=sfield('home_story_url','/about')?>"></label>
  </div>
  <label>Başlık<textarea name="home_story_title" rows="2"><?=sfield('home_story_title')?></textarea></label>
  <label>Metin<textarea name="home_story_text" rows="4"><?=sfield('home_story_text')?></textarea></label>
  <label>Hikâye görseli
    <input type="file" name="home_story_image" accept="image/*">
    <?php if (settingRaw('home_story_image')): ?>
      <img class="preview" src="<?=e(baseUrl(settingRaw('home_story_image')))?>" style="max-height:90px;margin-top:8px;display:block;border-radius:8px">
      <label style="margin-top:6px;font-size:13px"><input type="checkbox" name="remove_home_story_image" value="1"> Görseli kaldır</label>
    <?php endif; ?>
  </label>

  <hr style="margin:28px 0;border:0;border-top:1px solid #eee">
  <h3 style="margin:0 0 8px;font-size:16px;color:#222">Promo bandı</h3>
  <div class="form-grid">
    <label>Kicker<input name="home_promo_kicker" value="<?=sfield('home_promo_kicker')?>"></label>
    <label>Başlık<input name="home_promo_title" value="<?=sfield('home_promo_title')?>"></label>
    <label>Buton<input name="home_promo_btn" value="<?=sfield('home_promo_btn')?>"></label>
    <label>Link<input name="home_promo_url" value="<?=sfield('home_promo_url')?>"></label>
  </div>
  <label>Metin<textarea name="home_promo_text" rows="3"><?=sfield('home_promo_text')?></textarea></label>

  <hr style="margin:28px 0;border:0;border-top:1px solid #eee">
  <h3 style="margin:0 0 8px;font-size:16px;color:#222">Bölüm başlıkları</h3>
  <div class="form-grid">
    <label>Kategoriler başlık<input name="home_cats_title" value="<?=sfield('home_cats_title')?>"></label>
    <label>Kategoriler alt yazı<input name="home_cats_sub" value="<?=sfield('home_cats_sub')?>"></label>
    <label>Öne çıkanlar başlık<input name="home_feat_title" value="<?=sfield('home_feat_title')?>"></label>
    <label>Öne çıkanlar alt yazı<input name="home_feat_sub" value="<?=sfield('home_feat_sub')?>"></label>
    <label>Galeri başlık<input name="home_gallery_title" value="<?=sfield('home_gallery_title')?>"></label>
    <label>Galeri alt yazı<input name="home_gallery_sub" value="<?=sfield('home_gallery_sub')?>"></label>
    <label>Blog başlık<input name="home_blog_title" value="<?=sfield('home_blog_title')?>"></label>
    <label>Blog alt yazı<input name="home_blog_sub" value="<?=sfield('home_blog_sub')?>"></label>
  </div>

  <hr style="margin:28px 0;border:0;border-top:1px solid #eee">
  <h3 style="margin:0 0 8px;font-size:16px;color:#222">Neden Mila? (3 kart)</h3>
  <div class="form-grid">
    <label>Bölüm başlığı<input name="home_values_title" value="<?=sfield('home_values_title')?>"></label>
    <label>Bölüm alt yazı<input name="home_values_sub" value="<?=sfield('home_values_sub')?>"></label>
    <label>1. Kart başlık<input name="home_v1_title" value="<?=sfield('home_v1_title')?>"></label>
    <label>2. Kart başlık<input name="home_v2_title" value="<?=sfield('home_v2_title')?>"></label>
    <label>3. Kart başlık<input name="home_v3_title" value="<?=sfield('home_v3_title')?>"></label>
  </div>
  <label>1. Kart metin<textarea name="home_v1_text" rows="2"><?=sfield('home_v1_text')?></textarea></label>
  <label>2. Kart metin<textarea name="home_v2_text" rows="2"><?=sfield('home_v2_text')?></textarea></label>
  <label>3. Kart metin<textarea name="home_v3_text" rows="2"><?=sfield('home_v3_text')?></textarea></label>

  <hr style="margin:28px 0;border:0;border-top:1px solid #eee">
  <h3 style="margin:0 0 8px;font-size:16px;color:#222">Alt CTA</h3>
  <div class="form-grid">
    <label>Başlık<input name="home_cta_title" value="<?=sfield('home_cta_title')?>"></label>
    <label>Buton<input name="home_cta_btn" value="<?=sfield('home_cta_btn')?>"></label>
    <label>Link<input name="home_cta_url" value="<?=sfield('home_cta_url')?>"></label>
  </div>
  <label>Metin<textarea name="home_cta_text" rows="2"><?=sfield('home_cta_text')?></textarea></label>

  <div class="form-actions" style="margin-top:28px"><button class="btn primary" type="submit">Kaydet</button></div>
</form>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
