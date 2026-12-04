<?php
require_once __DIR__ . '/../config.php';
if (!isset($pageTitle)) {
    $pageTitle = setting('site_name', 'Mila Patisserie & Cafe');
}
if (!isset($activePage)) {
    $activePage = '';
}
$siteName = setting('site_name', 'Mila Patisserie & Cafe');
$logo = setting('logo');
$favicon = setting('favicon');
$headerLinks = [];
try {
    $headerLinks = $pdo->query("SELECT * FROM navigation_items WHERE area='header' AND active=1 ORDER BY sort_order, id")->fetchAll();
} catch (Throwable $e) {}
if (!$headerLinks) {
    $headerLinks = [
        ['title' => 'Ana Sayfa', 'url' => '/', 'target_blank' => 0],
        ['title' => 'Menü', 'url' => '/menu', 'target_blank' => 0],
        ['title' => 'Hakkımızda', 'url' => '/hakkimizda', 'target_blank' => 0],
        ['title' => 'Blog', 'url' => '/blog', 'target_blank' => 0],
        ['title' => 'Galeri', 'url' => '/galeri', 'target_blank' => 0],
        ['title' => 'Kariyer', 'url' => '/kariyer', 'target_blank' => 0],
        ['title' => 'İletişim', 'url' => '/iletisim', 'target_blank' => 0],
    ];
}
$headerCats = [];
try {
    $headerCats = $pdo->query("SELECT id, name FROM categories ORDER BY sort_order, id LIMIT 12")->fetchAll();
} catch (Throwable $e) {}

function navIsActive(string $url, string $activePage): bool
{
    $path = parse_url($url, PHP_URL_PATH) ?: $url;
    $map = [
        '/' => 'home',
        '/menu' => 'menu',
        '/products' => 'products', '/urunler' => 'products',
        '/about' => 'about', '/hakkimizda' => 'about',
        '/blogs' => 'blog', '/blog' => 'blog',
        '/gallery' => 'gallery', '/galeri' => 'gallery',
        '/career' => 'career', '/kariyer' => 'career',
        '/contact' => 'contact', '/iletisim' => 'contact',
        '/delivery' => 'delivery', '/teslimat' => 'delivery',
        '/videos' => 'videos', '/videolar' => 'videos',
        '/terms' => 'terms', '/kullanim-kosullari' => 'terms',
        '/privacy' => 'privacy', '/gizlilik' => 'privacy',
    ];
    return ($map[$path] ?? '') === $activePage;
}
?>
<?php
  $seoDesc = $metaDescription ?? setting('description', 'Mila Patisserie & Cafe - Kahve, pasta, tatlı ve keyifli anlar.');
  $seoTitle = trim((string)$pageTitle);
  $seoFullTitle = ($seoTitle !== '' && stripos($seoTitle, $siteName) === false)
      ? ($seoTitle . ' | ' . $siteName)
      : ($seoTitle !== '' ? $seoTitle : $siteName);
  $seoCanonical = !empty($canonicalUrl) ? absoluteUrl((string)$canonicalUrl) : seoCanonicalUrl();
  $seoAlts = seoAlternateUrls();
  $seoOgImage = !empty($ogImage) ? absoluteUrl((string)$ogImage) : (settingRaw('logo') ? absoluteUrl(settingRaw('logo')) : '');
  $seoOgType = $ogType ?? 'website';
  $seoRobots = $metaRobots ?? 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1';
  $seoKeywords = $metaKeywords ?? seoPageKeywords();
  $curLang = siteLang();
  $seoLocale = $curLang === 'en' ? 'en_US' : ($curLang === 'tr' ? 'tr_TR' : $curLang);
  $seoLocaleAlt = $curLang === 'en' ? 'tr_TR' : 'en_US';
  $seoJsonExtra = $seoSchema ?? [];
?>
<!DOCTYPE html>
<html lang="<?= e(siteLang()) ?>"<?= in_array(siteLang(), ['ar','he','fa','ur'], true) ? ' dir="rtl"' : '' ?>>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= e($seoFullTitle) ?></title>
  <meta name="description" content="<?= e($seoDesc) ?>">
  <meta name="keywords" content="<?= e($seoKeywords) ?>">
  <meta name="robots" content="<?= e($seoRobots) ?>">
  <meta name="googlebot" content="<?= e($seoRobots) ?>">
  <meta name="author" content="<?= e($siteName) ?>">
  <meta name="theme-color" content="#111111">
  <meta name="format-detection" content="telephone=yes">
  <link rel="canonical" href="<?= e($seoCanonical) ?>">
  <link rel="alternate" hreflang="tr" href="<?= e($seoAlts['tr']) ?>">
  <link rel="alternate" hreflang="en" href="<?= e($seoAlts['en']) ?>">
  <link rel="alternate" hreflang="x-default" href="<?= e($seoAlts['tr']) ?>">

  <meta property="og:type" content="<?= e($seoOgType) ?>">
  <meta property="og:locale" content="<?= e($seoLocale) ?>">
  <meta property="og:locale:alternate" content="<?= e($seoLocaleAlt) ?>">
  <meta property="og:site_name" content="<?= e($siteName) ?>">
  <meta property="og:title" content="<?= e($seoFullTitle) ?>">
  <meta property="og:description" content="<?= e($seoDesc) ?>">
  <meta property="og:url" content="<?= e($seoCanonical) ?>">
  <?php if ($seoOgImage): ?>
  <meta property="og:image" content="<?= e($seoOgImage) ?>">
  <meta property="og:image:alt" content="<?= e($siteName) ?>">
  <?php endif; ?>

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($seoFullTitle) ?>">
  <meta name="twitter:description" content="<?= e($seoDesc) ?>">
  <?php if ($seoOgImage): ?>
  <meta name="twitter:image" content="<?= e($seoOgImage) ?>">
  <?php endif; ?>

  <?php if ($favicon): ?>
  <link rel="icon" href="<?= e(baseUrl($favicon)) ?>">
  <link rel="apple-touch-icon" href="<?= e(baseUrl($favicon)) ?>">
  <?php endif; ?>

  <?= seoRenderJsonLd(is_array($seoJsonExtra) ? $seoJsonExtra : []) ?>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:ital,wght@0,400;0,600;0,700;1,400&family=Source+Serif+4:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="stylesheet" href="/theme/css/style.css">
  <link rel="stylesheet" href="/theme/css/hjmkajjzjasa.css">
</head>
<body>
<div class="site-progress" id="siteProgress"></div>


<?php
$__promoRibbons = function_exists('getActivePromoRibbons') ? getActivePromoRibbons() : [];
foreach ($__promoRibbons as $ribbon):
  $rid = (int)$ribbon['id'];
  $showClose = !empty($ribbon['show_close']);
  $showLeft = !isset($ribbon['show_left']) || !empty($ribbon['show_left']);
  $linkNewTab = !isset($ribbon['link_new_tab']) || !empty($ribbon['link_new_tab']);
  $leftText = (string)($ribbon['left_text'] ?? '');
  $linkText = (string)($ribbon['link_text'] ?? '');
  $linkUrl = trim((string)($ribbon['link_url'] ?? '#'));
  $rightText = (string)($ribbon['right_text'] ?? '');
  // Allow limited HTML in right text
  $rightSafe = strip_tags($rightText, '<strong><b><em><span><br><i><u>');
  $linkAttrs = '';
  if ($linkNewTab) {
    $linkAttrs = ' target="_blank" rel="noopener noreferrer"';
  } elseif (!str_starts_with($linkUrl, 'http')) {
    $linkAttrs = ' data-spa';
  }
?>
<div class="promo-ribbon<?= $showLeft ? '' : ' promo-ribbon--no-left' ?>" data-ribbon-id="<?= $rid ?>" role="region" aria-label="Duyuru"
     style="--pr-left-bg:<?= e($ribbon['left_bg'] ?? '#0B6B4F') ?>;--pr-left-fg:<?= e($ribbon['left_text_color'] ?? '#fff') ?>;--pr-link:<?= e($ribbon['link_color'] ?? '#F5D76E') ?>;--pr-right-bg:<?= e($ribbon['right_bg'] ?? '#F4F1EC') ?>;--pr-right-fg:<?= e($ribbon['right_text_color'] ?? '#1B1319') ?>;">
  <div class="promo-ribbon-inner">
    <?php if ($showLeft): ?>
    <div class="promo-ribbon-left">
      <div class="promo-ribbon-left-content">
        <?php if ($leftText !== ''): ?><span class="promo-ribbon-left-text"><?= e($leftText) ?></span><?php endif; ?>
        <?php if ($linkText !== ''): ?>
          <a class="promo-ribbon-link" href="<?= e($linkUrl !== '' ? $linkUrl : '#') ?>"<?= $linkAttrs ?>><?= e($linkText) ?></a>
        <?php endif; ?>
      </div>
      <span class="promo-ribbon-tip" aria-hidden="true"></span>
    </div>
    <?php endif; ?>
    <div class="promo-ribbon-right">
      <div class="promo-ribbon-right-text"><?= $rightSafe ?></div>
      <?php if ($showClose): ?>
        <button type="button" class="promo-ribbon-close" aria-label="Kapat" data-ribbon-close="<?= $rid ?>">
          <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?php foreach (getActiveAnnouncements() as $announcement): ?>
<div class="s_headline oe_no_drop_above o_colored_level o_cc o_cc5 pt4 pb4">
  <div style="text-align:center;background:<?= e($announcement['bg_color']) ?>;color:<?= e($announcement['text_color']) ?>;font-size:18px;">
    <small><?= e($announcement['content']) ?></small>
  </div>
</div>
<?php endforeach; ?>
<header class="sbx-header" id="siteHeader">
  <div class="sbx-header-inner">
    <div class="sbx-header-left">
        
      <?php if ($logo): ?>
        <a href="/" class="hnkmmazkka" style="background-image: url('<?=e(baseUrl($logo))?>');" aria-label="Logo" alt="<?=e($siteName)?>" title="<?=e($siteName)?>" data-spa></a>
      <?php else: ?>
        <span class="brand-wordmark"><?=e($siteName)?></span>
      <?php endif; ?>
      
      <nav class="sbx-nav" aria-label="Ana menü">
        <?php foreach ($headerLinks as $link):
            $u = cleanPageUrl((string)($link['url'] ?? '#'));
        ?>
          <a class="sbx-nav-link <?= navIsActive($u, $activePage) ? 'is-active' : '' ?>"
             href="<?= e($u) ?>" data-spa
             <?= !empty($link['target_blank']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
            <?php if (!empty($link['icon'])): ?><i class="<?= e($link['icon']) ?>" aria-hidden="true"></i> <?php endif; ?>
            <?= e(contentText('navigation_items',(int)($link['id']??0),'title',$link['title'])) ?>
          </a>
        <?php endforeach; ?>
      </nav>
    </div>
    <div class="sbx-header-right">
      
      <button class="sbx-icon-btn" id="searchToggle" type="button" aria-label="<?= e(t('Ara')) ?>">
        <i class="fa-solid fa-magnifying-glass"></i>
      </button>
      <a class="sbx-btn sbx-btn-outline desktop-only" href="https://www.shopier.com/b/login?redirect=guest_to_account&shop=milacafepatisserie">
        <?= e(t('Giriş')) ?>
      </a>
      <a class="sbx-btn sbx-btn-dark desktop-only" href="https://hesap.milacafe.com.tr/web/login" target="_blank" rel="noopener">
        <?= e(t('Hemen Katıl')) ?>
      </a>
      <a class="sbx-btn sbx-btn-dark desktop-only" href="https://www.shopier.com/milacafepatisserie" target="_blank" rel="noopener">
        <?= e(t('Alışverişe Başla')) ?> <i class="fa-solid fa-arrow-right"></i>
      </a>
      <button class="sbx-burger" id="mobileToggle" type="button" aria-label="<?= e(t('Menüyü aç')) ?>" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>

  <div class="sbx-search" id="searchPanel" role="dialog" aria-modal="true" aria-label="<?= e(t('Ara')) ?>">
    <button type="button" class="sbx-search-close" id="searchClose" aria-label="<?= e(t('Kapat')) ?>"><i class="fa-solid fa-xmark"></i></button>
    <form action="<?= e(langPath('menu')) ?>" method="get" class="sbx-search-form">
      <label for="siteSearch"><?= e(t('Ne arıyorsunuz?')) ?></label>
      <div class="sbx-search-row">
        <input id="siteSearch" name="q" type="search" placeholder="<?= e(t('Kahve, tatlı, ürün...')) ?>" autocomplete="off">
        <button class="sbx-zakvork-search" type="submit" aria-label="<?= e(t('Ara')) ?>"><i class="fa-solid fa-arrow-right"></i></button>
      </div>
    </form>
  </div>
</header>

<div class="sbx-drawer" id="mobileDrawer" aria-hidden="true">
  <div class="sbx-drawer-head">
    <a href="/" class="sbx-drawer-brand" data-spa><?= e($siteName) ?></a>
    <button type="button" id="mobileClose" aria-label="<?= e(t('Menüyü kapat')) ?>"><i class="fa-solid fa-xmark"></i></button>
  </div>
  <form class="sbx-drawer-search" action="<?= e(langPath('menu')) ?>" method="get">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input name="q" type="search" placeholder="<?= e(t('Ürün veya kategori ara')) ?>">
  </form>
  <nav class="sbx-drawer-nav">
    <?php foreach ($headerLinks as $link):
        $u = cleanPageUrl((string)($link['url'] ?? '#'));
    ?>
      <a href="<?= e($u) ?>" data-spa><?php if (!empty($link['icon'])): ?><i class="<?= e($link['icon']) ?>" aria-hidden="true"></i> <?php endif; ?><?= e(contentText('navigation_items',(int)($link['id']??0),'title',$link['title'])) ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="sbx-drawer-actions">
    <a class="sbx-btn sbx-btn-outline" href="<?= e(langPath('stores')) ?>" data-spa><i class="fa-solid fa-location-dot"></i> <?= e(t('Mağazalar')) ?></a>
    <a class="sbx-btn sbx-btn-dark" href="https://www.shopier.com/milacafepatisserie" target="_blank"><?= e(t('Hemen Katıl')) ?></a>
    <a class="sbx-btn sbx-btn-green" href="https://www.shopier.com/milacafepatisserie" target="_blank"><?= e(t('Alışverişe Başla')) ?></a>
  </div>
</div>
<div class="sbx-backdrop" id="mobileBackdrop"></div>
<main id="pageContent">
