<?php
declare(strict_types=1);
session_start();

/* Multi-language site interface.
   Admin panel always runs in Turkish and never shows a language switcher.
   Supported: Turkish (original) + English (full) + FR/DE/ES/AR/RU/ZH/JA/KO/PT/IT/NL/PL (UI)
   Other languages fall back to English for interface text. */
$__reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$__isAdmin = (bool)preg_match('~^/admin(?:/|$)~', $__reqPath);

/** All supported language codes and metadata (native name + flag). */
function languageCatalog(): array {
    static $catalog = null;
    if ($catalog !== null) return $catalog;
    $catalog = [
        'tr' => ['native' => 'Türkçe', 'name' => 'Turkish', 'flag' => '🇹🇷', 'dir' => 'ltr'],
        'en' => ['native' => 'English', 'name' => 'English', 'flag' => '🇬🇧', 'dir' => 'ltr'],
        'fr' => ['native' => 'Français', 'name' => 'French', 'flag' => '🇫🇷', 'dir' => 'ltr'],
        'de' => ['native' => 'Deutsch', 'name' => 'German', 'flag' => '🇩🇪', 'dir' => 'ltr'],
        'es' => ['native' => 'Español', 'name' => 'Spanish', 'flag' => '🇪🇸', 'dir' => 'ltr'],
        'ar' => ['native' => 'العربية', 'name' => 'Arabic', 'flag' => '🇸🇦', 'dir' => 'rtl'],
        'ru' => ['native' => 'Русский', 'name' => 'Russian', 'flag' => '🇷🇺', 'dir' => 'ltr'],
        'zh' => ['native' => '中文', 'name' => 'Chinese', 'flag' => '🇨🇳', 'dir' => 'ltr'],
        'ja' => ['native' => '日本語', 'name' => 'Japanese', 'flag' => '🇯🇵', 'dir' => 'ltr'],
        'ko' => ['native' => '한국어', 'name' => 'Korean', 'flag' => '🇰🇷', 'dir' => 'ltr'],
        'pt' => ['native' => 'Português', 'name' => 'Portuguese', 'flag' => '🇵🇹', 'dir' => 'ltr'],
        'it' => ['native' => 'Italiano', 'name' => 'Italian', 'flag' => '🇮🇹', 'dir' => 'ltr'],
        'nl' => ['native' => 'Nederlands', 'name' => 'Dutch', 'flag' => '🇳🇱', 'dir' => 'ltr'],
        'pl' => ['native' => 'Polski', 'name' => 'Polish', 'flag' => '🇵🇱', 'dir' => 'ltr'],
        'hi' => ['native' => 'हिन्दी', 'name' => 'Hindi', 'flag' => '🇮🇳', 'dir' => 'ltr'],
        'id' => ['native' => 'Bahasa Indonesia', 'name' => 'Indonesian', 'flag' => '🇮🇩', 'dir' => 'ltr'],
        'vi' => ['native' => 'Tiếng Việt', 'name' => 'Vietnamese', 'flag' => '🇻🇳', 'dir' => 'ltr'],
        'th' => ['native' => 'ไทย', 'name' => 'Thai', 'flag' => '🇹🇭', 'dir' => 'ltr'],
        'uk' => ['native' => 'Українська', 'name' => 'Ukrainian', 'flag' => '🇺🇦', 'dir' => 'ltr'],
        'ro' => ['native' => 'Română', 'name' => 'Romanian', 'flag' => '🇷🇴', 'dir' => 'ltr'],
        'cs' => ['native' => 'Čeština', 'name' => 'Czech', 'flag' => '🇨🇿', 'dir' => 'ltr'],
        'sv' => ['native' => 'Svenska', 'name' => 'Swedish', 'flag' => '🇸🇪', 'dir' => 'ltr'],
        'hu' => ['native' => 'Magyar', 'name' => 'Hungarian', 'flag' => '🇭🇺', 'dir' => 'ltr'],
        'el' => ['native' => 'Ελληνικά', 'name' => 'Greek', 'flag' => '🇬🇷', 'dir' => 'ltr'],
        'he' => ['native' => 'עברית', 'name' => 'Hebrew', 'flag' => '🇮🇱', 'dir' => 'rtl'],
        'fa' => ['native' => 'فارسی', 'name' => 'Persian', 'flag' => '🇮🇷', 'dir' => 'rtl'],
        'bn' => ['native' => 'বাংলা', 'name' => 'Bengali', 'flag' => '🇧🇩', 'dir' => 'ltr'],
        'ms' => ['native' => 'Bahasa Melayu', 'name' => 'Malay', 'flag' => '🇲🇾', 'dir' => 'ltr'],
        'fi' => ['native' => 'Suomi', 'name' => 'Finnish', 'flag' => '🇫🇮', 'dir' => 'ltr'],
        'da' => ['native' => 'Dansk', 'name' => 'Danish', 'flag' => '🇩🇰', 'dir' => 'ltr'],
        'no' => ['native' => 'Norsk', 'name' => 'Norwegian', 'flag' => '🇳🇴', 'dir' => 'ltr'],
        'sk' => ['native' => 'Slovenčina', 'name' => 'Slovak', 'flag' => '🇸🇰', 'dir' => 'ltr'],
        'bg' => ['native' => 'Български', 'name' => 'Bulgarian', 'flag' => '🇧🇬', 'dir' => 'ltr'],
        'hr' => ['native' => 'Hrvatski', 'name' => 'Croatian', 'flag' => '🇭🇷', 'dir' => 'ltr'],
        'sr' => ['native' => 'Српски', 'name' => 'Serbian', 'flag' => '🇷🇸', 'dir' => 'ltr'],
        'lt' => ['native' => 'Lietuvių', 'name' => 'Lithuanian', 'flag' => '🇱🇹', 'dir' => 'ltr'],
        'lv' => ['native' => 'Latviešu', 'name' => 'Latvian', 'flag' => '🇱🇻', 'dir' => 'ltr'],
        'et' => ['native' => 'Eesti', 'name' => 'Estonian', 'flag' => '🇪🇪', 'dir' => 'ltr'],
        'sl' => ['native' => 'Slovenščina', 'name' => 'Slovenian', 'flag' => '🇸🇮', 'dir' => 'ltr'],
        'az' => ['native' => 'Azərbaycan', 'name' => 'Azerbaijani', 'flag' => '🇦🇿', 'dir' => 'ltr'],
        'ka' => ['native' => 'ქართული', 'name' => 'Georgian', 'flag' => '🇬🇪', 'dir' => 'ltr'],
        'hy' => ['native' => 'Հայերեն', 'name' => 'Armenian', 'flag' => '🇦🇲', 'dir' => 'ltr'],
        'sq' => ['native' => 'Shqip', 'name' => 'Albanian', 'flag' => '🇦🇱', 'dir' => 'ltr'],
        'mk' => ['native' => 'Македонски', 'name' => 'Macedonian', 'flag' => '🇲🇰', 'dir' => 'ltr'],
        'bs' => ['native' => 'Bosanski', 'name' => 'Bosnian', 'flag' => '🇧🇦', 'dir' => 'ltr'],
        'ur' => ['native' => 'اردو', 'name' => 'Urdu', 'flag' => '🇵🇰', 'dir' => 'rtl'],
        'ta' => ['native' => 'தமிழ்', 'name' => 'Tamil', 'flag' => '🇮🇳', 'dir' => 'ltr'],
        'te' => ['native' => 'తెలుగు', 'name' => 'Telugu', 'flag' => '🇮🇳', 'dir' => 'ltr'],
        'mr' => ['native' => 'मराठी', 'name' => 'Marathi', 'flag' => '🇮🇳', 'dir' => 'ltr'],
        'gu' => ['native' => 'ગુજરાતી', 'name' => 'Gujarati', 'flag' => '🇮🇳', 'dir' => 'ltr'],
    ];
    return $catalog;
}

function supportedLanguages(): array {
    static $cache = null;
    static $cacheKey = null;
    global $pdo;
    $enabled = enabledLanguageCodes();
    $haveDb = isset($pdo) && $pdo instanceof PDO;
    $key = ($enabled ? implode(',', $enabled) : '*') . ($haveDb ? '|db' : '|nodb');
    if ($cache !== null && $cacheKey === $key) return $cache;
    $all = languageCatalog();
    if (!$enabled) {
        $out = $all;
    } else {
        $out = [];
        foreach ($enabled as $code) {
            if (isset($all[$code])) $out[$code] = $all[$code];
        }
        if (!$out) $out = ['tr' => $all['tr'] ?? ['native' => 'Türkçe', 'name' => 'Turkish', 'flag' => '🇹🇷', 'dir' => 'ltr']];
    }
    // Only lock cache once DB is available
    if ($haveDb) {
        $cache = $out;
        $cacheKey = $key;
    }
    return $out;
}

function isSupportedLang(string $code): bool {
    return isset(supportedLanguages()[$code]);
}

if (!$__isAdmin && isset($_GET['lang']) && isSupportedLang((string)$_GET['lang'])) {
    $_SESSION['site_lang'] = (string)$_GET['lang'];
    // Remember that user explicitly chose a language (do not override with browser)
    $_SESSION['site_lang_forced'] = true;
}

/** Detect preferred language from Accept-Language header. */
function detectBrowserLang(): string {
    $header = (string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
    if ($header === '') return 'tr';
    // Parse e.g. "fr-FR,fr;q=0.9,en-US;q=0.8,en;q=0.7,tr;q=0.6"
    $parts = [];
    foreach (explode(',', $header) as $chunk) {
        $chunk = trim($chunk);
        if ($chunk === '') continue;
        $q = 1.0;
        if (str_contains($chunk, ';')) {
            [$tag, $rest] = array_pad(explode(';', $chunk, 2), 2, '');
            if (preg_match('/q\s*=\s*([0-9.]+)/i', $rest, $m)) {
                $q = (float)$m[1];
            }
        } else {
            $tag = $chunk;
        }
        $tag = strtolower(trim($tag));
        $primary = explode('-', $tag)[0];
        // Map common aliases
        if ($primary === 'nb' || $primary === 'nn') $primary = 'no';
        if ($primary === 'iw') $primary = 'he';
        if ($primary === 'in') $primary = 'id';
        if ($primary === 'jp') $primary = 'ja';
        $parts[$primary] = max($q, $parts[$primary] ?? 0);
    }
    arsort($parts);
    foreach ($parts as $code => $q) {
        if (isSupportedLang($code)) return $code;
    }
    return 'tr';
}

if (!isset($_SESSION['site_lang']) || !isSupportedLang((string)$_SESSION['site_lang'])) {
    // First visit: follow browser language when possible
    $_SESSION['site_lang'] = detectBrowserLang();
}
if ($__isAdmin) {
    // Admin UI always Turkish; public language session is preserved.
}
function siteLang(): string {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (preg_match('~^/admin(?:/|$)~', $path)) {
        return 'tr';
    }
    $lang = (string)($_SESSION['site_lang'] ?? 'tr');
    return isSupportedLang($lang) ? $lang : 'tr';
}

/** Canonical page keys => localized public paths (no trailing slash except home).
 *  Only tr/en have distinct paths; other languages use English paths + ?lang=xx (or session). */
function pageRoutes(): array {
    return [
        'home'     => ['tr' => '/',              'en' => '/'],
        'menu'     => ['tr' => '/menu',          'en' => '/menu'],
        'products' => ['tr' => '/urunler',       'en' => '/products'],
        'about'    => ['tr' => '/hakkimizda',    'en' => '/about'],
        'blogs'    => ['tr' => '/blog',          'en' => '/blogs'],
        'gallery'  => ['tr' => '/galeri',        'en' => '/gallery'],
        'career'   => ['tr' => '/kariyer',       'en' => '/career'],
        'contact'  => ['tr' => '/iletisim',      'en' => '/contact'],
        'delivery' => ['tr' => '/teslimat',      'en' => '/delivery'],
        'stores'   => ['tr' => '/magazalar',     'en' => '/stores'],
        'terms'    => ['tr' => '/kullanim-kosullari', 'en' => '/terms'],
        'privacy'  => ['tr' => '/gizlilik',      'en' => '/privacy'],
        'videos'   => ['tr' => '/videolar',      'en' => '/videos'],
    ];
}

/** Return the public path for a page key in the given (or current) language.
 *  For languages other than tr/en we use the English path (content falls back to English). */
function langPath(string $key, ?string $lang = null): string {
    $lang = $lang ?? siteLang();
    $routes = pageRoutes();
    if (!isset($routes[$key])) {
        return '/';
    }
    // Prefer exact, then en, then tr
    if (isset($routes[$key][$lang])) {
        return $routes[$key][$lang];
    }
    if ($lang !== 'tr' && isset($routes[$key]['en'])) {
        return $routes[$key]['en'];
    }
    return $routes[$key]['tr'] ?? '/';
}

/** Resolve any internal path/URL to the equivalent path in the current language. */
function localizeUrl(string $url): string {
    $url = trim($url);
    if ($url === '' || $url === '#') {
        return $url;
    }
    if (preg_match('~^(https?:)?//~i', $url) || str_starts_with($url, 'data:') || str_starts_with($url, 'mailto:') || str_starts_with($url, 'tel:')) {
        return $url;
    }
    $parts = parse_url($url);
    $path = $parts['path'] ?? '/';
    $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';
    $query = isset($parts['query']) ? '?' . $parts['query'] : '';

    if (preg_match('~^/(admin|uploads|theme|contact-submit)(?:/|$)~', $path)) {
        return $path . $query . $fragment;
    }

    // Product detail: /product/slug <-> /urun/slug
    if (preg_match('~^/(?:product|urun)/([^/]+)/?$~', $path, $m)) {
        $prefix = siteLang() === 'tr' ? '/urun/' : '/product/';
        return $prefix . $m[1] . $query . $fragment;
    }

    // Blog category: /blog/kategori/x <-> /blogs/category/x
    if (preg_match('~^/(?:blog/kategori|blogs/category)/([^/]+)/?$~', $path, $m)) {
        $prefix = siteLang() === 'tr' ? '/blog/kategori/' : '/blogs/category/';
        return $prefix . $m[1] . $query . $fragment;
    }

    // Author: /yazar/x <-> /author/x
    if (preg_match('~^/(?:yazar|author)/([^/]+)/?$~', $path, $m)) {
        $prefix = siteLang() === 'tr' ? '/yazar/' : '/author/';
        return $prefix . $m[1] . $query . $fragment;
    }

    // Blog detail: /blog/slug (not list) — keep /blog/slug for both, list uses different keys
    // List pages handled by pageRoutes

    $routes = pageRoutes();
    $norm = rtrim($path, '/') ?: '/';
    foreach ($routes as $key => $langs) {
        foreach ($langs as $lp) {
            $lpn = rtrim($lp, '/') ?: '/';
            if ($norm === $lpn) {
                return langPath($key) . $query . $fragment;
            }
        }
    }
    return $path . $query . $fragment;
}

/** Build language-switch URL that also swaps the path to the target language (when possible). */
function languageSwitchUrl(string $targetLang): string {
    if (!isSupportedLang($targetLang)) {
        $targetLang = 'en';
    }
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $query = $_GET;
    unset($query['lang']);

    // For product / blog detail we map only between tr <-> en style paths;
    // other languages keep the English-style path and set ?lang=
    $pathLang = ($targetLang === 'tr') ? 'tr' : 'en';

    // Product detail
    if (preg_match('~^/(?:product|urun)/([^/]+)/?$~', $path, $m)) {
        $mapped = ($pathLang === 'en' ? '/product/' : '/urun/') . $m[1];
    } elseif (preg_match('~^/(?:blog/kategori|blogs/category)/([^/]+)/?$~', $path, $m)) {
        $mapped = ($pathLang === 'en' ? '/blogs/category/' : '/blog/kategori/') . $m[1];
    } elseif (preg_match('~^/blog/([^/]+)/?$~', $path, $m) && $m[1] !== 'kategori') {
        // single post stays under /blog/slug in both langs
        $mapped = '/blog/' . $m[1];
    } elseif (preg_match('~^/(?:yazar|author)/([^/]+)/?$~', $path, $m)) {
        $mapped = ($pathLang === 'tr' ? '/yazar/' : '/author/') . $m[1];
    } else {
        $routes = pageRoutes();
        $norm = rtrim($path, '/') ?: '/';
        $mapped = $path;
        foreach ($routes as $key => $langs) {
            foreach ($langs as $lp) {
                $lpn = rtrim($lp, '/') ?: '/';
                if ($norm === $lpn) {
                    $mapped = langPath($key, $targetLang);
                    break 2;
                }
            }
        }
    }

    // Always carry the target language in the query so session is set correctly
    // (even when path already differs for tr/en).
    $query['lang'] = $targetLang;
    $qs = http_build_query($query);
    return $mapped . ($qs !== '' ? '?' . $qs : '');
}

/** Product detail public path for current language. */

function videoUrl(string $slugOrId, ?string $lang = null): string {
    $lang = $lang ?? siteLang();
    $key = trim($slugOrId, '/');
    if ($key === '') {
        return langPath('videos', $lang);
    }
    // Prefer pretty path under /video/ or /video/ for both langs (detail stays same)
    return '/video/' . rawurlencode($key);
}

function productUrl(string $slug): string {
    $slug = trim($slug, '/');
    // Non-Turkish languages use the English-style /product/ path
    return (siteLang() === 'tr' ? '/urun/' : '/product/') . rawurlencode($slug);
}

/** Menu category public path: /menu/kategori-adi */
function menuCategoryUrl(string $slug): string {
    $slug = trim($slug, '/');
    if ($slug === '') {
        return langPath('menu');
    }
    return langPath('menu') . '/' . rawurlencode($slug);
}

/** Ensure categories table has a slug column and backfill from name when missing. */
function ensureCategorySlugs(): void {
    global $pdo;
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        $pdo->query("SELECT slug FROM categories LIMIT 1");
    } catch (Throwable $e) {
        try {
            $pdo->exec("ALTER TABLE categories ADD COLUMN slug VARCHAR(180) DEFAULT NULL AFTER name");
            $pdo->exec("ALTER TABLE categories ADD UNIQUE KEY slug (slug)");
        } catch (Throwable $x) {}
    }
    try {
        $rows = $pdo->query("SELECT id, name, slug FROM categories")->fetchAll();
        foreach ($rows as $r) {
            $slug = trim((string)($r['slug'] ?? ''));
            if ($slug === '') {
                $base = slugify((string)$r['name']);
                $candidate = $base;
                $i = 2;
                while (true) {
                    $st = $pdo->prepare("SELECT id FROM categories WHERE slug=? AND id<>? LIMIT 1");
                    $st->execute([$candidate, (int)$r['id']]);
                    if (!$st->fetchColumn()) break;
                    $candidate = $base . '-' . $i;
                    $i++;
                }
                $pdo->prepare("UPDATE categories SET slug=? WHERE id=?")->execute([$candidate, (int)$r['id']]);
            }
        }
    } catch (Throwable $e) {}
}

/** Blog list / category / post helpers. */
function blogListUrl(): string {
    return langPath('blogs');
}
function blogCategoryUrl(string $slug): string {
    $slug = trim($slug, '/');
    return siteLang() === 'tr'
        ? '/blog/kategori/' . rawurlencode($slug)
        : '/blogs/category/' . rawurlencode($slug);
}
function blogPostUrl(string $slug, string $categorySlug = ''): string {
    $slug = rawurlencode(trim($slug, '/'));
    $categorySlug = trim($categorySlug, '/');
    if ($categorySlug !== '') {
        return (siteLang() === 'tr' ? '/blog/' : '/blogs/') . rawurlencode($categorySlug) . '/' . $slug;
    }
    return '/blog/' . $slug;
}


function ensureProductOrderLinksTable(): void {
    global $pdo;
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS product_order_links (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NOT NULL,
            name VARCHAR(120) NOT NULL,
            logo VARCHAR(255) DEFAULT NULL,
            url VARCHAR(500) NOT NULL,
            color VARCHAR(20) DEFAULT '#006241',
            sort_order INT DEFAULT 0,
            active TINYINT(1) DEFAULT 1,
            INDEX (product_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    } catch (Throwable $e) {}
}


function ensureStoresTable(): void {
    global $pdo;
    static $done = false;
    if ($done) return;
    $pdo->exec("CREATE TABLE IF NOT EXISTS stores (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(180) NOT NULL,
      address TEXT,
      city VARCHAR(120) DEFAULT '',
      district VARCHAR(120) DEFAULT '',
      phone VARCHAR(60) DEFAULT '',
      hours VARCHAR(180) DEFAULT '',
      map_url VARCHAR(500) DEFAULT '',
      lat DECIMAL(10,7) DEFAULT NULL,
      lng DECIMAL(10,7) DEFAULT NULL,
      active TINYINT(1) NOT NULL DEFAULT 1,
      sort_order INT DEFAULT 0,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $done = true;
}

function ensureDeliveryPartnersTable(): void {
    global $pdo;
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS delivery_partners (
          id INT AUTO_INCREMENT PRIMARY KEY,
          name VARCHAR(120) NOT NULL,
          logo VARCHAR(255) DEFAULT NULL,
          url VARCHAR(500) NOT NULL DEFAULT '#',
          button_text VARCHAR(80) DEFAULT 'Sipariş Ver',
          color VARCHAR(40) DEFAULT '#00704A',
          active TINYINT(1) NOT NULL DEFAULT 1,
          sort_order INT NOT NULL DEFAULT 0,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $n = (int)$pdo->query('SELECT COUNT(*) FROM delivery_partners')->fetchColumn();
        if ($n === 0) {
            $defaults = [
                ['Yemeksepeti', null, settingRaw('delivery_yemeksepeti', '#'), 'Sipariş Ver', '#E91E63', 1, 1],
                ['Getir Yemek', null, settingRaw('delivery_getir', '#'), 'Sipariş Ver', '#5D3EBC', 1, 2],
                ['Trendyol Go', null, settingRaw('delivery_trendyol', '#'), 'Sipariş Ver', '#F27A1A', 1, 3],
                ['Migros Yemek', null, settingRaw('delivery_migros', '#'), 'Sipariş Ver', '#FF6600', 1, 4],
            ];
            $st = $pdo->prepare('INSERT INTO delivery_partners(name,logo,url,button_text,color,active,sort_order) VALUES(?,?,?,?,?,?,?)');
            foreach ($defaults as $r) $st->execute($r);
        }
    } catch (Throwable $e) {}
}

function ensureVideosTable(): void {
    global $pdo;
    static $done = false;
    if ($done) return;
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
          updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          UNIQUE KEY videos_slug (slug)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $cols = [];
        try {
            foreach ($pdo->query("SHOW COLUMNS FROM videos") as $c) {
                $cols[strtolower($c['Field'])] = true;
            }
        } catch (Throwable $e) {}
        if (!isset($cols['description'])) {
            $pdo->exec("ALTER TABLE videos ADD COLUMN description TEXT NULL AFTER title");
        }
        if (!isset($cols['thumbnail'])) {
            $pdo->exec("ALTER TABLE videos ADD COLUMN thumbnail VARCHAR(255) DEFAULT NULL AFTER embed_url");
        }
        if (!isset($cols['created_at'])) {
            $pdo->exec("ALTER TABLE videos ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP");
        }
        if (!isset($cols['updated_at'])) {
            $pdo->exec("ALTER TABLE videos ADD COLUMN updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
        }
        if (!isset($cols['active'])) {
            $pdo->exec("ALTER TABLE videos ADD COLUMN active TINYINT(1) NOT NULL DEFAULT 1");
        }
        if (!isset($cols['sort_order'])) {
            $pdo->exec("ALTER TABLE videos ADD COLUMN sort_order INT NOT NULL DEFAULT 0");
        }
        if (!isset($cols['slug'])) {
            $pdo->exec("ALTER TABLE videos ADD COLUMN slug VARCHAR(180) DEFAULT NULL AFTER title");
            try { $pdo->exec("ALTER TABLE videos ADD UNIQUE KEY videos_slug (slug)"); } catch (Throwable $e) {}
        }
        // Backfill missing slugs
        try {
            $rows = $pdo->query("SELECT id, title, slug FROM videos")->fetchAll();
            $upd = $pdo->prepare("UPDATE videos SET slug=? WHERE id=?");
            foreach ($rows as $r) {
                $slug = trim((string)($r['slug'] ?? ''));
                if ($slug === '') {
                    $base = slugify((string)($r['title'] ?? '')) ?: ('video-' . (int)$r['id']);
                    $candidate = $base;
                    $n = 2;
                    while (true) {
                        $chk = $pdo->prepare("SELECT id FROM videos WHERE slug=? AND id<>? LIMIT 1");
                        $chk->execute([$candidate, (int)$r['id']]);
                        if (!$chk->fetch()) break;
                        $candidate = $base . '-' . $n;
                        $n++;
                    }
                    $upd->execute([$candidate, (int)$r['id']]);
                }
            }
        } catch (Throwable $e) {}
    } catch (Throwable $e) {}
}

function ensureGalleryColumns(): void {
    global $pdo;
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS gallery (
          id INT AUTO_INCREMENT PRIMARY KEY,
          title VARCHAR(255) NOT NULL DEFAULT '',
          description TEXT,
          image VARCHAR(255) DEFAULT NULL,
          created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $cols = [];
        try {
            foreach ($pdo->query("SHOW COLUMNS FROM gallery") as $c) {
                $cols[strtolower($c['Field'])] = true;
            }
        } catch (Throwable $e) {}
        if (!isset($cols['description'])) {
            $pdo->exec("ALTER TABLE gallery ADD COLUMN description TEXT NULL AFTER title");
        }
        if (!isset($cols['created_at'])) {
            $pdo->exec("ALTER TABLE gallery ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP");
        }
    } catch (Throwable $e) {}
}

/**
 * Multi-admin schema: profile fields, password resets, blog author_id.
 * Safe to call on every request (static + IF NOT EXISTS / column checks).
 */
function ensureAdminsSchema(): void {
    global $pdo;
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        $cols = [];
        foreach ($pdo->query("SHOW COLUMNS FROM admins") as $c) {
            $cols[strtolower($c['Field'])] = true;
        }
        if (!isset($cols['email'])) {
            $pdo->exec("ALTER TABLE admins ADD COLUMN email VARCHAR(180) DEFAULT NULL AFTER username");
        }
        if (!isset($cols['display_name'])) {
            $pdo->exec("ALTER TABLE admins ADD COLUMN display_name VARCHAR(120) DEFAULT NULL AFTER email");
        }
        if (!isset($cols['avatar'])) {
            $pdo->exec("ALTER TABLE admins ADD COLUMN avatar VARCHAR(255) DEFAULT NULL AFTER display_name");
        }
        if (!isset($cols['bio'])) {
            $pdo->exec("ALTER TABLE admins ADD COLUMN bio TEXT DEFAULT NULL AFTER avatar");
        }
        if (!isset($cols['active'])) {
            $pdo->exec("ALTER TABLE admins ADD COLUMN active TINYINT(1) NOT NULL DEFAULT 1 AFTER bio");
        }
        if (!isset($cols['is_super'])) {
            $pdo->exec("ALTER TABLE admins ADD COLUMN is_super TINYINT(1) NOT NULL DEFAULT 0 AFTER active");
            $pdo->exec("UPDATE admins SET is_super=1 WHERE id=(SELECT id FROM (SELECT MIN(id) AS id FROM admins) t)");
        }

        $pdo->exec("CREATE TABLE IF NOT EXISTS password_resets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            admin_id INT NOT NULL,
            token VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            used TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_token (token),
            KEY idx_admin (admin_id),
            KEY idx_expires (expires_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $bcols = [];
        foreach ($pdo->query("SHOW COLUMNS FROM blogs") as $c) {
            $bcols[strtolower($c['Field'])] = true;
        }
        if (!isset($bcols['author_id'])) {
            $pdo->exec("ALTER TABLE blogs ADD COLUMN author_id INT DEFAULT NULL AFTER category_id");
            $pdo->exec("UPDATE blogs SET author_id=(SELECT id FROM (SELECT MIN(id) AS id FROM admins) t) WHERE author_id IS NULL");
        }
    } catch (Throwable $e) { /* non-fatal */ }
}

function ensureActivityLogTable(): void {
    global $pdo;
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS admin_activity (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            admin_id INT DEFAULT NULL,
            admin_username VARCHAR(80) DEFAULT NULL,
            action VARCHAR(80) NOT NULL,
            entity_type VARCHAR(60) DEFAULT NULL,
            entity_id INT DEFAULT NULL,
            detail VARCHAR(500) DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_created (created_at),
            KEY idx_admin (admin_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    } catch (Throwable $e) {}
}

function logAdminActivity(string $action, ?string $entityType = null, ?int $entityId = null, ?string $detail = null): void {
    global $pdo;
    ensureActivityLogTable();
    try {
        $adminId = !empty($_SESSION['admin_id']) ? (int)$_SESSION['admin_id'] : null;
        $username = (string)($_SESSION['admin_username'] ?? '');
        if ($username === '' && $adminId) {
            $a = getAdminById($adminId);
            $username = (string)($a['username'] ?? '');
        }
        $detailSafe = $detail !== null ? (function_exists('mb_substr') ? mb_substr($detail, 0, 500) : substr($detail, 0, 500)) : null;
        $pdo->prepare('INSERT INTO admin_activity(admin_id,admin_username,action,entity_type,entity_id,detail) VALUES(?,?,?,?,?,?)')
            ->execute([$adminId, $username !== '' ? $username : null, $action, $entityType, $entityId, $detailSafe]);
    } catch (Throwable $e) {}
}

function recentAdminActivity(int $limit = 20): array {
    global $pdo;
    ensureActivityLogTable();
    try {
        $lim = max(1, min(100, $limit));
        return $pdo->query("SELECT * FROM admin_activity ORDER BY created_at DESC, id DESC LIMIT {$lim}")->fetchAll() ?: [];
    } catch (Throwable $e) {
        return [];
    }
}

/** Enabled public language codes from settings (JSON). Empty = all catalog languages. */
function enabledLanguageCodes(): array {
    global $pdo;
    static $cache = null;
    static $resolved = false;
    if ($resolved) return $cache ?? [];
    $raw = '';
    $haveDb = false;
    try {
        if (isset($pdo) && $pdo instanceof PDO) {
            $haveDb = true;
            $st = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key=? LIMIT 1');
            $st->execute(['enabled_languages']);
            $raw = (string)($st->fetchColumn() ?: '');
        }
    } catch (Throwable $e) {
        $raw = '';
    }
    // If DB not ready yet, do not lock cache — allow later resolution
    if (!$haveDb) {
        return [];
    }
    $resolved = true;
    if ($raw === '') {
        $cache = [];
        return $cache;
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        $cache = [];
        return $cache;
    }
    $out = [];
    foreach ($decoded as $c) {
        $c = strtolower(trim((string)$c));
        if ($c !== '' && preg_match('/^[a-z]{2}$/', $c)) $out[] = $c;
    }
    if (!in_array('tr', $out, true)) array_unshift($out, 'tr');
    $cache = array_values(array_unique($out));
    return $cache;
}

function setEnabledLanguageCodes(array $codes): void {
    global $pdo;
    $clean = [];
    foreach ($codes as $c) {
        $c = strtolower(trim((string)$c));
        if (preg_match('/^[a-z]{2}$/', $c)) $clean[] = $c;
    }
    if (!in_array('tr', $clean, true)) array_unshift($clean, 'tr');
    $clean = array_values(array_unique($clean));
    $json = json_encode($clean, JSON_UNESCAPED_UNICODE);
    $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')
        ->execute(['enabled_languages', $json]);
}

function t(string $turkish): string {
    $lang = siteLang();
    if ($lang === 'tr') {
        return $turkish;
    }

    static $fileCache = [];
    // Prefer dedicated lang/{code}.php files (same style as reference system)
    if (!array_key_exists($lang, $fileCache)) {
        $path = __DIR__ . '/lang/' . $lang . '.php';
        if (is_file($path)) {
            $arr = include $path;
            $fileCache[$lang] = is_array($arr) ? $arr : [];
        } else {
            $fileCache[$lang] = [];
        }
    }
    if (isset($fileCache[$lang][$turkish]) && $fileCache[$lang][$turkish] !== '') {
        return (string)$fileCache[$lang][$turkish];
    }

    // English file as second fallback
    if ($lang !== 'en') {
        if (!array_key_exists('en', $fileCache)) {
            $path = __DIR__ . '/lang/en.php';
            $fileCache['en'] = is_file($path) ? (include $path) : [];
            if (!is_array($fileCache['en'])) $fileCache['en'] = [];
        }
        if (isset($fileCache['en'][$turkish]) && $fileCache['en'][$turkish] !== '') {
            return (string)$fileCache['en'][$turkish];
        }
    }

    // Last resort: keep original Turkish
    return $turkish;
}

function translateSiteOutput(string $html): string {
    // Bulk HTML string replacement for texts that are hardcoded in templates
    // (not always going through t()). Turkish stays as-is. Other languages
    // get their own map when available, otherwise English.
    $lang = siteLang();
    if ($lang === 'tr') {
        return $html;
    }

    static $maps = null;
    if ($maps === null) {
        // English (fallback for all)
        $en = [
            'Kapalı'=>'Closed',
            'Günün en güzel'=>'The best part of your day',
            'molasını'=>'starts with a little break.',
            'Favori kategorini seç'=>'Choose your favourite category',
            'Kahve, tatlı ve günün tüm güzel eşlikçileri. Kategoriler yönetim panelinden yönetilir.'=>'Coffee, desserts and all the lovely treats for your day. Categories are managed in the admin panel.',
            'Henüz kategori eklenmemiş. Admin panelinden kategorileri yönetebilirsiniz.'=>'No categories yet. You can manage categories from the admin panel.',
            'Çok sevilenler'=>'Customer Favourites',
            'Bugün ne alacağınıza karar veremediyseniz buradan başlayın.'=>'Not sure what to choose today? Start here.',
            'Henüz ürün eklenmemiş. Admin panelinden ürün ekleyebilirsiniz.'=>'No products yet. You can add products from the admin panel.',
            'Menüden öne çıkanlar'=>'Menu Highlights',
            'Yönetim panelinden eklediğiniz tüm lezzetler burada listelenir.'=>'All the treats you add in the admin panel will be listed here.',
            'Ürün bulunamadı. Admin <i class="fa-solid fa-arrow-right"></i> Ürünler bölümünden ekleyin.'=>'No products found. Add products in Admin <i class="fa-solid fa-arrow-right"></i> Products.',
            'Tüm Menüyü Gör'=>'View the Full Menu',
            'Mila\'dan yazılar'=>'Stories from Mila',
            'Kahve kültürü, tatlı rehberi ve haberler.'=>'Coffee culture, dessert guides and news.',
            'Neden Mila?'=>'Why Mila?',
            'İzmir Bayraklı\'da kahve ve tatlı keyfi için durak noktanız.'=>'Your destination for coffee and dessert in Bayraklı, İzmir.',
            'Espresso bazlı içeceklerden soğuk kahvelere, dengeli aroma ve tutarlı lezzet.'=>'From espresso-based drinks to iced coffees, every cup has balanced aroma and consistent flavour.',
            'Günlük hazırlanan pasta, cheesecake, kurabiye ve mevsimlik lezzetler.'=>'Freshly prepared cakes, cheesecakes, cookies and seasonal treats.',
            'Arkadaşlarınla, ailenle veya kendinle güzel bir mola için rahat bir alan.'=>'A welcoming place to enjoy a lovely break with friends, family or on your own.',
            'Güne güzel bir kahveyle başlayın; taze pastalar, tatlılar ve atıştırmalıklarla günün keyfini Mila\'da tamamlayın. Kategoriler ve ürünler yönetim panelinden yönetilir.'=>'Start your day with great coffee, then enjoy fresh cakes, desserts and snacks at Mila. Categories and products are managed in the admin panel.',
            'Henüz ürün eklenmemiş. Admin panelinden menüye ürün ekleyebilirsiniz.'=>'No products have been added yet. You can add menu items from the admin panel.',
            'Sipariş Ver'=>'Order Now','Menüye Dön'=>'Back to Menu','Benzer ürünler'=>'You May Also Like',
            'Bize ulaşın, mağazamıza bekleriz. Mila\'da sizi ağırlamaktan mutluluk duyarız.'=>'Get in touch or visit our café. We would be delighted to welcome you to Mila.',
            'Bize Ulaşın'=>'Contact Us','Kapımız açık.'=>'Our doors are open.','Telefon'=>'Phone','E-posta'=>'Email',
            'Çalışma Saatleri'=>'Opening Hours','Her gün'=>'Every day','Mesaj Gönder'=>'Send a Message',
            'Şu an açık pozisyon bulunmuyor. Yine de'=>'There are no open positions at the moment. However,',
            'bize ulaşabilirsiniz; uygun adayları arıyoruz.'=>'you can contact us; we are always happy to hear from suitable candidates.',
            'İletişime Geç'=>'Get in Touch','Aradığın sayfayı bulamadık.'=>'We could not find the page you were looking for.',
            'Bağlantı değişmiş veya sayfa kaldırılmış olabilir. Dilersen ana sayfaya dönebilir ya da menümüze göz atabilirsin.'=>'The link may have changed or the page may have been removed. You can return home or browse our menu.',
            'Ana Sayfaya Dön'=>'Back to Home','Menüyü Gör'=>'View Menu',
            'MENÜ'=>'MENU','HAKKIMIZDA'=>'ABOUT US','GALERİ'=>'GALLERY','İLETİŞİM'=>'CONTACT',
            'KARİYER'=>'CAREERS','BLOG'=>'BLOG','Şubelerimiz'=>'Our Locations','Mağazalarımız'=>'Our Locations',
            'Kahveler'=>'Coffee','Tatlılar'=>'Desserts','Yiyecekler'=>'Food','Yardım'=>'Help','Keşfet'=>'Discover',
            'Hızlı Bağlantılar'=>'Quick Links','Hakkımızda'=>'About Us','Yasal'=>'Legal',
            'Kategori'=>'Category','Fiyat'=>'Price','Açıklama'=>'Description','Ara'=>'Search',
            'Filtrele'=>'Filter','Temizle'=>'Clear','Yükleniyor...'=>'Loading...',
            'Mesajınız alındı!'=>'Your message has been received!','Lütfen tekrar deneyin.'=>'Please try again.',
            'Ana Sayfa'=>'Home','Menü'=>'Menu','Galeri'=>'Gallery','Kariyer'=>'Careers','İletişim'=>'Contact',
            'Alışverişe Başla'=>'Shop Now','Ne arıyorsunuz?'=>'What are you looking for?','Kahve, tatlı, ürün...'=>'Coffee, desserts, products...',
            'Ürün veya kategori ara'=>'Search products or categories','KATEGORİLER'=>'CATEGORIES','Mağazalar'=>'Locations','Hesabım'=>'My Account',
            'Menüyü Keşfet'=>'Explore the Menu','Sana en yakın şubeyi bul'=>'Find your nearest location',
            'İyi kahve, iyi tatlı, iyi sohbet. Günün en güzel molası burada başlar.'=>'Good coffee, great desserts and good conversation. Your best break of the day starts here.',
            'Tüm hakları saklıdır.'=>'All rights reserved.','Kullanım Koşulları'=>'Terms of Use','Gizlilik Politikası'=>'Privacy Policy',
            'Kişisel Veri Aydınlatma Metni'=>'Personal Data Disclosure','Yeni lezzetlerden ilk sen haberdar ol.'=>'Be the first to hear about our new flavours.',
            'Kampanyalar, yeni ürünler ve özel duyurular için bizi takip et.'=>'Follow us for campaigns, new products and special announcements.',
            'Devamını Oku'=>'Read More','Tüm Yazılar'=>'All Posts','Tümü'=>'All',
            'Hikâyemiz'=>'Our Story','Her fincanda özen,'=>'Care in every cup,','her lokmada keyif.'=>'delight in every bite.',
            'Neler sunuyoruz?'=>'What We Offer','Üç temel değerimiz'=>'Our three core values','Özenli Kahve'=>'Coffee Made with Care',
            'Taze Tatlılar'=>'Fresh Desserts','Sıcak Atmosfer'=>'A Warm Atmosphere','Mağazamızdan kareler'=>'A Glimpse of Our Café',
            'Bizi ziyaret edin'=>'Visit Us','Videolar &amp; Kareler'=>'Videos &amp; Moments',
            'Kişisel verilerinizin korunması bizim için önemlidir.'=>'Protecting your personal data is important to us.',
            'Web sitemizi kullanarak aşağıdaki koşulları kabul etmiş sayılırsınız.'=>'By using our website, you agree to the following terms.',
            'Henüz blog yazısı eklenmemiş. Admin panelinden yazı ekleyebilirsiniz.'=>'No blog posts yet. You can add posts from the admin panel.',
            'Henüz galeri görseli eklenmemiş. Admin panelinden galeriye fotoğraf yükleyebilirsiniz.'=>'No gallery images yet. You can upload photos from the admin panel.',
            'Henüz içerik eklenmemiş. Admin panelinden galeriye görsel yükleyebilirsiniz.'=>'No content has been added yet. You can upload images from the admin panel.',
            'Gönderiliyor...'=>'Sending...','Mesajı Gönder'=>'Send Message',
            'Bir hata oluştu.'=>'Something went wrong.','Bağlantı hatası. Lütfen tekrar deneyin.'=>'Connection error. Please try again.',
            'Ana Şubemiz'=>'Main Location','Harita bilgisi yönetim panelinden eklenebilir.'=>'Map details can be added from the admin panel.',
            'Kahve'=>'Coffee','Tatlı'=>'Dessert','İyi Kahve'=>'Great Coffee','Tüm Menü'=>'Full Menu','₺'=>'$',
            'Sepetim'=>'My Cart','Ürünler'=>'Products','Medya tarafından ❤️ ile hazırlandı.'=>'Prepared with ❤️ by the media.',
            'Medya tarafından'=>'Prepared by the media','ile yapıldı.'=>'with ❤️',
            'Giriş'=>'Sign in','Hemen Katıl'=>'Join now','Teslimat'=>'Delivery',
            'Sipariş platformları'=>'Order platforms','Menüyü aç'=>'Open menu','Menüyü kapat'=>'Close menu',
            'Kapat'=>'Close','Detaylar'=>'Details','Başvur'=>'Apply','Açık pozisyon yok.'=>'No open positions.',
            'Videolar'=>'Videos','Sayfa bulunamadı'=>'Page not found','Ana sayfaya dön'=>'Back to home',
            'Henüz video yok.'=>'No videos yet.','İzle'=>'Watch','Henüz görsel yok.'=>'No images yet.',
            'Atmosferimizden kareler'=>'Moments from our atmosphere','Önerilenler'=>'Recommended',
            'İçecekler'=>'Drinks','Yiyecekler'=>'Food','Kariyer fırsatları'=>'Career opportunities',
            'Yol tarifi'=>'Directions','Bilgi'=>'Info','İl seçin'=>'Select city','Mağaza Ara'=>'Search store',
            'Sonuç bulunamadı.'=>'No results found.','Ürün Bilgisi'=>'Product info',
            'Ürün stokları mağazaya göre değişebilir.'=>'Product availability may vary by store.',
            'Değerlerimiz'=>'Our values','Kaliteli Kahve'=>'Quality coffee',
        ];

        // French
        $fr = array_merge($en, [
            'Kapalı'=>'Fermé','Günün en güzel'=>'Le plus beau moment de votre journée',
            'molasını'=>'commence par une petite pause.',
            'Favori kategorini seç'=>'Choisissez votre catégorie préférée',
            'Çok sevilenler'=>'Les favoris des clients','Neden Mila?'=>'Pourquoi Mila ?',
            'Sipariş Ver'=>'Commander','Menüye Dön'=>'Retour au menu','Benzer ürünler'=>'Vous aimerez aussi',
            'Bize Ulaşın'=>'Contactez-nous','Kapımız açık.'=>'Nos portes sont ouvertes.',
            'Telefon'=>'Téléphone','E-posta'=>'E-mail','Çalışma Saatleri'=>'Horaires d\'ouverture',
            'Her gün'=>'Tous les jours','Mesaj Gönder'=>'Envoyer un message',
            'İletişime Geç'=>'Nous contacter','Ana Sayfaya Dön'=>'Retour à l\'accueil',
            'Menüyü Gör'=>'Voir le menu','MENÜ'=>'MENU','HAKKIMIZDA'=>'À PROPOS','GALERİ'=>'GALERIE',
            'İLETİŞİM'=>'CONTACT','KARİYER'=>'CARRIÈRES','BLOG'=>'BLOG',
            'Şubelerimiz'=>'Nos magasins','Mağazalarımız'=>'Nos magasins',
            'Kahveler'=>'Cafés','Tatlılar'=>'Desserts','Yiyecekler'=>'Nourriture','Yardım'=>'Aide','Keşfet'=>'Découvrir',
            'Hızlı Bağlantılar'=>'Liens rapides','Hakkımızda'=>'À propos','Yasal'=>'Légal',
            'Kategori'=>'Catégorie','Fiyat'=>'Prix','Açıklama'=>'Description','Ara'=>'Rechercher',
            'Filtrele'=>'Filtrer','Temizle'=>'Effacer','Yükleniyor...'=>'Chargement...',
            'Mesajınız alındı!'=>'Votre message a été reçu !','Lütfen tekrar deneyin.'=>'Veuillez réessayer.',
            'Ana Sayfa'=>'Accueil','Menü'=>'Menu','Galeri'=>'Galerie','Kariyer'=>'Carrières','İletişim'=>'Contact',
            'Alışverişe Başla'=>'Commencer','Ne arıyorsunuz?'=>'Que recherchez-vous ?',
            'Kahve, tatlı, ürün...'=>'Café, desserts, produits...','Ürün veya kategori ara'=>'Rechercher produits ou catégories',
            'KATEGORİLER'=>'CATÉGORIES','Mağazalar'=>'Magasins','Hesabım'=>'Mon compte',
            'Menüyü Keşfet'=>'Découvrir le menu','Sana en yakın şubeyi bul'=>'Trouvez le magasin le plus proche',
            'Tüm hakları saklıdır.'=>'Tous droits réservés.','Kullanım Koşulları'=>'Conditions d\'utilisation',
            'Gizlilik Politikası'=>'Politique de confidentialité','Devamını Oku'=>'Lire la suite',
            'Tüm Yazılar'=>'Tous les articles','Tümü'=>'Tout','Hikâyemiz'=>'Notre histoire',
            'Her fincanda özen,'=>'Soin dans chaque tasse,','her lokmada keyif.'=>'plaisir à chaque bouchée.',
            'Neler sunuyoruz?'=>'Que proposons-nous ?','Üç temel değerimiz'=>'Nos trois valeurs fondamentales',
            'Özenli Kahve'=>'Café préparé avec soin','Taze Tatlılar'=>'Desserts frais','Sıcak Atmosfer'=>'Une atmosphère chaleureuse',
            'Mağazamızdan kareler'=>'Aperçu de notre café','Bizi ziyaret edin'=>'Venez nous voir',
            'Kahve'=>'Café','Tatlı'=>'Dessert','İyi Kahve'=>'Excellent café','Tüm Menü'=>'Menu complet',
            'Sepetim'=>'Mon panier','Ürünler'=>'Produits','Giriş'=>'Connexion','Hemen Katıl'=>'Rejoindre',
            'Teslimat'=>'Livraison','Menüyü aç'=>'Ouvrir le menu','Menüyü kapat'=>'Fermer le menu',
            'Kapat'=>'Fermer','Detaylar'=>'Détails','Başvur'=>'Postuler','Açık pozisyon yok.'=>'Aucun poste ouvert.',
            'Videolar'=>'Vidéos','Sayfa bulunamadı'=>'Page introuvable','Ana sayfaya dön'=>'Retour à l\'accueil',
            'Henüz video yok.'=>'Pas encore de vidéos.','İzle'=>'Regarder','Henüz görsel yok.'=>'Pas encore d\'images.',
            'Önerilenler'=>'Recommandés','İçecekler'=>'Boissons','Yiyecekler'=>'Nourriture',
            'Kariyer fırsatları'=>'Opportunités de carrière','Yol tarifi'=>'Itinéraire','Bilgi'=>'Info',
            'İl seçin'=>'Choisir une ville','Mağaza Ara'=>'Rechercher un magasin','Sonuç bulunamadı.'=>'Aucun résultat.',
            'Ürün Bilgisi'=>'Informations produit','Değerlerimiz'=>'Nos valeurs','Kaliteli Kahve'=>'Café de qualité',
            'Tüm Menüyü Gör'=>'Voir le menu complet','Mila\'dan yazılar'=>'Histoires de Mila',
            'Medya tarafından ❤️ ile hazırlandı.'=>'Préparé avec ❤️ par les médias.',
            'Medya tarafından'=>'Préparé par les médias','ile yapıldı.'=>'avec ❤️',
        ]);

        // German
        $de = array_merge($en, [
            'Kapalı'=>'Geschlossen','Favori kategorini seç'=>'Wählen Sie Ihre Lieblingskategorie',
            'Çok sevilenler'=>'Kundenfavoriten','Neden Mila?'=>'Warum Mila?',
            'Sipariş Ver'=>'Bestellen','Menüye Dön'=>'Zurück zum Menü','Benzer ürünler'=>'Das könnte Ihnen auch gefallen',
            'Bize Ulaşın'=>'Kontaktieren Sie uns','Kapımız açık.'=>'Unsere Türen sind geöffnet.',
            'Telefon'=>'Telefon','E-posta'=>'E-Mail','Çalışma Saatleri'=>'Öffnungszeiten',
            'Her gün'=>'Jeden Tag','Mesaj Gönder'=>'Nachricht senden','İletişime Geç'=>'Kontakt aufnehmen',
            'Ana Sayfaya Dön'=>'Zurück zur Startseite','Menüyü Gör'=>'Menü ansehen',
            'MENÜ'=>'MENÜ','HAKKIMIZDA'=>'ÜBER UNS','GALERİ'=>'GALERIE','İLETİŞİM'=>'KONTAKT',
            'KARİYER'=>'KARRIERE','BLOG'=>'BLOG','Şubelerimiz'=>'Unsere Filialen','Mağazalarımız'=>'Unsere Filialen',
            'Kahveler'=>'Kaffee','Tatlılar'=>'Desserts','Yiyecekler'=>'Essen','Yardım'=>'Hilfe','Keşfet'=>'Entdecken',
            'Hızlı Bağlantılar'=>'Schnelllinks','Hakkımızda'=>'Über uns','Yasal'=>'Rechtliches',
            'Kategori'=>'Kategorie','Fiyat'=>'Preis','Açıklama'=>'Beschreibung','Ara'=>'Suchen',
            'Filtrele'=>'Filtern','Temizle'=>'Löschen','Yükleniyor...'=>'Wird geladen...',
            'Mesajınız alındı!'=>'Ihre Nachricht wurde empfangen!','Lütfen tekrar deneyin.'=>'Bitte versuchen Sie es erneut.',
            'Ana Sayfa'=>'Startseite','Menü'=>'Menü','Galeri'=>'Galerie','Kariyer'=>'Karriere','İletişim'=>'Kontakt',
            'Alışverişe Başla'=>'Einkaufen','Ne arıyorsunuz?'=>'Wonach suchen Sie?',
            'Kahve, tatlı, ürün...'=>'Kaffee, Desserts, Produkte...','Ürün veya kategori ara'=>'Produkte oder Kategorien suchen',
            'KATEGORİLER'=>'KATEGORIEN','Mağazalar'=>'Filialen','Hesabım'=>'Mein Konto',
            'Menüyü Keşfet'=>'Menü entdecken','Sana en yakın şubeyi bul'=>'Finden Sie die nächste Filiale',
            'Tüm hakları saklıdır.'=>'Alle Rechte vorbehalten.','Kullanım Koşulları'=>'Nutzungsbedingungen',
            'Gizlilik Politikası'=>'Datenschutzrichtlinie','Devamını Oku'=>'Weiterlesen',
            'Tüm Yazılar'=>'Alle Beiträge','Tümü'=>'Alle','Hikâyemiz'=>'Unsere Geschichte',
            'Her fincanda özen,'=>'Sorgfalt in jeder Tasse,','her lokmada keyif.'=>'Freude in jedem Bissen.',
            'Neler sunuyoruz?'=>'Was bieten wir an?','Üç temel değerimiz'=>'Unsere drei Grundwerte',
            'Özenli Kahve'=>'Sorgfältig zubereiteter Kaffee','Taze Tatlılar'=>'Frische Desserts','Sıcak Atmosfer'=>'Warme Atmosphäre',
            'Mağazamızdan kareler'=>'Einblicke in unser Café','Bizi ziyaret edin'=>'Besuchen Sie uns',
            'Kahve'=>'Kaffee','Tatlı'=>'Dessert','İyi Kahve'=>'Großartiger Kaffee','Tüm Menü'=>'Vollständiges Menü',
            'Sepetim'=>'Mein Warenkorb','Ürünler'=>'Produkte','Giriş'=>'Anmelden','Hemen Katıl'=>'Jetzt beitreten',
            'Teslimat'=>'Lieferung','Menüyü aç'=>'Menü öffnen','Menüyü kapat'=>'Menü schließen',
            'Kapat'=>'Schließen','Detaylar'=>'Details','Başvur'=>'Bewerben','Açık pozisyon yok.'=>'Keine offenen Stellen.',
            'Videolar'=>'Videos','Sayfa bulunamadı'=>'Seite nicht gefunden','Ana sayfaya dön'=>'Zurück zur Startseite',
            'Henüz video yok.'=>'Noch keine Videos.','İzle'=>'Ansehen','Henüz görsel yok.'=>'Noch keine Bilder.',
            'Önerilenler'=>'Empfohlen','İçecekler'=>'Getränke','Kariyer fırsatları'=>'Karrieremöglichkeiten',
            'Yol tarifi'=>'Wegbeschreibung','Bilgi'=>'Info','İl seçin'=>'Stadt wählen','Mağaza Ara'=>'Filiale suchen',
            'Sonuç bulunamadı.'=>'Keine Ergebnisse.','Ürün Bilgisi'=>'Produktinfo','Değerlerimiz'=>'Unsere Werte',
            'Kaliteli Kahve'=>'Qualitätskaffee','Tüm Menüyü Gör'=>'Vollständiges Menü ansehen',
            'Mila\'dan yazılar'=>'Geschichten von Mila',
            'Medya tarafından ❤️ ile hazırlandı.'=>'Mit ❤️ von den Medien erstellt.',
            'Medya tarafından'=>'Erstellt von den Medien','ile yapıldı.'=>'mit ❤️',
        ]);

        // Spanish
        $es = array_merge($en, [
            'Kapalı'=>'Cerrado','Favori kategorini seç'=>'Elige tu categoría favorita',
            'Çok sevilenler'=>'Favoritos de los clientes','Neden Mila?'=>'¿Por qué Mila?',
            'Sipariş Ver'=>'Pedir ahora','Menüye Dön'=>'Volver al menú','Benzer ürünler'=>'También te puede gustar',
            'Bize Ulaşın'=>'Contáctanos','Kapımız açık.'=>'Nuestras puertas están abiertas.',
            'Telefon'=>'Teléfono','E-posta'=>'Correo electrónico','Çalışma Saatleri'=>'Horario',
            'Her gün'=>'Todos los días','Mesaj Gönder'=>'Enviar mensaje','İletişime Geç'=>'Ponte en contacto',
            'Ana Sayfaya Dön'=>'Volver al inicio','Menüyü Gör'=>'Ver el menú',
            'MENÜ'=>'MENÚ','HAKKIMIZDA'=>'SOBRE NOSOTROS','GALERİ'=>'GALERÍA','İLETİŞİM'=>'CONTACTO',
            'KARİYER'=>'CARRERAS','BLOG'=>'BLOG','Şubelerimiz'=>'Nuestras tiendas','Mağazalarımız'=>'Nuestras tiendas',
            'Kahveler'=>'Cafés','Tatlılar'=>'Postres','Yiyecekler'=>'Comida','Yardım'=>'Ayuda','Keşfet'=>'Descubrir',
            'Hızlı Bağlantılar'=>'Enlaces rápidos','Hakkımızda'=>'Sobre nosotros','Yasal'=>'Legal',
            'Kategori'=>'Categoría','Fiyat'=>'Precio','Açıklama'=>'Descripción','Ara'=>'Buscar',
            'Filtrele'=>'Filtrar','Temizle'=>'Limpiar','Yükleniyor...'=>'Cargando...',
            'Mesajınız alındı!'=>'¡Tu mensaje ha sido recibido!','Lütfen tekrar deneyin.'=>'Por favor, inténtalo de nuevo.',
            'Ana Sayfa'=>'Inicio','Menü'=>'Menú','Galeri'=>'Galería','Kariyer'=>'Carreras','İletişim'=>'Contacto',
            'Alışverişe Başla'=>'Empezar a comprar','Ne arıyorsunuz?'=>'¿Qué estás buscando?',
            'Kahve, tatlı, ürün...'=>'Café, postres, productos...','Ürün veya kategori ara'=>'Buscar productos o categorías',
            'KATEGORİLER'=>'CATEGORÍAS','Mağazalar'=>'Tiendas','Hesabım'=>'Mi cuenta',
            'Menüyü Keşfet'=>'Explorar el menú','Sana en yakın şubeyi bul'=>'Encuentra la tienda más cercana',
            'Tüm hakları saklıdır.'=>'Todos los derechos reservados.','Kullanım Koşulları'=>'Términos de uso',
            'Gizlilik Politikası'=>'Política de privacidad','Devamını Oku'=>'Leer más',
            'Tüm Yazılar'=>'Todas las publicaciones','Tümü'=>'Todo','Hikâyemiz'=>'Nuestra historia',
            'Her fincanda özen,'=>'Cuidado en cada taza,','her lokmada keyif.'=>'disfrute en cada bocado.',
            'Neler sunuyoruz?'=>'¿Qué ofrecemos?','Üç temel değerimiz'=>'Nuestros tres valores fundamentales',
            'Özenli Kahve'=>'Café elaborado con cuidado','Taze Tatlılar'=>'Postres frescos','Sıcak Atmosfer'=>'Ambiente cálido',
            'Mağazamızdan kareler'=>'Un vistazo a nuestro café','Bizi ziyaret edin'=>'Visítanos',
            'Kahve'=>'Café','Tatlı'=>'Postre','İyi Kahve'=>'Gran café','Tüm Menü'=>'Menú completo',
            'Sepetim'=>'Mi carrito','Ürünler'=>'Productos','Giriş'=>'Iniciar sesión','Hemen Katıl'=>'Únete ahora',
            'Teslimat'=>'Entrega','Menüyü aç'=>'Abrir menú','Menüyü kapat'=>'Cerrar menú',
            'Kapat'=>'Cerrar','Detaylar'=>'Detalles','Başvur'=>'Postular','Açık pozisyon yok.'=>'No hay puestos abiertos.',
            'Videolar'=>'Videos','Sayfa bulunamadı'=>'Página no encontrada','Ana sayfaya dön'=>'Volver al inicio',
            'Henüz video yok.'=>'Aún no hay videos.','İzle'=>'Ver','Henüz görsel yok.'=>'Aún no hay imágenes.',
            'Önerilenler'=>'Recomendados','İçecekler'=>'Bebidas','Kariyer fırsatları'=>'Oportunidades de carrera',
            'Yol tarifi'=>'Cómo llegar','Bilgi'=>'Info','İl seçin'=>'Elegir ciudad','Mağaza Ara'=>'Buscar tienda',
            'Sonuç bulunamadı.'=>'No se encontraron resultados.','Ürün Bilgisi'=>'Información del producto',
            'Değerlerimiz'=>'Nuestros valores','Kaliteli Kahve'=>'Café de calidad',
            'Tüm Menüyü Gör'=>'Ver el menú completo','Mila\'dan yazılar'=>'Historias de Mila',
            'Medya tarafından ❤️ ile hazırlandı.'=>'Preparado con ❤️ por los medios.',
            'Medya tarafından'=>'Preparado por los medios','ile yapıldı.'=>'con ❤️',
        ]);

        // Arabic
        $ar = array_merge($en, [
            'Kapalı'=>'مغلق','Favori kategorini seç'=>'اختر فئتك المفضلة',
            'Çok sevilenler'=>'المفضلة لدى العملاء','Neden Mila?'=>'لماذا ميلا؟',
            'Sipariş Ver'=>'اطلب الآن','Menüye Dön'=>'العودة إلى القائمة','Benzer ürünler'=>'قد يعجبك أيضاً',
            'Bize Ulaşın'=>'تواصل معنا','Kapımız açık.'=>'أبوابنا مفتوحة.',
            'Telefon'=>'الهاتف','E-posta'=>'البريد الإلكتروني','Çalışma Saatleri'=>'ساعات العمل',
            'Her gün'=>'كل يوم','Mesaj Gönder'=>'إرسال رسالة','İletişime Geç'=>'تواصل معنا',
            'Ana Sayfaya Dön'=>'العودة إلى الرئيسية','Menüyü Gör'=>'عرض القائمة',
            'MENÜ'=>'القائمة','HAKKIMIZDA'=>'من نحن','GALERİ'=>'المعرض','İLETİŞİM'=>'اتصل بنا',
            'KARİYER'=>'الوظائف','BLOG'=>'المدونة','Şubelerimiz'=>'فروعنا','Mağazalarımız'=>'متاجرنا',
            'Kahveler'=>'قهوة','Tatlılar'=>'حلويات','Yiyecekler'=>'طعام','Yardım'=>'مساعدة','Keşfet'=>'اكتشف',
            'Hızlı Bağlantılar'=>'روابط سريعة','Hakkımızda'=>'من نحن','Yasal'=>'قانوني',
            'Kategori'=>'الفئة','Fiyat'=>'السعر','Açıklama'=>'الوصف','Ara'=>'بحث',
            'Filtrele'=>'تصفية','Temizle'=>'مسح','Yükleniyor...'=>'جارٍ التحميل...',
            'Mesajınız alındı!'=>'تم استلام رسالتك!','Lütfen tekrar deneyin.'=>'يرجى المحاولة مرة أخرى.',
            'Ana Sayfa'=>'الرئيسية','Menü'=>'القائمة','Galeri'=>'المعرض','Kariyer'=>'الوظائف','İletişim'=>'اتصل بنا',
            'Alışverişe Başla'=>'ابدأ التسوق','Ne arıyorsunuz?'=>'ماذا تبحث عنه؟',
            'Kahve, tatlı, ürün...'=>'قهوة، حلويات، منتجات...','Ürün veya kategori ara'=>'البحث عن منتجات أو فئات',
            'KATEGORİLER'=>'الفئات','Mağazalar'=>'المتاجر','Hesabım'=>'حسابي',
            'Menüyü Keşfet'=>'استكشف القائمة','Sana en yakın şubeyi bul'=>'اعثر على أقرب فرع',
            'Tüm hakları saklıdır.'=>'جميع الحقوق محفوظة.','Kullanım Koşulları'=>'شروط الاستخدام',
            'Gizlilik Politikası'=>'سياسة الخصوصية','Devamını Oku'=>'اقرأ المزيد',
            'Tüm Yazılar'=>'جميع المقالات','Tümü'=>'الكل','Hikâyemiz'=>'قصتنا',
            'Her fincanda özen,'=>'عناية في كل فنجان،','her lokmada keyif.'=>'متعة في كل لقمة.',
            'Neler sunuyoruz?'=>'ماذا نقدم؟','Üç temel değerimiz'=>'قيمنا الأساسية الثلاث',
            'Özenli Kahve'=>'قهوة محضرة بعناية','Taze Tatlılar'=>'حلويات طازجة','Sıcak Atmosfer'=>'أجواء دافئة',
            'Mağazamızdan kareler'=>'لمحة من مقهانا','Bizi ziyaret edin'=>'قم بزيارتنا',
            'Kahve'=>'قهوة','Tatlı'=>'حلوى','İyi Kahve'=>'قهوة رائعة','Tüm Menü'=>'القائمة الكاملة',
            'Sepetim'=>'سلتي','Ürünler'=>'المنتجات','Giriş'=>'تسجيل الدخول','Hemen Katıl'=>'انضم الآن',
            'Teslimat'=>'التوصيل','Menüyü aç'=>'فتح القائمة','Menüyü kapat'=>'إغلاق القائمة',
            'Kapat'=>'إغلاق','Detaylar'=>'التفاصيل','Başvur'=>'تقديم','Açık pozisyon yok.'=>'لا توجد وظائف شاغرة.',
            'Videolar'=>'مقاطع الفيديو','Sayfa bulunamadı'=>'الصفحة غير موجودة','Ana sayfaya dön'=>'العودة إلى الرئيسية',
            'Henüz video yok.'=>'لا توجد مقاطع فيديو بعد.','İzle'=>'مشاهدة','Henüz görsel yok.'=>'لا توجد صور بعد.',
            'Önerilenler'=>'موصى به','İçecekler'=>'مشروبات','Kariyer fırsatları'=>'فرص العمل',
            'Yol tarifi'=>'الاتجاهات','Bilgi'=>'معلومات','İl seçin'=>'اختر المدينة','Mağaza Ara'=>'البحث عن متجر',
            'Sonuç bulunamadı.'=>'لم يتم العثور على نتائج.','Ürün Bilgisi'=>'معلومات المنتج',
            'Değerlerimiz'=>'قيمنا','Kaliteli Kahve'=>'قهوة عالية الجودة',
            'Tüm Menüyü Gör'=>'عرض القائمة الكاملة','Mila\'dan yazılar'=>'قصص من ميلا',
            'Medya tarafından ❤️ ile hazırlandı.'=>'أعده الإعلام بـ ❤️.',
            'Medya tarafından'=>'أعده الإعلام','ile yapıldı.'=>'بـ ❤️',
        ]);

        // Russian
        $ru = array_merge($en, [
            'Kapalı'=>'Закрыто','Favori kategorini seç'=>'Выберите любимую категорию',
            'Çok sevilenler'=>'Любимое клиентами','Neden Mila?'=>'Почему Mila?',
            'Sipariş Ver'=>'Заказать','Menüye Dön'=>'Назад в меню','Benzer ürünler'=>'Вам также может понравиться',
            'Bize Ulaşın'=>'Связаться с нами','Kapımız açık.'=>'Наши двери открыты.',
            'Telefon'=>'Телефон','E-posta'=>'Эл. почта','Çalışma Saatleri'=>'Часы работы',
            'Her gün'=>'Каждый день','Mesaj Gönder'=>'Отправить сообщение','İletişime Geç'=>'Связаться',
            'Ana Sayfaya Dön'=>'Вернуться на главную','Menüyü Gör'=>'Смотреть меню',
            'MENÜ'=>'МЕНЮ','HAKKIMIZDA'=>'О НАС','GALERİ'=>'ГАЛЕРЕЯ','İLETİŞİM'=>'КОНТАКТЫ',
            'KARİYER'=>'КАРЬЕРА','BLOG'=>'БЛОГ','Şubelerimiz'=>'Наши филиалы','Mağazalarımız'=>'Наши магазины',
            'Kahveler'=>'Кофе','Tatlılar'=>'Десерты','Yiyecekler'=>'Еда','Yardım'=>'Помощь','Keşfet'=>'Открыть',
            'Hızlı Bağlantılar'=>'Быстрые ссылки','Hakkımızda'=>'О нас','Yasal'=>'Юридическая информация',
            'Kategori'=>'Категория','Fiyat'=>'Цена','Açıklama'=>'Описание','Ara'=>'Поиск',
            'Filtrele'=>'Фильтр','Temizle'=>'Очистить','Yükleniyor...'=>'Загрузка...',
            'Mesajınız alındı!'=>'Ваше сообщение получено!','Lütfen tekrar deneyin.'=>'Пожалуйста, попробуйте ещё раз.',
            'Ana Sayfa'=>'Главная','Menü'=>'Меню','Galeri'=>'Галерея','Kariyer'=>'Карьера','İletişim'=>'Контакты',
            'Alışverişe Başla'=>'Начать покупки','Ne arıyorsunuz?'=>'Что вы ищете?',
            'Kahve, tatlı, ürün...'=>'Кофе, десерты, продукты...','Ürün veya kategori ara'=>'Искать продукты или категории',
            'KATEGORİLER'=>'КАТЕГОРИИ','Mağazalar'=>'Магазины','Hesabım'=>'Мой аккаунт',
            'Menüyü Keşfet'=>'Смотреть меню','Sana en yakın şubeyi bul'=>'Найдите ближайший филиал',
            'Tüm hakları saklıdır.'=>'Все права защищены.','Kullanım Koşulları'=>'Условия использования',
            'Gizlilik Politikası'=>'Политика конфиденциальности','Devamını Oku'=>'Читать далее',
            'Tüm Yazılar'=>'Все статьи','Tümü'=>'Все','Hikâyemiz'=>'Наша история',
            'Her fincanda özen,'=>'Забота в каждой чашке,','her lokmada keyif.'=>'удовольствие в каждом кусочке.',
            'Neler sunuyoruz?'=>'Что мы предлагаем?','Üç temel değerimiz'=>'Наши три основные ценности',
            'Özenli Kahve'=>'Кофе, приготовленный с заботой','Taze Tatlılar'=>'Свежие десерты','Sıcak Atmosfer'=>'Тёплая атмосфера',
            'Mağazamızdan kareler'=>'Моменты из нашего кафе','Bizi ziyaret edin'=>'Посетите нас',
            'Kahve'=>'Кофе','Tatlı'=>'Десерт','İyi Kahve'=>'Отличный кофе','Tüm Menü'=>'Полное меню',
            'Sepetim'=>'Моя корзина','Ürünler'=>'Продукты','Giriş'=>'Войти','Hemen Katıl'=>'Присоединиться',
            'Teslimat'=>'Доставка','Menüyü aç'=>'Открыть меню','Menüyü kapat'=>'Закрыть меню',
            'Kapat'=>'Закрыть','Detaylar'=>'Подробности','Başvur'=>'Подать заявку','Açık pozisyon yok.'=>'Нет открытых вакансий.',
            'Videolar'=>'Видео','Sayfa bulunamadı'=>'Страница не найдена','Ana sayfaya dön'=>'Вернуться на главную',
            'Henüz video yok.'=>'Пока нет видео.','İzle'=>'Смотреть','Henüz görsel yok.'=>'Пока нет изображений.',
            'Önerilenler'=>'Рекомендуемые','İçecekler'=>'Напитки','Kariyer fırsatları'=>'Карьерные возможности',
            'Yol tarifi'=>'Как добраться','Bilgi'=>'Инфо','İl seçin'=>'Выберите город','Mağaza Ara'=>'Найти магазин',
            'Sonuç bulunamadı.'=>'Ничего не найдено.','Ürün Bilgisi'=>'Информация о продукте',
            'Değerlerimiz'=>'Наши ценности','Kaliteli Kahve'=>'Качественный кофе',
            'Tüm Menüyü Gör'=>'Смотреть полное меню','Mila\'dan yazılar'=>'Истории от Mila',
            'Medya tarafından ❤️ ile hazırlandı.'=>'Подготовлено СМИ с ❤️.',
            'Medya tarafından'=>'Подготовлено СМИ','ile yapıldı.'=>'с ❤️',
        ]);

        // Chinese
        $zh = array_merge($en, [
            'Kapalı'=>'已关闭','Favori kategorini seç'=>'选择您喜欢的分类',
            'Çok sevilenler'=>'顾客最爱','Neden Mila?'=>'为什么选择 Mila？',
            'Sipariş Ver'=>'立即下单','Menüye Dön'=>'返回菜单','Benzer ürünler'=>'您可能还喜欢',
            'Bize Ulaşın'=>'联系我们','Kapımız açık.'=>'我们的大门敞开。',
            'Telefon'=>'电话','E-posta'=>'电子邮箱','Çalışma Saatleri'=>'营业时间',
            'Her gün'=>'每天','Mesaj Gönder'=>'发送消息','İletişime Geç'=>'联系我们',
            'Ana Sayfaya Dön'=>'返回首页','Menüyü Gör'=>'查看菜单',
            'MENÜ'=>'菜单','HAKKIMIZDA'=>'关于我们','GALERİ'=>'图库','İLETİŞİM'=>'联系我们',
            'KARİYER'=>'招聘','BLOG'=>'博客','Şubelerimiz'=>'我们的门店','Mağazalarımız'=>'我们的门店',
            'Kahveler'=>'咖啡','Tatlılar'=>'甜点','Yiyecekler'=>'食品','Yardım'=>'帮助','Keşfet'=>'探索',
            'Hızlı Bağlantılar'=>'快速链接','Hakkımızda'=>'关于我们','Yasal'=>'法律信息',
            'Kategori'=>'分类','Fiyat'=>'价格','Açıklama'=>'描述','Ara'=>'搜索',
            'Filtrele'=>'筛选','Temizle'=>'清除','Yükleniyor...'=>'加载中...',
            'Mesajınız alındı!'=>'您的消息已收到！','Lütfen tekrar deneyin.'=>'请重试。',
            'Ana Sayfa'=>'首页','Menü'=>'菜单','Galeri'=>'图库','Kariyer'=>'招聘','İletişim'=>'联系我们',
            'Alışverişe Başla'=>'开始购物','Ne arıyorsunuz?'=>'您在找什么？',
            'Kahve, tatlı, ürün...'=>'咖啡、甜点、产品...','Ürün veya kategori ara'=>'搜索产品或分类',
            'KATEGORİLER'=>'分类','Mağazalar'=>'门店','Hesabım'=>'我的账户',
            'Menüyü Keşfet'=>'探索菜单','Sana en yakın şubeyi bul'=>'查找最近的门店',
            'Tüm hakları saklıdır.'=>'版权所有。','Kullanım Koşulları'=>'使用条款',
            'Gizlilik Politikası'=>'隐私政策','Devamını Oku'=>'阅读更多',
            'Tüm Yazılar'=>'全部文章','Tümü'=>'全部','Hikâyemiz'=>'我们的故事',
            'Her fincanda özen,'=>'每一杯都充满用心，','her lokmada keyif.'=>'每一口都是享受。',
            'Neler sunuyoruz?'=>'我们提供什么？','Üç temel değerimiz'=>'我们的三大核心价值',
            'Özenli Kahve'=>'精心制作的咖啡','Taze Tatlılar'=>'新鲜甜点','Sıcak Atmosfer'=>'温馨氛围',
            'Mağazamızdan kareler'=>'咖啡馆一瞥','Bizi ziyaret edin'=>'欢迎光临',
            'Kahve'=>'咖啡','Tatlı'=>'甜点','İyi Kahve'=>'优质咖啡','Tüm Menü'=>'完整菜单',
            'Sepetim'=>'我的购物车','Ürünler'=>'产品','Giriş'=>'登录','Hemen Katıl'=>'立即加入',
            'Teslimat'=>'配送','Menüyü aç'=>'打开菜单','Menüyü kapat'=>'关闭菜单',
            'Kapat'=>'关闭','Detaylar'=>'详情','Başvur'=>'申请','Açık pozisyon yok.'=>'暂无空缺职位。',
            'Videolar'=>'视频','Sayfa bulunamadı'=>'页面未找到','Ana sayfaya dön'=>'返回首页',
            'Henüz video yok.'=>'暂无视频。','İzle'=>'观看','Henüz görsel yok.'=>'暂无图片。',
            'Önerilenler'=>'推荐','İçecekler'=>'饮品','Kariyer fırsatları'=>'职业机会',
            'Yol tarifi'=>'路线','Bilgi'=>'信息','İl seçin'=>'选择城市','Mağaza Ara'=>'搜索门店',
            'Sonuç bulunamadı.'=>'未找到结果。','Ürün Bilgisi'=>'产品信息',
            'Değerlerimiz'=>'我们的价值观','Kaliteli Kahve'=>'优质咖啡',
            'Tüm Menüyü Gör'=>'查看完整菜单','Mila\'dan yazılar'=>'来自 Mila 的故事',
            'Medya tarafından ❤️ ile hazırlandı.'=>'由媒体用 ❤️ 制作。',
            'Medya tarafından'=>'由媒体制作','ile yapıldı.'=>'用 ❤️',
        ]);

        // Japanese
        $ja = array_merge($en, [
            'Kapalı'=>'閉店','Favori kategorini seç'=>'お気に入りのカテゴリーを選ぶ',
            'Çok sevilenler'=>'人気商品','Neden Mila?'=>'なぜMila？',
            'Sipariş Ver'=>'注文する','Menüye Dön'=>'メニューに戻る','Benzer ürünler'=>'こちらもおすすめ',
            'Bize Ulaşın'=>'お問い合わせ','Kapımız açık.'=>'ドアは開いています。',
            'Telefon'=>'電話','E-posta'=>'メール','Çalışma Saatleri'=>'営業時間',
            'Her gün'=>'毎日','Mesaj Gönder'=>'メッセージを送信','İletişime Geç'=>'お問い合わせ',
            'Ana Sayfaya Dön'=>'ホームに戻る','Menüyü Gör'=>'メニューを見る',
            'MENÜ'=>'メニュー','HAKKIMIZDA'=>'私たちについて','GALERİ'=>'ギャラリー','İLETİŞİM'=>'お問い合わせ',
            'KARİYER'=>'採用情報','BLOG'=>'ブログ','Şubelerimiz'=>'店舗一覧','Mağazalarımız'=>'店舗一覧',
            'Kahveler'=>'コーヒー','Tatlılar'=>'デザート','Yiyecekler'=>'フード','Yardım'=>'ヘルプ','Keşfet'=>'発見',
            'Hızlı Bağlantılar'=>'クイックリンク','Hakkımızda'=>'私たちについて','Yasal'=>'法的情報',
            'Kategori'=>'カテゴリー','Fiyat'=>'価格','Açıklama'=>'説明','Ara'=>'検索',
            'Filtrele'=>'絞り込み','Temizle'=>'クリア','Yükleniyor...'=>'読み込み中...',
            'Mesajınız alındı!'=>'メッセージを受け取りました！','Lütfen tekrar deneyin.'=>'もう一度お試しください。',
            'Ana Sayfa'=>'ホーム','Menü'=>'メニュー','Galeri'=>'ギャラリー','Kariyer'=>'採用情報','İletişim'=>'お問い合わせ',
            'Alışverişe Başla'=>'ショッピングを始める','Ne arıyorsunuz?'=>'何をお探しですか？',
            'Kahve, tatlı, ürün...'=>'コーヒー、デザート、商品...','Ürün veya kategori ara'=>'商品またはカテゴリーを検索',
            'KATEGORİLER'=>'カテゴリー','Mağazalar'=>'店舗','Hesabım'=>'マイアカウント',
            'Menüyü Keşfet'=>'メニューを見る','Sana en yakın şubeyi bul'=>'最寄りの店舗を探す',
            'Tüm hakları saklıdır.'=>'全著作権所有。','Kullanım Koşulları'=>'利用規約',
            'Gizlilik Politikası'=>'プライバシーポリシー','Devamını Oku'=>'続きを読む',
            'Tüm Yazılar'=>'すべての記事','Tümü'=>'すべて','Hikâyemiz'=>'私たちのストーリー',
            'Her fincanda özen,'=>'一杯一杯に心を込めて、','her lokmada keyif.'=>'一口一口が喜び。',
            'Neler sunuyoruz?'=>'私たちが提供するもの','Üç temel değerimiz'=>'3つの基本価値観',
            'Özenli Kahve'=>'丁寧に淹れたコーヒー','Taze Tatlılar'=>'新鮮なデザート','Sıcak Atmosfer'=>'温かい雰囲気',
            'Mağazamızdan kareler'=>'お店の様子','Bizi ziyaret edin'=>'ご来店ください',
            'Kahve'=>'コーヒー','Tatlı'=>'デザート','İyi Kahve'=>'素晴らしいコーヒー','Tüm Menü'=>'全メニュー',
            'Sepetim'=>'カート','Ürünler'=>'商品','Giriş'=>'ログイン','Hemen Katıl'=>'今すぐ参加',
            'Teslimat'=>'デリバリー','Menüyü aç'=>'メニューを開く','Menüyü kapat'=>'メニューを閉じる',
            'Kapat'=>'閉じる','Detaylar'=>'詳細','Başvur'=>'応募','Açık pozisyon yok.'=>'募集中の職位はありません。',
            'Videolar'=>'動画','Sayfa bulunamadı'=>'ページが見つかりません','Ana sayfaya dön'=>'ホームに戻る',
            'Henüz video yok.'=>'動画はまだありません。','İzle'=>'視聴','Henüz görsel yok.'=>'画像はまだありません。',
            'Önerilenler'=>'おすすめ','İçecekler'=>'ドリンク','Kariyer fırsatları'=>'キャリア機会',
            'Yol tarifi'=>'道順','Bilgi'=>'情報','İl seçin'=>'都市を選択','Mağaza Ara'=>'店舗を探す',
            'Sonuç bulunamadı.'=>'結果が見つかりません。','Ürün Bilgisi'=>'商品情報',
            'Değerlerimiz'=>'私たちの価値観','Kaliteli Kahve'=>'高品質なコーヒー',
            'Tüm Menüyü Gör'=>'全メニューを見る','Mila\'dan yazılar'=>'Milaからのストーリー',
            'Medya tarafından ❤️ ile hazırlandı.'=>'メディアが❤️で制作。',
            'Medya tarafından'=>'メディア制作','ile yapıldı.'=>'❤️ で',
        ]);

        // Korean
        $ko = array_merge($en, [
            'Kapalı'=>'휴무','Favori kategorini seç'=>'좋아하는 카테고리를 선택하세요',
            'Çok sevilenler'=>'고객 인기','Neden Mila?'=>'왜 Mila인가요?',
            'Sipariş Ver'=>'주문하기','Menüye Dön'=>'메뉴로 돌아가기','Benzer ürünler'=>'이런 상품도 있어요',
            'Bize Ulaşın'=>'문의하기','Kapımız açık.'=>'문이 열려 있습니다.',
            'Telefon'=>'전화','E-posta'=>'이메일','Çalışma Saatleri'=>'영업시간',
            'Her gün'=>'매일','Mesaj Gönder'=>'메시지 보내기','İletişime Geç'=>'문의하기',
            'Ana Sayfaya Dön'=>'홈으로 돌아가기','Menüyü Gör'=>'메뉴 보기',
            'MENÜ'=>'메뉴','HAKKIMIZDA'=>'소개','GALERİ'=>'갤러리','İLETİŞİM'=>'연락처',
            'KARİYER'=>'채용','BLOG'=>'블로그','Şubelerimiz'=>'매장 안내','Mağazalarımız'=>'매장 안내',
            'Kahveler'=>'커피','Tatlılar'=>'디저트','Yiyecekler'=>'음식','Yardım'=>'도움말','Keşfet'=>'탐색',
            'Hızlı Bağlantılar'=>'빠른 링크','Hakkımızda'=>'소개','Yasal'=>'법적 고지',
            'Kategori'=>'카테고리','Fiyat'=>'가격','Açıklama'=>'설명','Ara'=>'검색',
            'Filtrele'=>'필터','Temizle'=>'지우기','Yükleniyor...'=>'로딩 중...',
            'Mesajınız alındı!'=>'메시지가 접수되었습니다!','Lütfen tekrar deneyin.'=>'다시 시도해 주세요.',
            'Ana Sayfa'=>'홈','Menü'=>'메뉴','Galeri'=>'갤러리','Kariyer'=>'채용','İletişim'=>'연락처',
            'Alışverişe Başla'=>'쇼핑 시작','Ne arıyorsunuz?'=>'무엇을 찾으시나요?',
            'Kahve, tatlı, ürün...'=>'커피, 디저트, 제품...','Ürün veya kategori ara'=>'제품 또는 카테고리 검색',
            'KATEGORİLER'=>'카테고리','Mağazalar'=>'매장','Hesabım'=>'내 계정',
            'Menüyü Keşfet'=>'메뉴 둘러보기','Sana en yakın şubeyi bul'=>'가장 가까운 매장 찾기',
            'Tüm hakları saklıdır.'=>'모든 권리 보유.','Kullanım Koşulları'=>'이용약관',
            'Gizlilik Politikası'=>'개인정보 처리방침','Devamını Oku'=>'더 읽기',
            'Tüm Yazılar'=>'모든 글','Tümü'=>'전체','Hikâyemiz'=>'우리의 이야기',
            'Her fincanda özen,'=>'한 잔 한 잔 정성을 담아,','her lokmada keyif.'=>'한 입 한 입 즐거움.',
            'Neler sunuyoruz?'=>'무엇을 제공하나요?','Üç temel değerimiz'=>'우리의 세 가지 핵심 가치',
            'Özenli Kahve'=>'정성껏 내린 커피','Taze Tatlılar'=>'신선한 디저트','Sıcak Atmosfer'=>'따뜻한 분위기',
            'Mağazamızdan kareler'=>'매장 모습','Bizi ziyaret edin'=>'방문해 주세요',
            'Kahve'=>'커피','Tatlı'=>'디저트','İyi Kahve'=>'훌륭한 커피','Tüm Menü'=>'전체 메뉴',
            'Sepetim'=>'장바구니','Ürünler'=>'제품','Giriş'=>'로그인','Hemen Katıl'=>'지금 가입',
            'Teslimat'=>'배달','Menüyü aç'=>'메뉴 열기','Menüyü kapat'=>'메뉴 닫기',
            'Kapat'=>'닫기','Detaylar'=>'상세','Başvur'=>'지원','Açık pozisyon yok.'=>'채용 중인 포지션이 없습니다.',
            'Videolar'=>'동영상','Sayfa bulunamadı'=>'페이지를 찾을 수 없음','Ana sayfaya dön'=>'홈으로 돌아가기',
            'Henüz video yok.'=>'아직 동영상이 없습니다.','İzle'=>'보기','Henüz görsel yok.'=>'아직 이미지가 없습니다.',
            'Önerilenler'=>'추천','İçecekler'=>'음료','Kariyer fırsatları'=>'채용 기회',
            'Yol tarifi'=>'길찾기','Bilgi'=>'정보','İl seçin'=>'도시 선택','Mağaza Ara'=>'매장 검색',
            'Sonuç bulunamadı.'=>'결과가 없습니다.','Ürün Bilgisi'=>'제품 정보',
            'Değerlerimiz'=>'우리의 가치','Kaliteli Kahve'=>'고품질 커피',
            'Tüm Menüyü Gör'=>'전체 메뉴 보기','Mila\'dan yazılar'=>'Mila의 이야기',
            'Medya tarafından ❤️ ile hazırlandı.'=>'미디어가 ❤️ 로 제작.',
            'Medya tarafından'=>'미디어 제작','ile yapıldı.'=>'❤️ 로',
        ]);

        // Portuguese + Italian + Dutch + Polish (shorter core sets, rest fall back to EN)
        $pt = array_merge($en, [
            'Ana Sayfa'=>'Início','Menü'=>'Menu','Hakkımızda'=>'Sobre nós','Galeri'=>'Galeria','Kariyer'=>'Carreiras',
            'İletişim'=>'Contato','Mağazalar'=>'Lojas','Ürünler'=>'Produtos','Ara'=>'Pesquisar','Sipariş Ver'=>'Pedir agora',
            'Devamını Oku'=>'Ler mais','Tümü'=>'Tudo','Bize Ulaşın'=>'Fale conosco','Menüyü Keşfet'=>'Explorar o menu',
            'Tüm Menü'=>'Menu completo','Kapalı'=>'Fechado','Yasal'=>'Legal','Kullanım Koşulları'=>'Termos de uso',
            'Gizlilik Politikası'=>'Política de privacidade','Tüm hakları saklıdır.'=>'Todos os direitos reservados.',
            'Gönder'=>'Enviar','Ad Soyad'=>'Nome completo','E-posta'=>'E-mail','Telefon'=>'Telefone','Mesaj'=>'Mensagem',
            'Çalışma Saatleri'=>'Horário de funcionamento','Adres'=>'Endereço','Ana sayfaya dön'=>'Voltar ao início',
            'Sayfa bulunamadı'=>'Página não encontrada','Kahve'=>'Café','Tatlı'=>'Sobremesa','Neden Mila?'=>'Por que a Mila?',
            'Hikâyemiz'=>'Nossa história','Bizi ziyaret edin'=>'Visite-nos','Teslimat'=>'Entrega',
            'Medya tarafından'=>'Preparado pela mídia','ile yapıldı.'=>'com ❤️',
        ]);
        $it = array_merge($en, [
            'Ana Sayfa'=>'Home','Menü'=>'Menu','Hakkımızda'=>'Chi siamo','Galeri'=>'Galleria','Kariyer'=>'Carriere',
            'İletişim'=>'Contatti','Mağazalar'=>'Negozi','Ürünler'=>'Prodotti','Ara'=>'Cerca','Sipariş Ver'=>'Ordina ora',
            'Devamını Oku'=>'Leggi di più','Tümü'=>'Tutto','Bize Ulaşın'=>'Contattaci','Menüyü Keşfet'=>'Esplora il menu',
            'Tüm Menü'=>'Menu completo','Kapalı'=>'Chiuso','Yasal'=>'Legale','Kullanım Koşulları'=>'Termini di utilizzo',
            'Gizlilik Politikası'=>'Informativa sulla privacy','Tüm hakları saklıdır.'=>'Tutti i diritti riservati.',
            'Gönder'=>'Invia','Ad Soyad'=>'Nome e cognome','E-posta'=>'E-mail','Telefon'=>'Telefono','Mesaj'=>'Messaggio',
            'Çalışma Saatleri'=>'Orari di apertura','Adres'=>'Indirizzo','Ana sayfaya dön'=>'Torna alla home',
            'Sayfa bulunamadı'=>'Pagina non trovata','Kahve'=>'Caffè','Tatlı'=>'Dolce','Neden Mila?'=>'Perché Mila?',
            'Hikâyemiz'=>'La nostra storia','Bizi ziyaret edin'=>'Vieni a trovarci','Teslimat'=>'Consegna',
            'Medya tarafından'=>'Preparato dai media','ile yapıldı.'=>'con ❤️',
        ]);
        $nl = array_merge($en, [
            'Ana Sayfa'=>'Home','Menü'=>'Menu','Hakkımızda'=>'Over ons','Galeri'=>'Galerie','Kariyer'=>'Carrière',
            'İletişim'=>'Contact','Mağazalar'=>'Winkels','Ürünler'=>'Producten','Ara'=>'Zoeken','Sipariş Ver'=>'Bestel nu',
            'Devamını Oku'=>'Lees meer','Tümü'=>'Alles','Bize Ulaşın'=>'Neem contact op','Menüyü Keşfet'=>'Ontdek het menu',
            'Tüm Menü'=>'Volledig menu','Kapalı'=>'Gesloten','Yasal'=>'Juridisch','Kullanım Koşulları'=>'Gebruiksvoorwaarden',
            'Gizlilik Politikası'=>'Privacybeleid','Tüm hakları saklıdır.'=>'Alle rechten voorbehouden.',
            'Kahve'=>'Koffie','Tatlı'=>'Dessert','Neden Mila?'=>'Waarom Mila?','Hikâyemiz'=>'Ons verhaal',
            'Bizi ziyaret edin'=>'Bezoek ons','Teslimat'=>'Bezorging',
            'Medya tarafından'=>'Gemaakt door de media','ile yapıldı.'=>'met ❤️',
        ]);
        $pl = array_merge($en, [
            'Ana Sayfa'=>'Strona główna','Menü'=>'Menu','Hakkımızda'=>'O nas','Galeri'=>'Galeria','Kariyer'=>'Kariera',
            'İletişim'=>'Kontakt','Mağazalar'=>'Sklepy','Ürünler'=>'Produkty','Ara'=>'Szukaj','Sipariş Ver'=>'Zamów teraz',
            'Devamını Oku'=>'Czytaj więcej','Tümü'=>'Wszystko','Bize Ulaşın'=>'Skontaktuj się','Menüyü Keşfet'=>'Odkryj menu',
            'Tüm Menü'=>'Pełne menu','Kapalı'=>'Zamknięte','Yasal'=>'Prawne','Kullanım Koşulları'=>'Warunki użytkowania',
            'Gizlilik Politikası'=>'Polityka prywatności','Tüm hakları saklıdır.'=>'Wszelkie prawa zastrzeżone.',
            'Kahve'=>'Kawa','Tatlı'=>'Deser','Neden Mila?'=>'Dlaczego Mila?','Hikâyemiz'=>'Nasza historia',
            'Bizi ziyaret edin'=>'Odwiedź nas','Teslimat'=>'Dostawa',
            'Medya tarafından'=>'Przygotowane przez media','ile yapıldı.'=>'z ❤️',
        ]);

        $maps = [
            'en' => $en,
            'fr' => $fr,
            'de' => $de,
            'es' => $es,
            'ar' => $ar,
            'ru' => $ru,
            'zh' => $zh,
            'ja' => $ja,
            'ko' => $ko,
            'pt' => $pt,
            'it' => $it,
            'nl' => $nl,
            'pl' => $pl,
        ];
    }

    $map = $maps[$lang] ?? $maps['en'];
    $html = strtr($html, $map);

    // Fix html lang attribute
    $html = preg_replace('/<html\s+lang="[^"]*"/i', '<html lang="' . htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') . '"', $html, 1);
    // Keep RTL for Arabic-family languages
    if (in_array($lang, ['ar', 'he', 'fa', 'ur'], true)) {
        if (stripos($html, ' dir=') === false) {
            $html = preg_replace('/<html\s+lang="[^"]*"/i', '<html lang="' . htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') . '" dir="rtl"', $html, 1);
        }
    }

    return $html;
}
if (!defined('MILA_OUTPUT_BUFFER_STARTED')) {
    define('MILA_OUTPUT_BUFFER_STARTED', true);
    ob_start('translateSiteOutput');
}

$dbHost='localhost'; $dbName='mila3afecomtr_mila_database'; $dbUser='mila3afecomtr_mila_database'; $dbPass='mila3afecomtr_mila_database';
$__local = __DIR__ . '/config.local.php';
if (is_file($__local)) { require $__local; }
try{ $pdo=new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",$dbUser,$dbPass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
catch(PDOException $e){
  if (!is_file(__DIR__ . '/install.lock') && is_file(__DIR__ . '/install.php')) {
    header('Location: /install');
    exit;
  }
  die('Veritabanı bağlantısı kurulamadı. /install sayfasını çalıştırın veya config.php / config.local.php bilgilerini kontrol edin.');
}

/* Announcement banner storage. Created automatically; existing data is untouched. */
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS announcements (
      id INT UNSIGNED NOT NULL AUTO_INCREMENT,
      content TEXT NOT NULL,
      bg_color VARCHAR(7) NOT NULL DEFAULT '#1B1319',
      text_color VARCHAR(7) NOT NULL DEFAULT '#FFFFFF',
      status TINYINT(1) NOT NULL DEFAULT 1,
      sort_order INT NOT NULL DEFAULT 0,
      created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (id), KEY idx_announcements_active (status, sort_order, id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (Throwable $e) { /* Do not interrupt the public site if table creation is not permitted. */ }

function getActiveAnnouncements(): array {
    global $pdo;
    try {
        return $pdo->query('SELECT id, content, bg_color, text_color FROM announcements WHERE status = 1 ORDER BY sort_order ASC, id DESC')->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        return [];
    }
}

function ensurePromoRibbonsTable(): void {
    global $pdo;
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS promo_ribbons (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            left_text VARCHAR(255) NOT NULL DEFAULT '',
            link_text VARCHAR(160) NOT NULL DEFAULT '',
            link_url VARCHAR(500) NOT NULL DEFAULT '#',
            left_bg VARCHAR(7) NOT NULL DEFAULT '#0B6B4F',
            left_text_color VARCHAR(7) NOT NULL DEFAULT '#FFFFFF',
            link_color VARCHAR(7) NOT NULL DEFAULT '#F5D76E',
            right_text TEXT NOT NULL,
            right_bg VARCHAR(7) NOT NULL DEFAULT '#F4F1EC',
            right_text_color VARCHAR(7) NOT NULL DEFAULT '#1B1319',
            show_left TINYINT(1) NOT NULL DEFAULT 1,
            show_close TINYINT(1) NOT NULL DEFAULT 1,
            link_new_tab TINYINT(1) NOT NULL DEFAULT 1,
            status TINYINT(1) NOT NULL DEFAULT 1,
            sort_order INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_promo_ribbons_active (status, sort_order, id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        // Migrate existing tables
        $cols = [];
        foreach ($pdo->query("SHOW COLUMNS FROM promo_ribbons") as $c) {
            $cols[strtolower($c['Field'])] = true;
        }
        if (!isset($cols['show_left'])) {
            $pdo->exec("ALTER TABLE promo_ribbons ADD COLUMN show_left TINYINT(1) NOT NULL DEFAULT 1 AFTER right_text_color");
        }
        if (!isset($cols['link_new_tab'])) {
            $pdo->exec("ALTER TABLE promo_ribbons ADD COLUMN link_new_tab TINYINT(1) NOT NULL DEFAULT 1 AFTER show_close");
        }
    } catch (Throwable $e) {}
}

function getActivePromoRibbons(): array {
    global $pdo;
    ensurePromoRibbonsTable();
    try {
        return $pdo->query('SELECT * FROM promo_ribbons WHERE status = 1 ORDER BY sort_order ASC, id DESC')->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (Throwable $e) {
        return [];
    }
}



/* Dynamic content translations: products, categories, sliders, blogs, pages,
   gallery, careers, navigation and settings. Existing Turkish data remains intact. */
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS content_translations (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      entity_type VARCHAR(60) NOT NULL,
      entity_id BIGINT NOT NULL,
      field_name VARCHAR(100) NOT NULL,
      lang CHAR(2) NOT NULL,
      field_value LONGTEXT NOT NULL,
      updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      UNIQUE KEY uq_content_translation (entity_type, entity_id, field_name, lang),
      KEY idx_content_translation_lookup (entity_type, entity_id, lang)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (Throwable $e) { /* A missing permission should not break the existing site. */ }
function contentText(string $type, int $id, string $field, $fallback=''): string {
    global $pdo;
    // Turkish = original. Other languages: try current lang, then English, then fallback.
    $lang = siteLang();
    if ($lang === 'tr' || $id < 0) return (string)$fallback;
    static $cache = [];
    $key = $type.'|'.$id.'|'.$field.'|'.$lang;
    if (!array_key_exists($key, $cache)) {
        $resolved = (string)$fallback;
        try {
            $st = $pdo->prepare('SELECT field_value FROM content_translations WHERE entity_type=? AND entity_id=? AND field_name=? AND lang=? LIMIT 1');
            // 1) current language
            $st->execute([$type, $id, $field, $lang]);
            $value = $st->fetchColumn();
            if ($value !== false && trim((string)$value) !== '') {
                $resolved = (string)$value;
            } elseif ($lang !== 'en') {
                // 2) English fallback
                $st->execute([$type, $id, $field, 'en']);
                $value = $st->fetchColumn();
                if ($value !== false && trim((string)$value) !== '') {
                    $resolved = (string)$value;
                }
            }
        } catch (Throwable $e) { /* keep fallback */ }
        $cache[$key] = $resolved;
    }
    return $cache[$key];
}
function saveContentTranslations(string $type, int $id, array $fields): void {
    global $pdo;
    if ($id < 0) return;
    $st=$pdo->prepare('INSERT INTO content_translations(entity_type,entity_id,field_name,lang,field_value) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE field_value=VALUES(field_value)');
    foreach ($fields as $field=>$value) {
        if (is_array($value) || is_object($value)) continue;
        $st->execute([$type,$id,(string)$field,'en',trim((string)$value)]);
    }
}
function translationInput(string $field, string $label, string $value='', bool $textarea=false, int $rows=3): string {
    $name='en_'.$field; $safe=e($value);
    if ($textarea) return '<label>'.e($label).' (English)<textarea name="'.e($name).'" rows="'.$rows.'">'.$safe.'</textarea></label>';
    return '<label>'.e($label).' (English)<input name="'.e($name).'" value="'.$safe.'"></label>';
}

/** Internal link attributes for SPA navigation (SEO-friendly full URLs kept). */
function spaAttrs(string $url = ''): string {
    $url = trim($url);
    if ($url === '' || $url === '#' || str_starts_with($url, 'http') || str_starts_with($url, 'mailto:') || str_starts_with($url, 'tel:')) {
        if ($url !== '' && (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'))) {
            $host = parse_url($url, PHP_URL_HOST);
            $here = parse_url(baseUrl('/'), PHP_URL_HOST);
            if ($host && $here && strcasecmp((string)$host, (string)$here) !== 0) {
                return '';
            }
        } elseif ($url !== '' && $url !== '#') {
            // relative ok
        } else {
            return $url === '#' ? '' : '';
        }
    }
    if (str_starts_with($url, '/admin')) return '';
    return ' data-spa';
}

function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
/** Byte-safe text trim without requiring ext-mbstring. */
function safeTruncate(string $text, int $max = 160, string $suffix = '…'): string {
    $text = trim(strip_tags($text));
    if ($text === '') return '';
    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $max, $suffix, 'UTF-8');
    }
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        if (mb_strlen($text, 'UTF-8') <= $max) return $text;
        return mb_substr($text, 0, max(0, $max - 1), 'UTF-8') . $suffix;
    }
    if (strlen($text) <= $max) return $text;
    return substr($text, 0, max(0, $max - 3)) . $suffix;
}
function adminRequired():void{if(empty($_SESSION['admin_id'])){header('Location:/admin/login');exit;}}
function settingRaw(string $key,string $default=''):string{global $pdo; static $cache=null; if($cache===null){$cache=[]; try{$rows=$pdo->query('SELECT setting_key,setting_value FROM settings')->fetchAll();foreach($rows as $r)$cache[$r['setting_key']]=$r['setting_value'];}catch(Throwable $x){}} return (string)($cache[$key]??$default);}
function setting(string $key,string $default=''):string{$base=settingRaw($key,$default); return siteLang()==='tr' ? $base : contentText('settings',0,$key,$base);}
function cleanPageUrl(string $url):string{
    if(preg_match('~^(/(?:admin/)?[A-Za-z0-9_-]+)\.php([?#].*)?$~i', $url, $m)){
        $blocked=['/contact-submit.php'];
        if(!in_array($m[1].'.php',$blocked,true)) $url = $m[1].($m[2]??'');
    }
    return localizeUrl($url);
}
function siteHeroImageUrl(): string {
    // Shared photographic banner used by all inner-page hero sections.
    return baseUrl('uploads/KGsFX.jpg');
}

function baseUrl(string $path=''):string{
    $path=trim($path);
    if($path==='') return '/';
    if(preg_match('~^(https?:)?//~i',$path) || str_starts_with($path,'data:')) return $path;
    return '/'.ltrim($path,'/');
}
function ensureNavigationTable():void{
    global $pdo;
    static $done=false; if($done)return; $done=true;
    try{
        $pdo->exec("CREATE TABLE IF NOT EXISTS navigation_items(
          id INT AUTO_INCREMENT PRIMARY KEY, area ENUM('header','footer') NOT NULL DEFAULT 'header',
          group_name VARCHAR(120) DEFAULT '', title VARCHAR(160) NOT NULL, url VARCHAR(500) NOT NULL,
          icon VARCHAR(80) DEFAULT '', target_blank TINYINT(1) NOT NULL DEFAULT 0, active TINYINT(1) NOT NULL DEFAULT 1,
          sort_order INT NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $n=(int)$pdo->query('SELECT COUNT(*) FROM navigation_items')->fetchColumn();
        if($n===0){
          $rows=[
            ['header','','Ana Sayfa','/', '',0,1,1],['header','','MENÜ','/menu','',0,1,2],['header','','HAKKIMIZDA','/hakkimizda','',0,1,3],['header','','BLOG','/blog','',0,1,4],['header','','GALERİ','/galeri','',0,1,5],['header','','KARİYER','/kariyer','',0,1,6],['header','','İLETİŞİM','/iletisim','',0,1,7],['header','','TESLİMAT','/teslimat','',0,1,8],
            ['footer','Hakkımızda','Ana Sayfa','/','',0,1,1],['footer','Hakkımızda','Hakkımızda','/hakkimizda','',0,1,2],['footer','Hakkımızda','Blog','/blog','',0,1,3],['footer','Hakkımızda','Galeri','/galeri','',0,1,4],['footer','Hakkımızda','Kariyer','/kariyer','',0,1,5],
            ['footer','Menü','Tüm Menü','/menu','',0,1,1],['footer','Menü','Kahveler','/menu','',0,1,2],['footer','Menü','Tatlılar','/menu','',0,1,3],['footer','Menü','Yiyecekler','/menu','',0,1,4],
            ['footer','İletişim','Bize Ulaşın','/iletisim','',0,1,1],['footer','İletişim','Mağazalarımız','/iletisim#subelerimiz','',0,1,2],['footer','İletişim','Yardım','/iletisim','',0,1,3],
            ['footer','Mila Delivery','Teslimat','/teslimat','',0,1,1],['footer','Mila Delivery','Yemeksepeti','#','',1,1,2],['footer','Mila Delivery','Getir','#','',1,1,3],
            ['footer','Yasal','Kullanım Koşulları','/kullanim-kosullari','',0,1,1],['footer','Yasal','Gizlilik Politikası','/gizlilik','',0,1,2]
          ];
          $st=$pdo->prepare('INSERT INTO navigation_items(area,group_name,title,url,icon,target_blank,active,sort_order) VALUES(?,?,?,?,?,?,?,?)');
          foreach($rows as $r)$st->execute($r);
        }
      }catch(Throwable $e){}
}
ensureNavigationTable();
ensureDeliveryPartnersTable();
ensureProductOrderLinksTable();
ensureAdminsSchema();
ensureActivityLogTable();
function currentUrl():string{
    $uri=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH) ?: '/';
    return baseUrl(ltrim($uri,'/'));
}
function slugify(string $text):string{
    $text=trim($text);
    $map=['ş'=>'s','Ş'=>'s','ı'=>'i','İ'=>'i','ğ'=>'g','Ğ'=>'g','ü'=>'u','Ü'=>'u','ö'=>'o','Ö'=>'o','ç'=>'c','Ç'=>'c'];
    $text=strtr($text,$map);
    $text=iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$text) ?: $text;
    $text=strtolower($text);
    $text=preg_replace('/[^a-z0-9]+/','-', $text);
    return trim((string)$text,'-') ?: 'urun';
}

function uploadFile(string $field,string $folder):?string{if(empty($_FILES[$field])||$_FILES[$field]['error']===UPLOAD_ERR_NO_FILE)return null;if($_FILES[$field]['error']!==UPLOAD_ERR_OK)return null;$allowed=['jpg','jpeg','png','webp','gif','svg'];$ext=strtolower(pathinfo($_FILES[$field]['name'],PATHINFO_EXTENSION));if(!in_array($ext,$allowed,true))return null;$name=uniqid('',true).'.'.$ext;$dir=__DIR__.'/uploads/'.$folder;if(!is_dir($dir))mkdir($dir,0775,true);if(move_uploaded_file($_FILES[$field]['tmp_name'],$dir.'/'.$name))return 'uploads/'.$folder.'/'.$name;return null;}
function deleteFile(?string $path):void{if($path && str_starts_with($path,'uploads/') && is_file(__DIR__.'/'.$path))@unlink(__DIR__.'/'.$path);}


/* ===================== SEO helpers ===================== */
function siteOrigin(): string {
    static $origin = null;
    if ($origin !== null) return $origin;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (string)$_SERVER['SERVER_PORT'] === '443')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $origin = $scheme . '://' . $host;
    return $origin;
}

function absoluteUrl(string $path = '/'): string {
    if ($path === '' || $path === '/') {
        return siteOrigin() . '/';
    }
    if (preg_match('~^https?://~i', $path)) {
        return $path;
    }
    return siteOrigin() . '/' . ltrim($path, '/');
}

/** Absolute canonical URL for the current request (path only, no query noise except needed). */
function seoCanonicalUrl(): string {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = rtrim($path, '/') ?: '/';
    return absoluteUrl($path === '/' ? '/' : $path);
}

/** Build alternate language absolute URLs for hreflang. */
function seoAlternateUrls(): array {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $out = ['tr' => absoluteUrl($path), 'en' => absoluteUrl($path)];
    $routes = pageRoutes();
    $norm = rtrim($path, '/') ?: '/';

    foreach ($routes as $key => $langs) {
        foreach ($langs as $lp) {
            $lpn = rtrim($lp, '/') ?: '/';
            if ($norm === $lpn) {
                $out['tr'] = absoluteUrl(langPath($key, 'tr'));
                $out['en'] = absoluteUrl(langPath($key, 'en'));
                return $out;
            }
        }
    }
    if (preg_match('~^/(?:product|urun)/([^/]+)/?$~', $path, $m)) {
        $out['tr'] = absoluteUrl('/urun/' . $m[1]);
        $out['en'] = absoluteUrl('/product/' . $m[1]);
        return $out;
    }
    if (preg_match('~^/(?:blog/kategori|blogs/category)/([^/]+)/?$~', $path, $m)) {
        $out['tr'] = absoluteUrl('/blog/kategori/' . $m[1]);
        $out['en'] = absoluteUrl('/blogs/category/' . $m[1]);
        return $out;
    }
    return $out;
}

function seoContactBits(): array {
    global $pdo;
    $phone = $email = $address = '';
    try {
        foreach ($pdo->query("SELECT type, value FROM contact_items ORDER BY sort_order, id") as $row) {
            if ($row['type'] === 'phone' && $phone === '') $phone = (string)$row['value'];
            if ($row['type'] === 'email' && $email === '') $email = (string)$row['value'];
            if ($row['type'] === 'address' && $address === '') $address = (string)$row['value'];
        }
    } catch (Throwable $e) {}
    if ($address === '') $address = settingRaw('address', 'Osmangazi Mah., 617. Sok. No:1A, Bayraklı/İzmir');
    return compact('phone', 'email', 'address');
}

/** Default Organization + Cafe JSON-LD graph. */
function seoDefaultJsonLd(array $extra = []): array {
    $siteName = setting('site_name', 'Mila Patisserie & Cafe');
    $desc = setting('description', 'Mila Patisserie & Cafe - Kahve, pasta, tatlı ve keyifli anlar.');
    $logo = settingRaw('logo', '');
    $bits = seoContactBits();
    $sameAs = [];
    global $pdo;
    try {
        foreach ($pdo->query("SELECT url FROM social_links ORDER BY sort_order, id") as $s) {
            if (!empty($s['url'])) $sameAs[] = $s['url'];
        }
    } catch (Throwable $e) {}

    $org = [
        '@type' => ['CafeOrCoffeeShop', 'Bakery', 'LocalBusiness'],
        '@id' => siteOrigin() . '/#business',
        'name' => $siteName,
        'url' => siteOrigin() . '/',
        'description' => $desc,
        'image' => $logo ? absoluteUrl($logo) : null,
        'logo' => $logo ? absoluteUrl($logo) : null,
        'telephone' => $bits['phone'] ?: null,
        'email' => $bits['email'] ?: null,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $bits['address'],
            'addressLocality' => 'Bayraklı',
            'addressRegion' => 'İzmir',
            'addressCountry' => 'TR',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => '38.4622',
            'longitude' => '27.1780',
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],
                'opens' => '06:00',
                'closes' => '00:00',
            ],
        ],
        'servesCuisine' => ['Coffee', 'Turkish', 'Dessert', 'Patisserie'],
        'priceRange' => '$$',
        'sameAs' => $sameAs ?: null,
        'areaServed' => [
            '@type' => 'City',
            'name' => 'İzmir',
        ],
    ];
    // strip nulls
    $org = array_filter($org, static fn($v) => $v !== null && $v !== '');

    $website = [
        '@type' => 'WebSite',
        '@id' => siteOrigin() . '/#website',
        'url' => siteOrigin() . '/',
        'name' => $siteName,
        'description' => $desc,
        'publisher' => ['@id' => siteOrigin() . '/#business'],
        'inLanguage' => ['tr-TR', 'en'],
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => siteOrigin() . '/menu?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];

    $graph = [$org, $website];
    foreach ($extra as $node) {
        if (is_array($node)) $graph[] = $node;
    }
    return [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
}

function seoRenderJsonLd(?array $extraNodes = null): string {
    $data = seoDefaultJsonLd($extraNodes ?? []);
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
}

function seoPageKeywords(string $fallback = ''): string {
    $base = [
        'tr' => 'mila cafe, mila patisserie, bayraklı cafe, izmir kahve, izmir tatlı, bayraklı pastane, mila boyoz, izmir pasta, kahve dükkanı bayraklı',
        'en' => 'mila cafe, mila patisserie, bayrakli cafe, izmir coffee, izmir dessert, pastry shop izmir, coffee shop bayrakli',
    ];
    $lang = siteLang();
    $kw = $base[$lang] ?? $base['tr'];
    if ($fallback !== '') $kw = $fallback . ', ' . $kw;
    return $kw;
}


/**
 * Format a date as Turkish day + month name + year, e.g. "22 kasım 2026"
 */
function formatTurkishDate(?string $datetime): string {
    if ($datetime === null || $datetime === '') {
        $datetime = 'now';
    }
    $ts = strtotime($datetime);
    if ($ts === false) {
        return '';
    }
    $months = [
        1 => 'ocak', 2 => 'şubat', 3 => 'mart', 4 => 'nisan',
        5 => 'mayıs', 6 => 'haziran', 7 => 'temmuz', 8 => 'ağustos',
        9 => 'eylül', 10 => 'ekim', 11 => 'kasım', 12 => 'aralık',
    ];
    $day = (int)date('j', $ts);
    $month = $months[(int)date('n', $ts)] ?? date('m', $ts);
    $year = date('Y', $ts);
    return $day . ' ' . $month . ' ' . $year;
}

/**
 * Get the (first) admin username for display on public pages (legacy helper).
 */
function siteAdminUsername(): string {
    $a = getAdminById(0, true);
    return $a['username'] ?? 'MilaAdmin';
}

/** Public author URL: /yazar/Username (TR) or /author/Username (EN + others). */
function authorUrl(string $username, ?string $lang = null): string {
    $lang = $lang ?? siteLang();
    $username = rawurlencode(trim($username));
    if ($username === '') return blogListUrl();
    return ($lang === 'tr' ? '/yazar/' : '/author/') . $username;
}

/** Fetch admin by id (or first active if $first=true and id=0). */
function getAdminById(int $id, bool $first = false): ?array {
    global $pdo;
    ensureAdminsSchema();
ensureActivityLogTable();
    try {
        if ($first || $id <= 0) {
            $st = $pdo->query("SELECT * FROM admins WHERE active=1 ORDER BY is_super DESC, id ASC LIMIT 1");
            $row = $st->fetch();
            return $row ?: null;
        }
        $st = $pdo->prepare("SELECT * FROM admins WHERE id=? LIMIT 1");
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

/** Fetch active admin by username (case-insensitive). */
function getAdminByUsername(string $username): ?array {
    global $pdo;
    ensureAdminsSchema();
ensureActivityLogTable();
    $username = trim($username);
    if ($username === '') return null;
    try {
        $st = $pdo->prepare("SELECT * FROM admins WHERE LOWER(username)=LOWER(?) AND active=1 LIMIT 1");
        $st->execute([$username]);
        $row = $st->fetch();
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

/** Display name for an admin row (falls back to username). */
function adminDisplayName(?array $admin): string {
    if (!$admin) return '';
    $dn = trim((string)($admin['display_name'] ?? ''));
    return $dn !== '' ? $dn : (string)($admin['username'] ?? '');
}

/** Resolve author for a blog row (uses author_id, else first admin). */
function getBlogAuthor(array $blog): ?array {
    $aid = (int)($blog['author_id'] ?? 0);
    if ($aid > 0) {
        $a = getAdminById($aid);
        if ($a && !empty($a['active'])) return $a;
    }
    return getAdminById(0, true);
}

/** Currently logged-in admin row or null. */
function currentAdmin(): ?array {
    if (empty($_SESSION['admin_id'])) return null;
    return getAdminById((int)$_SESSION['admin_id']);
}

/** Whether current admin is super (can manage other admins). */
function isSuperAdmin(): bool {
    $a = currentAdmin();
    return $a && !empty($a['is_super']);
}

/** Create a one-time password-reset token (1 hour). Returns plain token or null. */
function createPasswordResetToken(int $adminId): ?string {
    global $pdo;
    ensureAdminsSchema();
ensureActivityLogTable();
    try {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600);
        $pdo->prepare('DELETE FROM password_resets WHERE admin_id=? OR expires_at < NOW()')->execute([$adminId]);
        $pdo->prepare('INSERT INTO password_resets(admin_id, token, expires_at) VALUES(?,?,?)')
            ->execute([$adminId, $token, $expires]);
        return $token;
    } catch (Throwable $e) {
        return null;
    }
}

/** Validate reset token; returns admin row or null. */
function validatePasswordResetToken(string $token): ?array {
    global $pdo;
    ensureAdminsSchema();
ensureActivityLogTable();
    $token = trim($token);
    if ($token === '' || strlen($token) < 32) return null;
    try {
        $st = $pdo->prepare("SELECT pr.id AS reset_id, a.* FROM password_resets pr
            INNER JOIN admins a ON a.id=pr.admin_id
            WHERE pr.token=? AND pr.used=0 AND pr.expires_at > NOW() AND a.active=1 LIMIT 1");
        $st->execute([$token]);
        return $st->fetch() ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

/** Mark token used after successful reset. */
function markPasswordResetUsed(int $resetId): void {
    global $pdo;
    try {
        $pdo->prepare('UPDATE password_resets SET used=1 WHERE id=?')->execute([$resetId]);
    } catch (Throwable $e) {}
}
