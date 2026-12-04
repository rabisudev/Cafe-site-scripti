<?php
$pageTitle = 'Diller';
require __DIR__ . '/partials/header.php';

$catalog = languageCatalog();
$enabled = enabledLanguageCodes();
// empty enabled = all active
$allEnabled = ($enabled === []);
$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? 'save';
    if ($mode === 'all') {
        setEnabledLanguageCodes([]); // all
        logAdminActivity('languages_all', 'settings', 0, 'Tüm diller açıldı');
        $msg = 'Tüm diller etkinleştirildi.';
        $enabled = [];
        $allEnabled = true;
    } elseif ($mode === 'none') {
        setEnabledLanguageCodes(['tr']); // only Turkish
        logAdminActivity('languages_none', 'settings', 0, 'Sadece Türkçe');
        $msg = 'Diğer diller kapatıldı; yalnızca Türkçe aktif.';
        $enabled = ['tr'];
        $allEnabled = false;
    } else {
        $picked = $_POST['langs'] ?? [];
        if (!is_array($picked)) $picked = [];
        $picked = array_map('strval', $picked);
        if (!in_array('tr', $picked, true)) {
            $picked[] = 'tr';
        }
        // only catalog codes
        $picked = array_values(array_filter($picked, function ($c) use ($catalog) {
            return isset($catalog[$c]);
        }));
        if (count($picked) < 1) {
            $error = 'En az Türkçe seçili olmalı.';
        } else {
            setEnabledLanguageCodes($picked);
            logAdminActivity('languages_update', 'settings', 0, 'Diller: ' . implode(', ', $picked));
            $msg = 'Aktif diller güncellendi.';
            $enabled = $picked;
            $allEnabled = false;
        }
    }
}

// For checkbox UI: if all enabled, check all
$checked = $allEnabled ? array_keys($catalog) : $enabled;
?>
<div class="admin-top">
  <div>
    <div class="admin-label">YERELLEŞTİRME</div>
    <h1>Site Dilleri</h1>
  </div>
</div>

<?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

<div class="form-panel">
  <p style="margin:0 0 16px;color:#666;line-height:1.5">
    Ziyaretçi dil menüsünde görünecek dilleri seçin. <strong>Türkçe</strong> her zaman zorunludur.
    Dil dosyası (<code>lang/xx.php</code>) olmayan diller İngilizce arayüz metinlerine düşer.
  </p>

  <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px">
    <form method="post">
      <input type="hidden" name="mode" value="all">
      <button type="submit" class="btn">Tüm dilleri aç</button>
    </form>
    <form method="post" onsubmit="return confirm('Türkçe dışındaki tüm diller kapatılsın mı?');">
      <input type="hidden" name="mode" value="none">
      <button type="submit" class="btn" style="background:#f5ebe6;color:#8a3b2c">Tüm dilleri kaldır</button>
    </form>
  </div>

  <form method="post">
    <input type="hidden" name="mode" value="save">
    <div class="lang-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:10px;margin-bottom:20px">
      <?php foreach ($catalog as $code => $meta):
        $isTr = $code === 'tr';
        $isOn = in_array($code, $checked, true);
        $hasFile = is_file(__DIR__ . '/../lang/' . $code . '.php');
      ?>
        <label class="lang-card" style="display:flex;align-items:center;gap:10px;padding:12px 14px;border:1px solid #e5ded6;border-radius:10px;background:#fff;cursor:pointer">
          <input type="checkbox" name="langs[]" value="<?= e($code) ?>" <?= $isOn ? 'checked' : '' ?> <?= $isTr ? 'checked onclick="return false"' : '' ?>>
          <span style="font-size:20px"><?= e($meta['flag'] ?? '') ?></span>
          <span style="flex:1">
            <strong style="display:block"><?= e($meta['native'] ?? $code) ?></strong>
            <small style="color:#888"><?= e(strtoupper($code)) ?><?= $hasFile ? '' : ' · dosya yok' ?></small>
          </span>
        </label>
      <?php endforeach; ?>
    </div>
    <button type="submit" class="btn primary">Kaydet</button>
  </form>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
