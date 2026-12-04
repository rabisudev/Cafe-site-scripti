<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');

$base = siteOrigin();
$now = date('c');

$urls = [];
$add = static function (string $loc, string $priority = '0.7', string $freq = 'weekly', ?string $lastmod = null) use (&$urls, $base, $now): void {
    $urls[] = [
        'loc' => $loc,
        'priority' => $priority,
        'freq' => $freq,
        'lastmod' => $lastmod ?: $now,
    ];
};

// Static pages – both language variants
$static = [
    ['/', '1.0', 'daily'],
    [langPath('menu', 'tr'), '0.95', 'daily'],
    [langPath('menu', 'en'), '0.9', 'daily'],
    [langPath('products', 'tr'), '0.9', 'daily'],
    [langPath('products', 'en'), '0.85', 'daily'],
    [langPath('about', 'tr'), '0.8', 'monthly'],
    [langPath('about', 'en'), '0.75', 'monthly'],
    [langPath('blogs', 'tr'), '0.85', 'daily'],
    [langPath('blogs', 'en'), '0.8', 'daily'],
    [langPath('gallery', 'tr'), '0.7', 'weekly'],
    [langPath('gallery', 'en'), '0.65', 'weekly'],
    [langPath('career', 'tr'), '0.6', 'monthly'],
    [langPath('career', 'en'), '0.55', 'monthly'],
    [langPath('contact', 'tr'), '0.85', 'monthly'],
    [langPath('contact', 'en'), '0.8', 'monthly'],
    [langPath('delivery', 'tr'), '0.8', 'weekly'],
    [langPath('delivery', 'en'), '0.75', 'weekly'],
    [langPath('terms', 'tr'), '0.3', 'yearly'],
    [langPath('terms', 'en'), '0.3', 'yearly'],
    [langPath('privacy', 'tr'), '0.3', 'yearly'],
    [langPath('privacy', 'en'), '0.3', 'yearly'],
    [langPath('videos', 'tr'), '0.75', 'weekly'],
    [langPath('videos', 'en'), '0.7', 'weekly'],
];
foreach ($static as [$path, $pri, $freq]) {
    $add(absoluteUrl($path), $pri, $freq);
}

try {
    foreach ($pdo->query("SELECT slug, COALESCE(updated_at, created_at) AS lm FROM products WHERE active=1") as $r) {
        $lm = !empty($r['lm']) ? date('c', strtotime((string)$r['lm'])) : $now;
        $add(absoluteUrl('/urun/' . $r['slug']), '0.8', 'weekly', $lm);
        $add(absoluteUrl('/product/' . $r['slug']), '0.75', 'weekly', $lm);
    }
} catch (Throwable $e) {}

try {
    foreach ($pdo->query("SELECT slug, created_at AS lm FROM blogs WHERE active=1") as $r) {
        $lm = !empty($r['lm']) ? date('c', strtotime((string)$r['lm'])) : $now;
        $add(absoluteUrl('/blog/' . $r['slug']), '0.75', 'weekly', $lm);
    }
} catch (Throwable $e) {}

try {
    foreach ($pdo->query("SELECT slug FROM blog_categories") as $r) {
        $add(absoluteUrl('/blog/kategori/' . $r['slug']), '0.55', 'weekly');
        $add(absoluteUrl('/blogs/category/' . $r['slug']), '0.5', 'weekly');
    }
} catch (Throwable $e) {}

try {
    ensureAdminsSchema();
    foreach ($pdo->query("SELECT username FROM admins WHERE active=1") as $r) {
        $u = rawurlencode((string)$r['username']);
        $add(absoluteUrl('/yazar/' . $u), '0.55', 'weekly');
        $add(absoluteUrl('/author/' . $u), '0.5', 'weekly');
    }
} catch (Throwable $e) {}

try {
    ensureVideosTable();
    foreach ($pdo->query("SELECT slug, id, COALESCE(updated_at, created_at) AS lm FROM videos WHERE active=1") as $r) {
        $lm = !empty($r['lm']) ? date('c', strtotime((string)$r['lm'])) : $now;
        $slug = trim((string)($r['slug'] ?? ''));
        if ($slug === '') {
            $slug = 'video-' . (int)$r['id'];
        }
        $add(absoluteUrl('/video/' . $slug), '0.7', 'weekly', $lm);
    }
} catch (Throwable $e) {}

try {
    foreach ($pdo->query("SELECT slug, COALESCE(updated_at, created_at) AS lm FROM pages WHERE active=1") as $r) {
        $lm = !empty($r['lm']) ? date('c', strtotime((string)$r['lm'])) : $now;
        $add(absoluteUrl('/sayfa/' . $r['slug']), '0.5', 'monthly', $lm);
    }
} catch (Throwable $e) {}

// Dedupe by loc
$seen = [];
$unique = [];
foreach ($urls as $u) {
    if (isset($seen[$u['loc']])) continue;
    $seen[$u['loc']] = true;
    $unique[] = $u;
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach ($unique as $u): ?>
  <url>
    <loc><?= htmlspecialchars($u['loc'], ENT_XML1) ?></loc>
    <lastmod><?= htmlspecialchars($u['lastmod'], ENT_XML1) ?></lastmod>
    <changefreq><?= htmlspecialchars($u['freq'], ENT_XML1) ?></changefreq>
    <priority><?= htmlspecialchars($u['priority'], ENT_XML1) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
