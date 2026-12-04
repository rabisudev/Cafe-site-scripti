<?php
require_once __DIR__ . '/config.php';
$slug = trim((string)($_GET['slug'] ?? ''));
$st = $pdo->prepare("SELECT p.*, c.name AS cat_name, c.id AS cat_id FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.slug=? AND p.active=1 LIMIT 1");
$st->execute([$slug]);
$p = $st->fetch();
if (!$p) {
  http_response_code(404);
  require __DIR__ . '/404.php';
  exit;
}

$name = contentText('products', (int)$p['id'], 'name', $p['name']);
$desc = contentText('products', (int)$p['id'], 'description', $p['description'] ?? '');
$pageTitle = $name;
$activePage = 'products';
$metaDescription = mb_strimwidth(strip_tags($desc), 0, 160, '');
require_once __DIR__ . '/theme/header.php';
$heroImage = siteHeroImageUrl();

$orderLinks = [];
try {
  if (function_exists('ensureProductOrderLinksTable')) ensureProductOrderLinksTable();
  $stL = $pdo->prepare("SELECT * FROM product_order_links WHERE product_id=? AND active=1 ORDER BY sort_order, id");
  $stL->execute([(int)$p['id']]);
  $orderLinks = $stL->fetchAll();
} catch (Throwable $e) {}

if (!$orderLinks && !empty($p['order_link'])) {
  $orderLinks = [[
    'name' => t('Sipariş Ver'),
    'url' => $p['order_link'],
    'logo' => null,
    'color' => '#006241',
  ]];
}

$catName = !empty($p['cat_name'])
  ? contentText('categories', (int)$p['cat_id'], 'name', $p['cat_name'])
  : '';
$short = $desc !== '' ? mb_strimwidth(strip_tags($desc), 0, 140, '') : '';
$hasPrice = isset($p['price']) && $p['price'] !== '' && $p['price'] !== null && (float)$p['price'] > 0;
$priceStr = $hasPrice ? number_format((float)$p['price'], 2, ',', '.') . ' ₺' : '';
?>
<div class="pd-page">
<section class="pd-hero" style="--page-hero-image:url('<?= e($heroImage) ?>')">
  <div class="container">
    <nav class="pd-crumb" aria-label="breadcrumb">
      <a href="<?= e(langPath('menu')) ?>" data-spa data-spa><?= e(t('Menü')) ?></a>
      <?php if ($catName): ?>
        <span class="sep">/</span>
        <a href="<?= e(langPath('menu')) ?>#cat-<?= (int)$p['cat_id'] ?>"><?= e($catName) ?></a>
      <?php endif; ?>
      <span class="sep">/</span>
      <span><?= e($name) ?></span>
    </nav>

    <div class="pd-hero-grid">
      <div class="pd-hero-copy">
        <h1>
          <?= e($name) ?>
          <span class="pd-fav" aria-hidden="true"><i class="fa-solid fa-heart"></i></span>
        </h1>
        <?php if ($short): ?>
          <p class="sub"><?= e($short) ?></p>
        <?php endif; ?>
        <?php if ($hasPrice): ?>
          <div class="pd-hero-price"><?= e($priceStr) ?></div>
        <?php endif; ?>
        <p class="pd-note">*<?= e(t('Ürün stokları mağazaya göre değişebilir.')) ?></p>
      </div>
      <div class="pd-hero-visual">
        <div class="pd-img-circle">
          <?php if (!empty($p['image'])): ?>
            <img src="<?= e(baseUrl($p['image'])) ?>" alt="<?= e($name) ?>">
          <?php else: ?>
            <div class="pd-img-ph">Mila</div>
          <?php endif; ?>
        </div>
        <div class="wave" aria-hidden="true"></div>
      </div>
    </div>
  </div>
</section>

<section class="pd-body">
  <div class="container">
    <div class="pd-card">
      <h2><?= e(t('Ürün Bilgisi')) ?></h2>
      <?php if ($desc): ?>
        <div class="pd-desc"><?= nl2br(e($desc)) ?></div>
      <?php else: ?>
        <p class="muted"><?= e(t('Bu ürün için detaylı açıklama yakında eklenecek.')) ?></p>
      <?php endif; ?>
      <?php if ($hasPrice): ?>
        <div class="pd-price"><?= e($priceStr) ?></div>
      <?php endif; ?>
    </div>

    <?php if ($orderLinks): ?>
    <div class="pd-card pd-order-card">
      <div class="pd-order-head">
        <span class="pd-order-icon"><i class="fa-solid fa-bicycle"></i></span>
        <div>
          <strong><?= e(t('Teslimat')) ?></strong>
          <span><?= e(t('Coffee & Food delivery — siparişini partnerlerimizden ver.')) ?></span>
        </div>
      </div>
      <div class="pd-partners">
        <?php foreach ($orderLinks as $pr):
          $url = trim((string)($pr['url'] ?? '#'));
          if ($url === '') continue;
          $color = trim((string)($pr['color'] ?? '')) ?: '#006241';
          if ($color[0] !== '#') $color = '#' . $color;
          $letter = mb_strtoupper(mb_substr((string)($pr['name'] ?? 'P'), 0, 1));
        ?>
          <a class="pd-partner" href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer">
            <?php if (!empty($pr['logo'])): ?>
              <img src="<?= e(baseUrl($pr['logo'])) ?>" alt="<?= e($pr['name']) ?>">
            <?php else: ?>
              <span class="pd-partner-ico" style="background:<?= e($color) ?> !important;color:#fff !important"><?= e($letter) ?></span>
            <?php endif; ?>
            <span><?= e($pr['name']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="pd-actions">
      <a class="sbx-btn sbx-btn-outline" href="<?= e(langPath('menu')) ?>" data-spa data-spa>
        <i class="fa-solid fa-arrow-left"></i> <?= e(t('Menüye dön')) ?>
      </a>
      <a class="sbx-btn sbx-btn-green" href="<?= e(langPath('delivery')) ?>" data-spa data-spa><?= e(t('Genel Teslimat')) ?></a>
    </div>
  </div>
</section>
</div>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
