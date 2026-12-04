<?php
require_once __DIR__ . '/config.php';
$slug = trim((string)($_GET['slug'] ?? ''));
$categorySlug = trim((string)($_GET['category'] ?? ''));
if ($categorySlug !== '') {
  $st = $pdo->prepare("SELECT b.* FROM blogs b INNER JOIN blog_categories c ON c.id=b.category_id WHERE (b.slug=? OR b.id=?) AND c.slug=? AND b.active=1 LIMIT 1");
  $st->execute([$slug, ctype_digit($slug) ? (int)$slug : 0, $categorySlug]);
} else {
  $st = $pdo->prepare("SELECT * FROM blogs WHERE (slug=? OR id=?) AND active=1 LIMIT 1");
  $st->execute([$slug, ctype_digit($slug) ? (int)$slug : 0]);
}
$b = $st->fetch();
if (!$b) {
  http_response_code(404);
  require __DIR__ . '/404.php';
  exit;
}

$title = contentText('blogs', (int)$b['id'], 'title', $b['title'] ?? '');
$body  = contentText('blogs', (int)$b['id'], 'content', $b['content'] ?? '');
// Soft-sanitize: remove scripts, fix empty
$body = preg_replace('#<script\b[^>]*>.*?</script>#is', '', (string)$body);
$body = preg_replace('#<style\b[^>]*>.*?</style>#is', '', $body);

$pageTitle = $title;
$activePage = 'blog';
$metaDescription = mb_strimwidth(strip_tags($body), 0, 160, '');
require_once __DIR__ . '/theme/header.php';
?>
<section class="article-page">
  <div class="article-wrap">
    <?php if (!empty($b['image'])): ?>
      <img src="<?= e(baseUrl($b['image'])) ?>" alt="<?= e($title) ?>"
           style="width:100%;max-height:420px;object-fit:cover;border-radius:16px;margin-bottom:28px">
    <?php endif; ?>

    <h1><?= e($title) ?></h1>
    <?php
      $catName = '';
      try {
        if (!empty($b['category_id'])) {
          $cst = $pdo->prepare("SELECT id, name FROM blog_categories WHERE id=? LIMIT 1");
          $cst->execute([(int)$b['category_id']]);
          $crow = $cst->fetch();
          if ($crow) {
            $catName = contentText('blog_categories', (int)$crow['id'], 'name', $crow['name'] ?? '');
          }
        }
      } catch (Throwable $e) {}
      $author = getBlogAuthor($b);
      $authorName = adminDisplayName($author);
      $authorHref = $author ? authorUrl($author['username']) : '';
    ?>
    <div class="article-meta">
      <span class="article-meta-item"><i class="fa-regular fa-calendar"></i> <?= e(formatTurkishDate($b['created_at'] ?? null)) ?></span>
      <?php if ($catName !== ''): ?>
        <span class="article-meta-sep">/</span>
        <span class="article-meta-item"><i class="fa-solid fa-folder-open"></i> <?= e($catName) ?></span>
      <?php endif; ?>
      <?php if ($authorName !== ''): ?>
        <span class="article-meta-sep">/</span>
        <span class="article-meta-item">
          <i class="fa-regular fa-user"></i>
          <?php if ($authorHref !== ''): ?>
            <a href="<?= e($authorHref) ?>" data-spa style="color:inherit;text-decoration:underline"><?= e($authorName) ?></a>
          <?php else: ?>
            <?= e($authorName) ?>
          <?php endif; ?>
        </span>
      <?php endif; ?>
    </div>

    <div class="article-body">
      <?php
        // If content is plain text (no tags), convert newlines to paragraphs
        if ($body !== '' && strip_tags($body) === $body) {
          echo nl2br(e($body));
        } else {
          // Allow basic HTML from admin but force images constrained via CSS
          echo $body;
        }
      ?>
    </div>

    <?php
      $shareUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '');
      $shareTitle = $title ?? '';
    ?>
    <div class="article-share">
      <span><?= e(t('Paylaş')) ?>:</span>
      <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e(urlencode($shareUrl)) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
      <a href="https://x.com/intent/tweet?url=<?= e(urlencode($shareUrl)) ?>&text=<?= e(urlencode($shareTitle)) ?>" target="_blank" rel="noopener noreferrer" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
      <a href="https://wa.me/?text=<?= e(urlencode($shareTitle . ' ' . $shareUrl)) ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
      <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= e(urlencode($shareUrl)) ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
    </div>

    <div class="article-cta">
      <a class="sbx-btn sbx-btn-dark desktop-only" href="<?= e(langPath('blogs')) ?>" data-spa><?= e(t('Tüm yazılar')) ?></a>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
