<?php
require_once __DIR__ . '/config.php';
ensureAdminsSchema();

$username = trim((string)($_GET['username'] ?? ''));
$author = $username !== '' ? getAdminByUsername($username) : null;
if (!$author) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$displayName = adminDisplayName($author);
$pageTitle = $displayName;
$activePage = 'blog';
$metaDescription = trim((string)($author['bio'] ?? ''));
if ($metaDescription === '') {
    $metaDescription = $displayName . ' – ' . setting('site_name', 'Mila') . ' yazarı';
}
$metaDescription = mb_strimwidth(strip_tags($metaDescription), 0, 160, '…');

$st = $pdo->prepare("SELECT b.*, c.slug AS category_slug, c.name AS category_name
  FROM blogs b
  LEFT JOIN blog_categories c ON c.id = b.category_id
  WHERE b.author_id = ? AND b.active = 1
  ORDER BY b.created_at DESC, b.id DESC");
$st->execute([(int)$author['id']]);
$blogs = $st->fetchAll();

// JSON-LD Person
$personLd = [
    '@type' => 'Person',
    'name' => $displayName,
    'url' => absoluteUrl(authorUrl($author['username'])),
];
if (!empty($author['avatar'])) {
    $personLd['image'] = absoluteUrl('/' . ltrim($author['avatar'], '/'));
}
if (!empty($author['bio'])) {
    $personLd['description'] = strip_tags((string)$author['bio']);
}

require_once __DIR__ . '/theme/header.php';
?>
<section class="author-page" style="padding:48px 0 64px">
  <div class="container" style="max-width:900px">
    <div class="author-header" style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap;margin-bottom:36px">
      <div class="author-avatar">
        <?php if (!empty($author['avatar'])): ?>
          <img src="<?= e(baseUrl($author['avatar'])) ?>" alt="<?= e($displayName) ?>"
               width="120" height="120"
               style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid #e8e0d8">
        <?php else: ?>
          <div style="width:120px;height:120px;border-radius:50%;background:#e8e0d8;display:flex;align-items:center;justify-content:center;font-size:42px;color:#8a7a6a;font-weight:600">
            <?= e(mb_substr($displayName, 0, 1)) ?>
          </div>
        <?php endif; ?>
      </div>
      <div style="flex:1;min-width:220px">
        <p style="margin:0 0 6px;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:#8a7a6a"><?= e(t('Yazar')) ?></p>
        <h1 style="margin:0 0 10px;font-size:clamp(1.6rem,3vw,2.2rem)"><?= e($displayName) ?></h1>
        <?php if (!empty($author['bio'])): ?>
          <p style="margin:0;line-height:1.65;color:#444"><?= nl2br(e($author['bio'])) ?></p>
        <?php endif; ?>
        <p style="margin:12px 0 0;font-size:14px;color:#888">
          <?= (int)count($blogs) ?> <?= e(t('yazı')) ?>
        </p>
      </div>
    </div>

    <h2 style="font-size:1.25rem;margin:0 0 20px"><?= e(t('Yazılar')) ?></h2>

    <?php if (!$blogs): ?>
      <p class="empty-state"><?= e(t('Henüz yazı yok.')) ?></p>
    <?php else: ?>
      <div class="news-grid">
        <?php foreach ($blogs as $b):
          $title = contentText('blogs', (int)$b['id'], 'title', $b['title'] ?? '');
          $excerpt = contentText('blogs', (int)$b['id'], 'excerpt', $b['excerpt'] ?? '');
          if ($excerpt === '' && !empty($b['content'])) {
            $excerpt = mb_strimwidth(strip_tags($b['content']), 0, 120, '…');
          }
          $href = blogPostUrl((string)($b['slug'] ?? $b['id']), (string)($b['category_slug'] ?? ''));
        ?>
          <article class="news-card news-card-with-image">
            <?php if (!empty($b['image'])): ?>
              <a href="<?= e($href) ?>" data-spa class="news-card-image">
                <img src="<?= e(baseUrl($b['image'])) ?>" alt="<?= e($title) ?>" loading="lazy" decoding="async">
              </a>
            <?php endif; ?>
            <div class="news-card-body">
              <h3><a href="<?= e($href) ?>" data-spa><?= e($title) ?></a></h3>
              <div class="news-card-meta"><?= e(formatTurkishDate($b['created_at'] ?? null)) ?></div>
              <?php if ($excerpt): ?><p><?= e(mb_strimwidth(strip_tags($excerpt), 0, 140, '…')) ?></p><?php endif; ?>
              <a class="sbx-btn sbx-btn-outline" href="<?= e($href) ?>" data-spa><?= e(t('Yazıya git')) ?> <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($blogs): ?>
    <div style="margin-top:32px;text-align:center">
      <a class="sbx-btn sbx-btn-dark" href="<?= e(blogListUrl()) ?>" data-spa><?= e(t('Tüm yazılar')) ?></a>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php
// Inject Person JSON-LD via footer-friendly global if available
if (!isset($extraJsonLd)) $extraJsonLd = [];
$extraJsonLd[] = $personLd;
require_once __DIR__ . '/theme/footer.php';
