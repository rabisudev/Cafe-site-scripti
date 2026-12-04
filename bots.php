<?php
require_once __DIR__ . '/config.php';
$pageTitle = t('Ürünler');
$activePage = 'products';
$metaDescription = setting('site_name', 'Mila') . ' — ' . t('ürünler ve menü');
require_once __DIR__ . '/theme/header.php';
$heroImage = siteHeroImageUrl();

$q = trim((string)($_GET['q'] ?? ''));
$catFilter = (int)($_GET['cat'] ?? 0);

$cats = [];
try { $cats = $pdo->query("SELECT * FROM categories ORDER BY sort_order, id")->fetchAll(); } catch (Throwable $e) {}

$products = [];
try {
  if ($q !== '') {
    $st = $pdo->prepare("SELECT * FROM products WHERE active=1 AND (name LIKE ? OR description LIKE ?) ORDER BY sort_order, id");
    $st->execute(['%'.$q.'%', '%'.$q.'%']);
    $products = $st->fetchAll();
  } elseif ($catFilter > 0) {
    $st = $pdo->prepare("SELECT * FROM products WHERE active=1 AND category_id=? ORDER BY sort_order, id");
    $st->execute([$catFilter]);
    $products = $st->fetchAll();
  } else {
    $products = $pdo->query("SELECT * FROM products WHERE active=1 ORDER BY sort_order, id")->fetchAll();
  }
} catch (Throwable $e) {}

$byCat = [];
foreach ($products as $p) {
  $byCat[(int)($p['category_id'] ?? 0)][] = $p;
}
$listUrl = langPath('products');
?>
<section class="prod-list-hero" style="--page-hero-image:url('<?= e($heroImage) ?>')">
  <div class="container">
    <div class="eyebrow" style="opacity:.7;font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;margin-bottom:10px">Mila</div>
    <h1><?= e(t('Ürünler')) ?></h1>
    <p><?= e(t('Kahve, tatlı ve tüm lezzetlerimizi keşfet.')) ?></p>
  </div>
</section>

<?php if ($cats): ?>
<nav class="prod-toolbar menu-tabs" aria-label="<?= e(t('Kategoriler')) ?>">
  <a class="menu-tab <?= $catFilter===0 && $q==='' ? 'active' : '' ?>" href="<?= e($listUrl) ?>"><?= e(t('Tümü')) ?></a>
  <?php foreach ($cats as $c): ?>
    <a class="menu-tab <?= $catFilter===(int)$c['id'] ? 'active' : '' ?>" href="<?= e($listUrl) ?>?cat=<?= (int)$c['id'] ?>">
      <?= e(contentText('categories',(int)$c['id'],'name',$c['name'])) ?>
    </a>
  <?php endforeach; ?>
</nav>
<?php endif; ?>

<section class="section" style="padding-top:12px">
  <div class="container">
    <?php if (!$products): ?>
      <p class="empty-state"><?= e($q || $catFilter ? t('Sonuç bulunamadı.') : t('Henüz ürün eklenmemiş.')) ?></p>
    <?php elseif ($catFilter > 0 || $q !== ''): ?>
      <div class="menu-grid">
        <?php foreach ($products as $p): ?>
          <a class="menu-card" href="<?= e(productUrl($p['slug'])) ?>" data-spa data-spa>
            <div class="menu-card-img">
              <?php if (!empty($p['image'])): ?><img src="<?= e(baseUrl($p['image'])) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php endif; ?>
            </div>
            <div class="menu-card-body">
              <h3><?= e(contentText('products',(int)$p['id'],'name',$p['name'])) ?></h3>
              <p><?= e(mb_strimwidth(strip_tags(contentText('products',(int)$p['id'],'description',$p['description']??'')),0,80,'…')) ?></p>
              <?php if (isset($p['price']) && $p['price']!=='' && $p['price']!==null): ?>
                <div class="menu-price"><?= e(number_format((float)$p['price'],2,',','.')) ?> ₺</div>
              <?php endif; ?>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <?php foreach ($cats as $c):
        $list = $byCat[(int)$c['id']] ?? [];
        if (!$list) continue;
      ?>
        <div id="cat-<?= (int)$c['id'] ?>" style="margin-bottom:48px">
          <h2 style="font-family:var(--display);font-size:clamp(24px,3vw,32px);margin:0 0 20px;color:var(--ink)">
            <?= e(contentText('categories',(int)$c['id'],'name',$c['name'])) ?>
          </h2>
          <div class="menu-grid">
            <?php foreach ($list as $p): ?>
              <a class="menu-card" href="<?= e(productUrl($p['slug'])) ?>" data-spa data-spa>
                <div class="menu-card-img">
                  <?php if (!empty($p['image'])): ?><img src="<?= e(baseUrl($p['image'])) ?>" alt="" loading="lazy"><?php endif; ?>
                </div>
                <div class="menu-card-body">
                  <h3><?= e(contentText('products',(int)$p['id'],'name',$p['name'])) ?></h3>
                  <p><?= e(mb_strimwidth(strip_tags(contentText('products',(int)$p['id'],'description',$p['description']??'')),0,80,'…')) ?></p>
                  <?php if (isset($p['price']) && $p['price']!=='' && $p['price']!==null): ?>
                    <div class="menu-price"><?= e(number_format((float)$p['price'],2,',','.')) ?> ₺</div>
                  <?php endif; ?>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
      <?php
        $uncat = $byCat[0] ?? [];
        if ($uncat):
      ?>
        <div class="menu-grid">
          <?php foreach ($uncat as $p): ?>
            <a class="menu-card" href="<?= e(productUrl($p['slug'])) ?>" data-spa data-spa>
              <div class="menu-card-img"><?php if (!empty($p['image'])): ?><img src="<?= e(baseUrl($p['image'])) ?>" alt="" loading="lazy"><?php endif; ?></div>
              <div class="menu-card-body">
                <h3><?= e(contentText('products',(int)$p['id'],'name',$p['name'])) ?></h3>
                <?php if (isset($p['price']) && $p['price']!==''): ?><div class="menu-price"><?= e(number_format((float)$p['price'],2,',','.')) ?> ₺</div><?php endif; ?>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
