<?php
require_once __DIR__ . '/config.php';
$pageTitle = t('Blog');
$activePage = 'blog';
$metaDescription = setting('site_name', 'Mila') . ' — ' . t('Blog');
require_once __DIR__ . '/theme/header.php';
$heroImage = siteHeroImageUrl();

$blogs = [];
$categorySlug = trim((string)($_GET['category'] ?? ''));
$blogCats = [];
try {
  $blogCats = $pdo->query("SELECT * FROM blog_categories ORDER BY sort_order, id")->fetchAll();
} catch (Throwable $e) {}

try {
  if ($categorySlug !== '') {
    $st = $pdo->prepare("SELECT b.* FROM blogs b INNER JOIN blog_categories c ON c.id=b.category_id WHERE b.active=1 AND c.slug=? ORDER BY b.created_at DESC,b.id DESC");
    $st->execute([$categorySlug]);
    $blogs = $st->fetchAll();
  } else {
    $blogs = $pdo->query("SELECT * FROM blogs WHERE active=1 ORDER BY created_at DESC,id DESC")->fetchAll();
  }
} catch (Throwable $e) {}
?>
<section class="news-hero" style="--page-hero-image:url('<?= e($heroImage) ?>')">
  <div class="container news-hero-grid">
    <div>
      <div style="font-size:13px;font-weight:700;opacity:.75;letter-spacing:.04em">Mila</div>
      <h1><?= e(t('Blog')) ?></h1>
      <p><?= e(t('Haberler, tarifler ve hikayelerimizi burada paylaşıyoruz.')) ?></p>
    </div>
    <div class="news-hero-art" aria-hidden="true"><i class="fa-solid fa-newspaper"></i></div>
  </div>
</section>

<?php if ($blogCats): ?>
<div class="cat-scroll-wrap">
  <button type="button" class="cat-scroll-btn cat-scroll-prev" aria-label="<?= e(t('Önceki')) ?>"><i class="fa-solid fa-chevron-left"></i></button>
  <nav class="menu-category-nav" aria-label="<?= e(t('Blog kategorileri')) ?>">
    <a class="menu-category-tile <?= $categorySlug === '' ? 'active' : '' ?>" href="<?= e(blogListUrl()) ?>" data-spa>
      <span class="menu-category-tile-img"><span class="menu-category-icon">✦</span></span>
      <span class="menu-category-tile-label"><?= e(t('Tümü')) ?></span>
    </a>
    <?php foreach ($blogCats as $c):
      $cSlug = (string)($c['slug'] ?? '');
      if ($cSlug === '') continue;
    ?>
      <a class="menu-category-tile <?= $categorySlug === $cSlug ? 'active' : '' ?>" href="<?= e(blogCategoryUrl($cSlug)) ?>" data-spa>
        <span class="menu-category-tile-img"><span class="menu-category-icon">✦</span></span>
        <span class="menu-category-tile-label"><?= e(contentText('blog_categories', (int)$c['id'], 'name', $c['name'])) ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
  <button type="button" class="cat-scroll-btn cat-scroll-next" aria-label="<?= e(t('Sonraki')) ?>"><i class="fa-solid fa-chevron-right"></i></button>
</div>
<?php endif; ?>

<section class="news-section">
  <div class="container">
    <h2><?= e($categorySlug !== '' ? t('Kategori Yazıları') : t('Son Yazılar')) ?></h2>
    <p class="news-lead"><?= e(t('Mila dünyasından güncel içerikler.')) ?></p>

    <?php if (!$blogs): ?>
      <p class="empty-state"><?= e($categorySlug !== '' ? t('Bu kategoride yazı yok.') : t('Henüz yazı yok.')) ?></p>
    <?php else: ?>
      <div class="news-grid">
        <?php foreach ($blogs as $b):
          $title = contentText('blogs', (int)$b['id'], 'title', $b['title'] ?? '');
          $excerpt = contentText('blogs', (int)$b['id'], 'excerpt', $b['excerpt'] ?? '');
          if ($excerpt === '' && !empty($b['content'])) {
            $excerpt = mb_strimwidth(strip_tags($b['content']), 0, 120, '…');
          }
          $categorySlugForUrl = '';
          try {
            if (!empty($b['category_id'])) {
              $catSt = $pdo->prepare("SELECT slug FROM blog_categories WHERE id=? LIMIT 1");
              $catSt->execute([(int)$b['category_id']]);
              $categorySlugForUrl = (string)($catSt->fetchColumn() ?: '');
            }
          } catch (Throwable $e) {}
          $href = blogPostUrl((string)($b['slug'] ?? $b['id']), $categorySlugForUrl);
        ?>
          <article class="news-card news-card-with-image">
            <?php if (!empty($b['image'])): ?>
              <a href="<?= e($href) ?>" data-spa class="news-card-image">
                <img src="<?= e(baseUrl($b['image'])) ?>" alt="<?= e($title) ?>" loading="lazy" decoding="async">
              </a>
            <?php endif; ?>
            <div class="news-card-body">
              <h3><a href="<?= e($href) ?>" data-spa><?= e($title) ?></a></h3>
              <div class="news-card-meta">
                <?= e(formatTurkishDate($b['created_at'] ?? null)) ?>
                <?php
                  $author = function_exists('getBlogAuthor') ? getBlogAuthor($b) : null;
                  $authorName = function_exists('adminDisplayName') ? adminDisplayName($author) : '';
                  if ($authorName !== ''):
                    $authorHref = authorUrl($author['username'] ?? '');
                ?>
                  <span class="news-card-meta-sep"> · </span>
                  <a href="<?= e($authorHref) ?>" data-spa class="news-card-author"><?= e($authorName) ?></a>
                <?php endif; ?>
              </div>
              <?php if ($excerpt): ?><p><?= e(mb_strimwidth(strip_tags($excerpt), 0, 140, '…')) ?></p><?php endif; ?>
              <a class="sbx-btn sbx-btn-outline" href="<?= e($href) ?>" data-spa><?= e(t('Yazıya git')) ?> <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
