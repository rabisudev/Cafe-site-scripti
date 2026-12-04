<?php
require_once __DIR__ . '/config.php';
ensureGalleryColumns();
$pageTitle = t('Galeri');
$activePage = 'gallery';
require_once __DIR__ . '/theme/header.php';
$items = [];
try {
    $items = $pdo->query("SELECT id, title, description, image, created_at FROM gallery WHERE image IS NOT NULL AND image<>'' ORDER BY id DESC")->fetchAll();
} catch (Throwable $e) {
    try {
        $items = $pdo->query("SELECT id, title, image FROM gallery WHERE image IS NOT NULL AND image<>'' ORDER BY id DESC")->fetchAll();
    } catch (Throwable $e2) {}
}
$heroImage = siteHeroImageUrl();
?>
<section class="page-hero" style="--page-hero-image:url('<?= e($heroImage) ?>')">
  <div class="container">
    <div class="eyebrow">Mila</div>
    <h1><?= e(t('Galeri')) ?></h1>
    <p><?= e(t('Atmosferimizden kareler')) ?></p>
  </div>
</section>
<section class="section">
  <div class="container">
    <?php if (!$items): ?>
      <p class="empty-state"><?= e(t('Henüz görsel yok.')) ?></p>
    <?php else: ?>
    <div class="gallery-grid">
      <?php foreach ($items as $g):
        $gTitle = contentText('gallery', (int)$g['id'], 'title', $g['title'] ?? '');
        $gDesc = contentText('gallery', (int)$g['id'], 'description', $g['description'] ?? '');
        $gDate = !empty($g['created_at']) ? formatTurkishDate($g['created_at']) : '';
        $imgUrl = baseUrl(ltrim((string)$g['image'], '/'));
      ?>
        <a class="gallery-item"
           href="<?= e($imgUrl) ?>"
           data-gallery-lightbox
           data-gallery-title="<?= e($gTitle) ?>"
           data-gallery-description="<?= e($gDesc) ?>"
           data-gallery-date="<?= e($gDate) ?>"
           aria-label="<?= e($gTitle !== '' ? $gTitle : 'Galeri görselini büyüt') ?>">
          <?php if (!empty($g['image'])): ?>
            <img src="<?= e($imgUrl) ?>" alt="<?= e($gTitle !== '' ? $gTitle : 'Galeri') ?>" loading="lazy" decoding="async">
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
