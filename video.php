<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (!function_exists('ensureVideosTable')) {
    function ensureVideosTable(): void {
        global $pdo;
        static $done = false;
        if ($done || !isset($pdo)) return;
        $done = true;
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS videos (
              id INT AUTO_INCREMENT PRIMARY KEY,
              title VARCHAR(255) NOT NULL DEFAULT '',
              slug VARCHAR(180) DEFAULT NULL,
              description TEXT,
              embed_url VARCHAR(500) DEFAULT NULL,
              thumbnail VARCHAR(255) DEFAULT NULL,
              active TINYINT(1) NOT NULL DEFAULT 1,
              sort_order INT NOT NULL DEFAULT 0,
              created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (Throwable $e) {}
        try {
            $cols = [];
            foreach ($pdo->query('SHOW COLUMNS FROM videos') as $c) {
                $cols[strtolower((string)$c['Field'])] = true;
            }
            $alters = [
                'slug' => "ALTER TABLE videos ADD COLUMN slug VARCHAR(180) DEFAULT NULL",
                'description' => "ALTER TABLE videos ADD COLUMN description TEXT NULL",
                'thumbnail' => "ALTER TABLE videos ADD COLUMN thumbnail VARCHAR(255) DEFAULT NULL",
                'active' => "ALTER TABLE videos ADD COLUMN active TINYINT(1) NOT NULL DEFAULT 1",
                'sort_order' => "ALTER TABLE videos ADD COLUMN sort_order INT NOT NULL DEFAULT 0",
                'created_at' => "ALTER TABLE videos ADD COLUMN created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at' => "ALTER TABLE videos ADD COLUMN updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ];
            foreach ($alters as $col => $sql) {
                if (!isset($cols[$col])) {
                    try { $pdo->exec($sql); } catch (Throwable $e) {}
                }
            }
        } catch (Throwable $e) {}
    }
}
if (!function_exists('videoUrl')) {
    function videoUrl(string $slugOrId, ?string $lang = null): string {
        $key = trim($slugOrId, '/');
        if ($key === '') {
            return function_exists('langPath') ? langPath('videos', $lang) : '/videolar';
        }
        return '/video/' . rawurlencode($key);
    }
}
if (!function_exists('safeTruncate')) {
    function safeTruncate(string $text, int $max = 160, string $suffix = '…'): string {
        $text = trim(strip_tags($text));
        if ($text === '') return '';
        if (function_exists('mb_strimwidth')) {
            return mb_strimwidth($text, 0, $max, $suffix, 'UTF-8');
        }
        if (strlen($text) <= $max) return $text;
        return substr($text, 0, max(0, $max - 3)) . $suffix;
    }
}

try { ensureVideosTable(); } catch (Throwable $e) {}

$slug = trim((string)($_GET['slug'] ?? ''));
$id = (int)($_GET['id'] ?? 0);

$v = null;
try {
    if ($slug !== '') {
        try {
            $st = $pdo->prepare('SELECT * FROM videos WHERE slug = ? LIMIT 1');
            $st->execute([$slug]);
            $v = $st->fetch();
        } catch (Throwable $e) {
            $v = null;
        }
    }
    if (!$v && $id > 0) {
        $st = $pdo->prepare('SELECT * FROM videos WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $v = $st->fetch();
    }
} catch (Throwable $e) {
    $v = null;
}

// Inactive → 404
if ($v && isset($v['active']) && (int)$v['active'] === 0) {
    $v = null;
}

if (!$v) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$vSlug = trim((string)($v['slug'] ?? ''));
if ($vSlug === '') {
    if (function_exists('slugify')) {
        $vSlug = slugify((string)($v['title'] ?? '')) ?: ('video-' . (int)$v['id']);
    } else {
        $vSlug = 'video-' . (int)$v['id'];
    }
    try {
        $pdo->prepare('UPDATE videos SET slug = ? WHERE id = ?')->execute([$vSlug, (int)$v['id']]);
    } catch (Throwable $e) {}
}

$prettyPath = '/video/' . $vSlug;
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
if (($slug === '' && $id > 0) || preg_match('~^/video\.php~i', $requestPath)) {
    if (!headers_sent()) {
        header('Location: ' . $prettyPath, true, 301);
        exit;
    }
}

$title = function_exists('contentText')
    ? contentText('videos', (int)$v['id'], 'title', (string)($v['title'] ?? ''))
    : (string)($v['title'] ?? '');
$desc = function_exists('contentText')
    ? contentText('videos', (int)$v['id'], 'description', (string)($v['description'] ?? ''))
    : (string)($v['description'] ?? '');
$pageTitle = $title !== '' ? $title : (function_exists('t') ? t('Video') : 'Video');
$activePage = 'videos';
$plainDesc = $desc !== '' ? safeTruncate($desc, 160) : $pageTitle;
$metaDescription = $plainDesc;
$metaKeywords = function_exists('seoPageKeywords') ? seoPageKeywords($title) : $title;
$canonicalUrl = $prettyPath;
$ogType = 'video.other';

$ogImage = '';
if (!empty($v['thumbnail'])) {
    $ogImage = ltrim((string)$v['thumbnail'], '/');
} elseif (!empty($v['embed_url']) && preg_match('~(?:embed/|v=|youtu\.be/)([A-Za-z0-9_-]{6,})~', (string)$v['embed_url'], $ym)) {
    $ogImage = 'https://img.youtube.com/vi/' . $ym[1] . '/maxresdefault.jpg';
}
$shareUrl = function_exists('absoluteUrl') ? absoluteUrl($prettyPath) : $prettyPath;

$uploadDate = !empty($v['created_at']) ? date('c', strtotime((string)$v['created_at'])) : date('c');
$embedUrl = (string)($v['embed_url'] ?? '');
$thumbAbs = '';
if ($ogImage !== '') {
    $thumbAbs = preg_match('~^https?://~i', $ogImage)
        ? $ogImage
        : (function_exists('absoluteUrl') ? absoluteUrl($ogImage) : $ogImage);
}

$seoSchema = [
    array_filter([
        '@type' => 'VideoObject',
        'name' => $title,
        'description' => $plainDesc,
        'thumbnailUrl' => $thumbAbs !== '' ? [$thumbAbs] : null,
        'uploadDate' => $uploadDate,
        'embedUrl' => $embedUrl !== '' ? $embedUrl : null,
        'contentUrl' => $shareUrl,
        'url' => $shareUrl,
        'inLanguage' => (function_exists('siteLang') && siteLang() === 'en') ? 'en' : 'tr',
    ], static fn($x) => $x !== null && $x !== ''),
    [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => function_exists('t') ? t('Ana Sayfa') : 'Ana Sayfa',
                'item' => function_exists('absoluteUrl') ? absoluteUrl('/') : '/',
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => function_exists('t') ? t('Videolar') : 'Videolar',
                'item' => function_exists('absoluteUrl')
                    ? absoluteUrl(function_exists('langPath') ? langPath('videos') : '/videolar')
                    : '/videolar',
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $title,
                'item' => $shareUrl,
            ],
        ],
    ],
];

$related = [];
try {
    $stR = $pdo->prepare('SELECT * FROM videos WHERE id <> ? AND COALESCE(active,1)=1 ORDER BY sort_order ASC, id DESC LIMIT 4');
    $stR->execute([(int)$v['id']]);
    $related = $stR->fetchAll();
} catch (Throwable $e) {
    try {
        $stR = $pdo->prepare('SELECT * FROM videos WHERE id <> ? ORDER BY id DESC LIMIT 4');
        $stR->execute([(int)$v['id']]);
        $related = $stR->fetchAll();
    } catch (Throwable $e2) {
        $related = [];
    }
}

require_once __DIR__ . '/theme/header.php';
?>
<section class="article-page video-detail-page">
  <div class="article-wrap video-detail-wrap">
    <nav class="video-breadcrumb" aria-label="breadcrumb">
      <a href="<?= e(function_exists('langPath') ? langPath('home') : '/') ?>"><?= e(function_exists('t') ? t('Ana Sayfa') : 'Ana Sayfa') ?></a>
      <span aria-hidden="true">/</span>
      <a href="<?= e(function_exists('langPath') ? langPath('videos') : '/videolar') ?>"><?= e(function_exists('t') ? t('Videolar') : 'Videolar') ?></a>
      <span aria-hidden="true">/</span>
      <span><?= e($title) ?></span>
    </nav>

    <h1><?= e($title) ?></h1>

    <div class="article-meta">
      <span class="article-meta-item"><i class="fa-regular fa-calendar"></i>
        <?= e(function_exists('formatTurkishDate') ? formatTurkishDate($v['created_at'] ?? null) : (!empty($v['created_at']) ? date('d.m.Y', strtotime((string)$v['created_at'])) : '')) ?>
      </span>
      <span class="article-meta-sep">/</span>
      <span class="article-meta-item"><i class="fa-solid fa-video"></i> <?= e(function_exists('t') ? t('Video') : 'Video') ?></span>
    </div>

    <?php if ($embedUrl !== ''): ?>
      <div class="video-player">
        <iframe
          src="<?= e($embedUrl) ?>"
          title="<?= e($title) ?>"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          allowfullscreen
          loading="lazy"
          referrerpolicy="strict-origin-when-cross-origin"></iframe>
      </div>
    <?php elseif (!empty($v['thumbnail'])): ?>
      <div class="video-player video-player--poster">
        <img src="<?= e(function_exists('baseUrl') ? baseUrl(ltrim((string)$v['thumbnail'], '/')) : '/' . ltrim((string)$v['thumbnail'], '/')) ?>" alt="<?= e($title) ?>">
      </div>
    <?php endif; ?>

    <?php if ($desc !== ''): ?>
      <div class="article-body video-detail-body">
        <?php
          if (strip_tags($desc) === $desc) {
              echo '<p>' . nl2br(e($desc)) . '</p>';
          } else {
              echo $desc;
          }
        ?>
      </div>
    <?php endif; ?>

    <div class="article-share">
      <span><?= e(function_exists('t') ? t('Paylaş') : 'Paylaş') ?>:</span>
      <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e(urlencode($shareUrl)) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
      <a href="https://x.com/intent/tweet?url=<?= e(urlencode($shareUrl)) ?>&text=<?= e(urlencode($title)) ?>" target="_blank" rel="noopener noreferrer" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
      <a href="https://wa.me/?text=<?= e(urlencode($title . ' ' . $shareUrl)) ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
      <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= e(urlencode($shareUrl)) ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
    </div>

    <?php if ($related): ?>
      <div class="video-related">
        <h2><?= e(function_exists('t') ? t('Diğer videolar') : 'Diğer videolar') ?></h2>
        <div class="video-related-grid">
          <?php foreach ($related as $r):
            $rTitle = function_exists('contentText')
              ? contentText('videos', (int)$r['id'], 'title', (string)($r['title'] ?? ''))
              : (string)($r['title'] ?? '');
            $rSlug = trim((string)($r['slug'] ?? ''));
            if ($rSlug === '') {
                $rSlug = 'video-' . (int)$r['id'];
            }
            $rUrl = videoUrl($rSlug);
          ?>
            <a class="video-related-card" href="<?= e($rUrl) ?>">
              <div class="video-related-thumb">
                <?php if (!empty($r['thumbnail'])): ?>
                  <img src="<?= e(function_exists('baseUrl') ? baseUrl(ltrim((string)$r['thumbnail'], '/')) : '/' . ltrim((string)$r['thumbnail'], '/')) ?>" alt="<?= e($rTitle) ?>" loading="lazy">
                <?php elseif (!empty($r['embed_url']) && preg_match('~(?:embed/|v=|youtu\.be/)([A-Za-z0-9_-]{6,})~', (string)$r['embed_url'], $ym)): ?>
                  <img src="https://img.youtube.com/vi/<?= e($ym[1]) ?>/hqdefault.jpg" alt="<?= e($rTitle) ?>" loading="lazy">
                <?php else: ?>
                  <div class="video-related-placeholder"><i class="fa-solid fa-play"></i></div>
                <?php endif; ?>
                <span class="video-related-play"><i class="fa-solid fa-play"></i></span>
              </div>
              <div class="video-related-info">
                <strong><?= e($rTitle) ?></strong>
                <span><?= e(function_exists('formatTurkishDate') ? formatTurkishDate($r['created_at'] ?? null) : '') ?></span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="article-cta">
      <a class="sbx-btn sbx-btn-dark" href="<?= e(function_exists('langPath') ? langPath('videos') : '/videolar') ?>"><?= e(function_exists('t') ? t('Tüm videolar') : 'Tüm videolar') ?></a>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
