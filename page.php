<?php
require_once __DIR__ . '/config.php';
$slug = trim((string)($_GET['slug'] ?? ''));
$st = $pdo->prepare('SELECT * FROM pages WHERE slug=? AND active=1 LIMIT 1');
$st->execute([$slug]);
$p = $st->fetch();
if (!$p) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
$pageTitle = contentText('pages',(int)$p['id'],'title',$p['title']);
$activePage = 'page';
$metaDescription = contentText('pages',(int)$p['id'],'meta_description',$p['meta_description'] ?: setting('description'));
require __DIR__ . '/theme/header.php';
$heroImage = siteHeroImageUrl();
?>
<section class="page-hero" style="--page-hero-image:url('<?= e($heroImage) ?>')">
  <div class="container">
    <div class="eyebrow">Mila</div>
    <h1><?= e(contentText('pages',(int)$p['id'],'title',$p['title'])) ?></h1>
  </div>
</section>
<section class="section">
  <div class="container page-content">
    <div class="rich-content">
      <?= contentText('pages',(int)$p['id'],'content',$p['content']) /* HTML allowed from admin */ ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/theme/footer.php'; ?>
