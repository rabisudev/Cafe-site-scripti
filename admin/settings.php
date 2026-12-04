<?php
$pageTitle = 'Site Ayarları — Genel';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/settings-helper.php';

$keys = [
  'site_name','tagline','description','about_text','address',
  'header_cta1_text','header_cta1_url','header_cta2_text','header_cta2_url',
  'header_store_text','header_store_url',
  'footer_col1_title','footer_col2_title','footer_col3_title','footer_col4_title','footer_copy','footer_credit_brands',
];
$translated = ['site_name','tagline','description','about_text','address','header_cta1_text','header_cta2_text','footer_col1_title','footer_col2_title','footer_col3_title','footer_col4_title','footer_copy'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_POST['_settings_redirect'] = '/admin/settings?saved=1';
    settingsSaveKeys($keys, $translated);
}
$__settingsTab = 'general';
?>
<div class="admin-top">
  <div>
    <div class="admin-label">AYARLAR</div>
    <h1>Genel Ayarlar</h1>
  </div>
</div>
<?php if (isset($_GET['saved'])): ?>
  <div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:8px;margin-bottom:20px">Kaydedildi.</div>
<?php endif; ?>
<?php require __DIR__ . '/partials/settings-tabs.php'; ?>
<div class="form-panel">
  <form method="post" enctype="multipart/form-data">
    <h3 style="margin:0 0 16px;font-size:15px;color:#666">Genel Bilgiler</h3>
    <div class="form-grid">
      <label>Site adı<input name="site_name" value="<?=sfield('site_name')?>"></label>
      <label>Slogan<input name="tagline" value="<?=sfield('tagline')?>"></label>
    </div>
    <label>Site açıklaması (SEO)<textarea name="description" rows="3"><?=sfield('description')?></textarea></label>
    <label>Hakkımızda metni (kısa)<textarea name="about_text" rows="4"><?=sfield('about_text')?></textarea></label>
    <label>Adres<input name="address" value="<?=sfield('address')?>"></label>

    <hr style="margin:28px 0;border:0;border-top:1px solid #eee">
    <h3 style="margin:0 0 16px;font-size:15px;color:#666">Header butonları</h3>
    <div class="form-grid">
      <label>CTA 1 yazı<input name="header_cta1_text" value="<?=sfield('header_cta1_text')?>"></label>
      <label>CTA 1 link<input name="header_cta1_url" value="<?=sfield('header_cta1_url')?>"></label>
      <label>CTA 2 yazı<input name="header_cta2_text" value="<?=sfield('header_cta2_text')?>"></label>
      <label>CTA 2 link<input name="header_cta2_url" value="<?=sfield('header_cta2_url')?>"></label>
      <label>Mağaza yazı<input name="header_store_text" value="<?=sfield('header_store_text')?>"></label>
      <label>Mağaza link<input name="header_store_url" value="<?=sfield('header_store_url')?>"></label>
    </div>

    <hr style="margin:28px 0;border:0;border-top:1px solid #eee">
    <h3 style="margin:0 0 16px;font-size:15px;color:#666">Footer</h3>
    <div class="form-grid">
      <label>Kolon 1 başlık<input name="footer_col1_title" value="<?=sfield('footer_col1_title')?>"></label>
      <label>Kolon 2 başlık<input name="footer_col2_title" value="<?=sfield('footer_col2_title')?>"></label>
      <label>Kolon 3 başlık<input name="footer_col3_title" value="<?=sfield('footer_col3_title')?>"></label>
      <label>Kolon 4 başlık<input name="footer_col4_title" value="<?=sfield('footer_col4_title')?>"></label>
    </div>
    <label>Footer alt yazı (doluysa ajans logolarının yerine geçer)<input name="footer_copy" value="<?=sfield('footer_copy')?>"></label>
    <label style="display:flex;align-items:center;gap:8px;margin-top:12px">
      <input type="checkbox" name="footer_credit_brands" value="1" <?= settingRaw('footer_credit_brands','1') !== '0' ? 'checked' : '' ?>>
      Footer ajans logoları (Saynom / Endülüs Ajans)
    </label>

    <hr style="margin:28px 0;border:0;border-top:1px solid #eee">
    <h3 style="margin:0 0 16px;font-size:15px;color:#666">Logolar</h3>
    <div class="form-grid">
      <label>Logo
        <input type="file" name="logo" accept="image/*">
        <?php if(settingRaw('logo')): ?><img class="preview" src="<?=e(baseUrl(settingRaw('logo')))?>" style="max-height:60px;margin-top:8px;display:block"><?php endif; ?>
      </label>
      <label>Favicon
        <input type="file" name="favicon" accept="image/*">
        <?php if(settingRaw('favicon')): ?><img class="preview" src="<?=e(baseUrl(settingRaw('favicon')))?>" style="max-height:40px;margin-top:8px;display:block"><?php endif; ?>
      </label>
      <label>Footer Logo
        <input type="file" name="logo_footer" accept="image/*">
        <?php if(settingRaw('logo_footer')): ?><img class="preview" src="<?=e(baseUrl(settingRaw('logo_footer')))?>" style="max-height:60px;margin-top:8px;display:block"><?php endif; ?>
      </label>
    </div>

    <hr style="margin:28px 0;border:0;border-top:1px solid #eee">
    <h3 style="margin:0 0 16px;font-size:15px;color:#666">English (özet)</h3>
    <label>Site name (EN)<input name="en_site_name" value="<?=enfield('site_name')?>"></label>
    <label>Tagline (EN)<input name="en_tagline" value="<?=enfield('tagline')?>"></label>
    <label>About text (EN)<textarea name="en_about_text" rows="2"><?=enfield('about_text')?></textarea></label>

    <div class="form-actions" style="margin-top:28px">
      <button class="btn primary" type="submit">Kaydet</button>
    </div>
  </form>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
