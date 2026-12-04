<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

// Fallbacks if an older config.php was deployed without video helpers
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

try {
    ensureVideosTable();
} catch (Throwable $e) {}

$pageTitle = function_exists('t') ? t('Videolar') : 'Videolar';
$activePage = 'videos';
$videos = [];
try {
    $videos = $pdo->query('SELECT * FROM videos WHERE COALESCE(active,1)=1 ORDER BY sort_order ASC, id DESC')->fetchAll();
} catch (Throwable $e) {
    try {
        $videos = $pdo->query('SELECT * FROM videos ORDER BY id DESC')->fetchAll();
    } catch (Throwable $e2) {
        $videos = [];
    }
}

$metaDescription = $pageTitle . ' — ' . (function_exists('setting') ? setting('description', setting('site_name', 'Mila Patisserie & Cafe')) : 'Mila Cafe');
$metaKeywords = function_exists('seoPageKeywords') ? seoPageKeywords($pageTitle) : $pageTitle;
$canonicalUrl = function_exists('langPath') ? langPath('videos') : '/videolar';

$itemList = [];
foreach ($videos as $i => $vv) {
    $s = trim((string)($vv['slug'] ?? ''));
    if ($s === '') {
        $s = 'video-' . (int)($vv['id'] ?? ($i + 1));
    }
    $name = function_exists('contentText')
        ? contentText('videos', (int)$vv['id'], 'title', (string)($vv['title'] ?? ''))
        : (string)($vv['title'] ?? '');
    $itemList[] = [
        '@type' => 'ListItem',
        'position' => $i + 1,
        'url' => function_exists('absoluteUrl') ? absoluteUrl(videoUrl($s)) : videoUrl($s),
        'name' => $name,
    ];
}
$seoSchema = [
    [
        '@type' => 'CollectionPage',
        'name' => $pageTitle,
        'url' => function_exists('absoluteUrl') ? absoluteUrl($canonicalUrl) : $canonicalUrl,
    ],
    [
        '@type' => 'ItemList',
        'itemListElement' => $itemList,
    ],
];

require_once __DIR__ . '/theme/header.php';
$heroImage = function_exists('siteHeroImageUrl') ? siteHeroImageUrl() : '';
?>
<section class="page-hero"<?= $heroImage !== '' ? ' style="--page-hero-image:url(\'' . e($heroImage) . '\')"' : '' ?>>
  <div class="container">
    <div class="eyebrow">Mila</div>
    <h1><?= e($pageTitle) ?></h1>
  </div>
</section>
<section class="section">
  <div class="container">
    <?php if (!$videos): ?>
      <p class="empty-state"><?= e(function_exists('t') ? t('Henüz video yok.') : 'Henüz video yok.') ?></p>
    <?php else: ?>
      <div class="video-list-grid">
        <?php foreach ($videos as $v):
          $vTitle = function_exists('contentText')
            ? contentText('videos', (int)$v['id'], 'title', (string)($v['title'] ?? ''))
            : (string)($v['title'] ?? '');
          $vDesc = function_exists('contentText')
            ? contentText('videos', (int)$v['id'], 'description', (string)($v['description'] ?? ''))
            : (string)($v['description'] ?? '');
          $vSlug = trim((string)($v['slug'] ?? ''));
          if ($vSlug === '') {
              $vSlug = 'video-' . (int)$v['id'];
          }
          $vUrl = videoUrl($vSlug);
          $thumb = '';
          if (!empty($v['thumbnail'])) {
              $thumb = function_exists('baseUrl') ? baseUrl(ltrim((string)$v['thumbnail'], '/')) : '/' . ltrim((string)$v['thumbnail'], '/');
          } elseif (!empty($v['embed_url']) && preg_match('~(?:embed/|v=|youtu\.be/)([A-Za-z0-9_-]{6,})~', (string)$v['embed_url'], $ym)) {
              $thumb = 'https://img.youtube.com/vi/' . $ym[1] . '/hqdefault.jpg';
          }
          $date = '';
          if (!empty($v['created_at']) && function_exists('formatTurkishDate')) {
              $date = formatTurkishDate((string)$v['created_at']);
          } elseif (!empty($v['created_at'])) {
              $date = date('d.m.Y', strtotime((string)$v['created_at']));
          }
        ?>
          <article class="video-list-card">
            <a class="video-list-thumb" href="<?= e($vUrl) ?>" aria-label="<?= e($vTitle) ?>">
              <?php if ($thumb !== ''): ?>
                <img src="<?= e($thumb) ?>" alt="<?= e($vTitle) ?>" loading="lazy">
              <?php else: ?>
                <div class="video-related-placeholder"><i class="fa-solid fa-play"></i></div>
              <?php endif; ?>
              <span class="video-related-play"><i class="fa-solid fa-play"></i></span>
            </a>
            <div class="video-list-body">
              <h3><a href="<?= e($vUrl) ?>"><?= e($vTitle) ?></a></h3>
              <?php if ($date !== ''): ?>
              <p class="article-meta" style="margin:6px 0 10px">
                <span class="article-meta-item"><i class="fa-regular fa-calendar"></i> <?= e($date) ?></span>
              </p>
              <?php endif; ?>
              <?php if ($vDesc !== ''): ?>
                <p class="video-list-excerpt"><?= e(safeTruncate($vDesc, 150)) ?></p>
              <?php endif; ?>
              <a class="sbx-btn sbx-btn-dark" href="<?= e($vUrl) ?>"><?= e(function_exists('t') ? t('İzle') : 'İzle') ?></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
