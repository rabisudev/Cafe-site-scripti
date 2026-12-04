<?php
require_once __DIR__ . '/config.php';
ensureStoresTable();
$pageTitle = t('Mağazalar');
$activePage = 'stores';
$metaDescription = t('Mila Cafe & Patisserie mağazalarını keşfedin. Adres, çalışma saatleri ve yol tarifi.');
require_once __DIR__ . '/theme/header.php';

$q = trim((string)($_GET['q'] ?? ''));
$city = trim((string)($_GET['city'] ?? ''));

$sql = "SELECT * FROM stores WHERE active=1";
$params = [];
if ($city !== '') {
  $sql .= " AND city LIKE ?";
  $params[] = '%' . $city . '%';
}
if ($q !== '') {
  $sql .= " AND (name LIKE ? OR address LIKE ? OR district LIKE ? OR city LIKE ?)";
  $params[] = '%' . $q . '%';
  $params[] = '%' . $q . '%';
  $params[] = '%' . $q . '%';
  $params[] = '%' . $q . '%';
}
$sql .= " ORDER BY sort_order, city, name";
$st = $pdo->prepare($sql);
$st->execute($params);
$stores = $st->fetchAll();

$cities = $pdo->query("SELECT DISTINCT city FROM stores WHERE active=1 AND city<>'' ORDER BY city")->fetchAll(PDO::FETCH_COLUMN);
?>

<section class="page-hero light">
  <div class="container">
    <div class="eyebrow"><?= e(t('Mağazalar')) ?></div>
    <h1><?= e(t('Sana en yakın şubeyi bul')) ?></h1>
    <p><?= e(t('İyi kahve, iyi tatlı, iyi sohbet. Günün en güzel molası burada başlar.')) ?></p>
  </div>
</section>

<section class="news-section stores-blog-style">
  <div class="container">
    <form class="stores-filter-bar" method="get" action="<?= e(langPath('stores')) ?>">
      <div class="sfb-field">
        <select name="city"  aria-label="<?= e(t('İl seçin')) ?>">
          <option value=""><?= e(t('İl seçin')) ?></option>
          <?php foreach ($cities as $c): ?>
            <option value="<?= e($c) ?>" <?= $city === $c ? 'selected' : '' ?>><?= e($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="sfb-search">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('Mağaza Ara')) ?>" aria-label="<?= e(t('Mağaza Ara')) ?>">
        <button type="submit" class="sbx-btn sbx-btn-dark" aria-label="<?= e(t('Ara')) ?>">
          <i class="fa-solid fa-magnifying-glass"></i>
          <span><?= e(t('Ara')) ?></span>
        </button>
      </div>
    </form>

    <h2><?= e($city !== '' || $q !== '' ? t('Sonuçlar') : t('Şubelerimiz')) ?></h2>
    <p class="news-lead"><?= e(t('Mağazalarımızı ziyaret edin, sıcak atmosferimizi ve taze lezzetlerimizi yerinde deneyin.')) ?></p>

    <?php if (!$stores): ?>
      <p class="empty-state"><?= e(t('Sonuç bulunamadı.')) ?></p>
    <?php else: ?>
      <div class="news-grid stores-card-grid">
        <?php foreach ($stores as $s):
          $name = (string)($s['name'] ?? '');
          $addr = trim((string)($s['address'] ?? ''));
          $cityName = trim((string)($s['city'] ?? ''));
          $district = trim((string)($s['district'] ?? ''));
          $phone = trim((string)($s['phone'] ?? ''));
          $hours = trim((string)($s['hours'] ?? ''));
          $mapUrl = trim((string)($s['map_url'] ?? ''));
          $fullAddr = $addr;
          if ($district !== '') $fullAddr = $fullAddr !== '' ? $fullAddr . ', ' . $district : $district;
          if ($cityName !== '') $fullAddr = $fullAddr !== '' ? $fullAddr . ', ' . $cityName : $cityName;
        ?>
          <article class="news-card store-card">
            <div class="store-card-icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></div>
            <h3><?= e($name) ?></h3>
            <?php if ($cityName || $district): ?>
              <div class="news-card-meta">
                <?= e(trim($district . ($district && $cityName ? ' · ' : '') . $cityName)) ?>
              </div>
            <?php endif; ?>
            <?php if ($fullAddr): ?>
              <p class="store-card-addr"><?= e($fullAddr) ?></p>
            <?php endif; ?>
            <?php if ($hours): ?>
              <p class="store-card-hours"><i class="fa-regular fa-clock"></i> <?= e($hours) ?></p>
            <?php endif; ?>
            <?php if ($phone): ?>
              <p class="store-card-phone">
                <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><i class="fa-solid fa-phone"></i> <?= e($phone) ?></a>
              </p>
            <?php endif; ?>
            <div class="store-card-actions">
              <?php if ($mapUrl): ?>
                <?php if (str_contains($mapUrl, 'maps/embed') || str_contains($mapUrl, 'output=embed')): ?>
                  <a class="sbx-btn sbx-btn-outline" href="<?= e($mapUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <?= e(t('Yol tarifi')) ?> <i class="fa-solid fa-arrow-right"></i>
                  </a>
                <?php else: ?>
                  <a class="sbx-btn sbx-btn-outline" href="<?= e($mapUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <?= e(t('Yol tarifi')) ?> <i class="fa-solid fa-arrow-right"></i>
                  </a>
                <?php endif; ?>
              <?php endif; ?>
              <?php if ($phone): ?>
                <a class="sbx-btn sbx-btn-dark" href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>">
                  <?= e(t('Ara')) ?>
                </a>
              <?php endif; ?>
            </div>
            <?php if ($mapUrl && (str_contains($mapUrl, 'maps/embed') || str_contains($mapUrl, 'google.com/maps/embed'))): ?>
              <div class="store-card-map">
                <iframe title="<?= e($name) ?>" src="<?= e($mapUrl) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
