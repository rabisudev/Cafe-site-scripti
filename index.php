<?php
require_once __DIR__ . '/config.php';
$pageTitle = setting('site_name', 'Mila Patisserie & Cafe');
$activePage = 'home';
$metaDescription = setting('description', 'İzmir Bayraklı\'da Mila Cafe & Patisserie: taze kahve, pasta, tatlı ve sıcak atmosfer.');
$metaKeywords = function_exists('seoPageKeywords') ? seoPageKeywords('izmir cafe, bayraklı kahve, mila patisserie menü') : '';
$ogType = 'website';
require_once __DIR__ . '/theme/header.php';

$slides = $pdo->query("SELECT * FROM sliders WHERE active=1 ORDER BY sort_order, id LIMIT 8")->fetchAll();
$products = $pdo->query("SELECT p.*, c.name category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.active=1 ORDER BY p.sort_order, p.id LIMIT 8")->fetchAll();
$blogs = $pdo->query("SELECT b.*, c.name category_name FROM blogs b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE b.active=1 ORDER BY b.created_at DESC, b.id DESC LIMIT 3")->fetchAll();
ensureCategorySlugs();
try {
    $cats = $pdo->query("SELECT * FROM categories WHERE (parent_id IS NULL OR parent_id = 0) ORDER BY sort_order, id LIMIT 12")->fetchAll();
} catch (Throwable $e) {
    $cats = $pdo->query("SELECT * FROM categories ORDER BY sort_order, id LIMIT 12")->fetchAll();
}
$featured = array_slice($products, 0, 4);
$gallery = [];
try {
    $gallery = $pdo->query("SELECT * FROM gallery ORDER BY id DESC LIMIT 6")->fetchAll();
} catch (Throwable $e) {}

$storyKicker = setting('home_story_kicker', 'Mila Hikâyesi');
$storyTitle  = setting('home_story_title', "Her fincanda özen,\nher lokmada keyif.");
$storyText   = setting('home_story_text', 'İzmir Bayraklı’da doğan Mila; kaliteli kahve, taze pastalar ve samimi bir atmosferle günün en güzel molasını sunar.');
$storyBtn    = setting('home_story_btn', 'Hikâyemizi Keşfet');
$storyUrl    = setting('home_story_url', langPath('about'));
$storyImg    = settingRaw('home_story_image');

$promoKicker = setting('home_promo_kicker', 'Sezonun lezzeti');
$promoTitle  = setting('home_promo_title', 'Günün en güzel molası burada.');
$promoText   = setting('home_promo_text', 'Taze çekilmiş kahve, günlük pastalar ve sıcak bir karşılama.');
$promoBtn    = setting('home_promo_btn', 'Menüyü İncele');
$promoUrl    = setting('home_promo_url', langPath('menu'));
$promoImg    = settingRaw('home_promo_image');

$v1t = setting('home_v1_title', 'Özenli Kahve');
$v1d = setting('home_v1_text', 'Espresso bazlı içeceklerden soğuk kahvelere, dengeli aroma ve tutarlı lezzet.');
$v2t = setting('home_v2_title', 'Taze Tatlılar');
$v2d = setting('home_v2_text', 'Günlük hazırlanan pasta, cheesecake, kurabiye ve mevsimlik lezzetler.');
$v3t = setting('home_v3_title', 'Sıcak Atmosfer');
$v3d = setting('home_v3_text', 'Arkadaşlarınla, ailenle veya kendinle güzel bir mola için samimi bir alan.');
?>

<section class="home-hero">
  <?php if ($slides): ?>
    <?php foreach ($slides as $i => $s): ?>
      <div class="home-hero-slide <?= $i === 0 ? 'active' : '' ?>">
        <div class="home-hero-bg" style="background-image:url('<?= e(baseUrl($s['image'])) ?>')"></div>
        <div class="home-hero-overlay"></div>
        <div class="container home-hero-content">
          <div class="home-hero-text">
            <span class="kicker"><?= e(contentText('sliders',(int)$s['id'],'eyebrow',$s['eyebrow'] ?: 'MILA')) ?></span>
            <h1><?= nl2br(e(contentText('sliders',(int)$s['id'],'title',$s['title'] ?: 'Günün en güzel molasını keşfet'))) ?></h1>
            <?php
              $desc = contentText('sliders',(int)$s['id'],'description',$s['description'] ?? '');
              if ($desc): ?><p><?= e($desc) ?></p><?php endif; ?>
            <a class="sbx-btn sbx-btn-dark" href="<?= e(localizeUrl($s['button_url'] ?: langPath('menu'))) ?>">
              <?= e(contentText('sliders',(int)$s['id'],'button_text',$s['button_text'] ?: t('Menüyü Keşfet'))) ?>
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="home-hero-slide active">
      <div class="home-hero-bg" style="background:var(--green-d)"></div>
      <div class="home-hero-overlay"></div>
      <div class="container home-hero-content">
        <div class="home-hero-text">
          <span class="kicker">MILA</span>
          <h1><?= e(t('Günün en güzel molasını keşfet')) ?></h1>
          <p><?= e(setting('tagline', 'Her yudumda özen, her lokmada keyif.')) ?></p>
          <a class="sbx-btn sbx-btn-dark desktop-only" href="<?= e(langPath('menu')) ?>" data-spa data-spa><?= e(t('Menüyü Keşfet')) ?> <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>
    </div>
  <?php endif; ?>
  <?php if (count($slides) > 1): ?>
    <button class="home-hero-prev" type="button" aria-label="Önceki"><i class="fa-solid fa-arrow-left"></i></button>
    <button class="home-hero-next" type="button" aria-label="Sonraki"><i class="fa-solid fa-arrow-right"></i></button>
    <div class="home-hero-dots">
      <?php foreach ($slides as $i => $s): ?>
        <button class="home-hero-dot <?= $i === 0 ? 'active' : '' ?>" type="button" aria-label="<?= ($i+1) ?>"></button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php if ($cats): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <h2><?= e(setting('home_cats_title', t('Favori kategorini seç'))) ?></h2>
      <p><?= e(setting('home_cats_sub', t('Kahve, tatlı ve günün tüm güzel eşlikçileri.'))) ?></p>
    </div>
    <div class="cat-scroll-wrap">
      <button type="button" class="cat-scroll-btn cat-scroll-prev" aria-label="<?= e(t('Önceki')) ?>"><i class="fa-solid fa-chevron-left"></i></button>
      <div class="circle-row">
        <?php foreach ($cats as $cat):
          $catSlug = (string)($cat['slug'] ?? '');
          $catHref = $catSlug !== '' ? menuCategoryUrl($catSlug) : (langPath('menu') . '#cat-' . (int)$cat['id']);
        ?>
          <a href="<?= e($catHref) ?>" class="circle-item" data-spa>
            <div class="circle-img">
              <?php if (!empty($cat['image'])): ?>
                <img src="<?= e(baseUrl($cat['image'])) ?>" alt="<?= e(contentText('categories',(int)$cat['id'],'name',$cat['name'])) ?>">
              <?php else: ?>
                <span style="display:grid;place-items:center;height:100%;font-weight:700;color:#fff;background:var(--green-d)">M</span>
              <?php endif; ?>
            </div>
            <span class="circle-name"><?= e(contentText('categories',(int)$cat['id'],'name',$cat['name'])) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
      <button type="button" class="cat-scroll-btn cat-scroll-next" aria-label="<?= e(t('Sonraki')) ?>"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section" style2="background:var(--beige)">
  <div class="container story-grid">
    <div class="story-media">
      <?php if ($storyImg): ?>
        <img src="<?= e(baseUrl($storyImg)) ?>" alt="<?= e($storyKicker) ?>" loading="lazy">
      <?php elseif ($gallery): ?>
        <img src="<?= e(baseUrl($gallery[0]['image'])) ?>" alt="Mila" loading="lazy">
      <?php else: ?>
        <div class="story-ph">Mila</div>
      <?php endif; ?>
    </div>
    <div class="story-copy">
      <span class="kicker"><?= e($storyKicker) ?></span>
      <h2><?= nl2br(e($storyTitle)) ?></h2>
      <p><?= nl2br(e($storyText)) ?></p>
      <a class="sbx-btn sbx-btn-dark desktop-only" href="<?= e(localizeUrl($storyUrl)) ?>" data-spa data-spa><?= e($storyBtn) ?> <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<?php if ($featured): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <h2><?= e(setting('home_feat_title', t('Çok sevilenler'))) ?></h2>
      <p><?= e(setting('home_feat_sub', t('Bugün ne alacağınıza karar veremediyseniz buradan başlayın.'))) ?></p>
    </div>
    <div class="card-grid">
      <?php foreach ($featured as $p): ?>
        <a href="<?= e(productUrl($p['slug'])) ?>" data-spa data-spa class="menu-card">
          <div class="menu-card-img">
            <?php if (!empty($p['image'])): ?>
              <img src="<?= e(baseUrl($p['image'])) ?>" alt="<?= e(contentText('products',(int)$p['id'],'name',$p['name'])) ?>">
            <?php else: ?>
              <div class="ph">Mila</div>
            <?php endif; ?>
          </div>
          <div class="menu-card-body">
            <small><?= e(contentText('categories',(int)$p['category_id'],'name',$p['category_name'] ?: 'Mila')) ?></small>
            <h3><?= e(contentText('products',(int)$p['id'],'name',$p['name'])) ?></h3>
            <?php if ((float)$p['price'] > 0): ?>
              <strong>₺<?= number_format((float)$p['price'], 2, ',', '.') ?></strong>
            <?php endif; ?>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:28px">
      <a href="<?= e(langPath('menu')) ?>" data-spa data-spa class="sbx-btn sbx-btn-green"><?= e(t('Tüm Menüyü Gör')) ?> <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="page-hero green" style="margin:0">
  <div class="container" style="display:grid;grid-template-columns:1.2fr .8fr;gap:32px;align-items:center">
    <div>
      <p class="eyebrow"><?= e($promoKicker) ?></p>
      <h1 style="font-size:clamp(28px,3.5vw,40px)"><?= e($promoTitle) ?></h1>
      <p><?= nl2br(e($promoText)) ?></p>
      <a class="sbx-btn sbx-btn-dark" href="<?= e(localizeUrl($promoUrl)) ?>" data-spa data-spa style="margin-top:8px"><?= e($promoBtn) ?> <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div>
      <?php if ($promoImg): ?>
        <img src="<?= e(baseUrl($promoImg)) ?>" alt="" style="width:100%;border-radius:16px;max-height:280px;object-fit:cover" loading="lazy">
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section" style2="background:var(--beige)">
  <div class="container">
    <div class="section-head center">
      <h2><?= e(setting('home_values_title', t('Neden Mila?'))) ?></h2>
      <p><?= e(setting('home_values_sub', t('İzmir Bayraklı\'da kahve ve tatlı keyfi için durak noktanız.'))) ?></p>
    </div>
    <div class="values-grid">
      <div class="value-card">
        <span class="v-ico"><i class="fa-solid fa-mug-hot"></i></span>
        <h3><?= e($v1t) ?></h3>
        <p><?= e($v1d) ?></p>
      </div>
      <div class="value-card">
        <span class="v-ico"><i class="fa-solid fa-cookie-bite"></i></span>
        <h3><?= e($v2t) ?></h3>
        <p><?= e($v2d) ?></p>
      </div>
      <div class="value-card">
        <span class="v-ico"><i class="fa-solid fa-heart"></i></span>
        <h3><?= e($v3t) ?></h3>
        <p><?= e($v3d) ?></p>
      </div>
    </div>
  </div>
</section>

<?php if ($gallery): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <h2><?= e(setting('home_gallery_title', t('Mağazamızdan kareler'))) ?></h2>
      <p><?= e(setting('home_gallery_sub', t('Sıcak bir mola, taze lezzetler ve samimi bir atmosfer.'))) ?></p>
    </div>
    <div class="gallery-grid">
      <?php foreach (array_slice($gallery, 0, 6) as $g):
        $gTitle = contentText('gallery', (int)$g['id'], 'title', $g['title'] ?? '');
        $gDesc = contentText('gallery', (int)$g['id'], 'description', $g['description'] ?? '');
        $gDate = !empty($g['created_at']) ? formatTurkishDate($g['created_at']) : '';
        $imgUrl = baseUrl(ltrim((string)($g['image'] ?? ''), '/'));
      ?>
        <a class="gallery-item"
           href="<?= e($imgUrl) ?>"
           data-gallery-lightbox
           data-gallery-title="<?= e($gTitle) ?>"
           data-gallery-description="<?= e($gDesc) ?>"
           data-gallery-date="<?= e($gDate) ?>"
           aria-label="<?= e($gTitle !== '' ? $gTitle : 'Galeri görselini büyüt') ?>">
          <?php if (!empty($g['image'])): ?>
            <img src="<?= e($imgUrl) ?>" alt="<?= e($gTitle !== '' ? $gTitle : 'Mila') ?>" loading="lazy" decoding="async">
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:28px">
      <a href="<?= e(langPath('gallery')) ?>" data-spa data-spa class="sbx-btn sbx-btn-outline"><?= e(t('Galeriye Git')) ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($blogs): ?>
<section class="section" style2="background:var(--beige)">
  <div class="container">
    <div class="section-head">
      <h2><?= e(setting('home_blog_title', t("Mila'dan yazılar"))) ?></h2>
      <p><?= e(setting('home_blog_sub', t('Kahve kültürü, tatlı rehberi ve haberler.'))) ?></p>
    </div>
    <div class="blog-grid">
      <?php foreach ($blogs as $b):
        $bTitle = contentText('blogs', (int)$b['id'], 'title', $b['title'] ?? '');
        $bExcerpt = contentText('blogs', (int)$b['id'], 'excerpt', $b['excerpt'] ?? '');
        if ($bExcerpt === '' && !empty($b['content'])) {
          $bExcerpt = mb_substr(strip_tags(contentText('blogs', (int)$b['id'], 'content', $b['content'])), 0, 100);
        }
        $bHref = blogPostUrl($b['slug'] ?? (string)$b['id']);
        $bCat = contentText('blog_categories', (int)($b['category_id'] ?? 0), 'name', $b['category_name'] ?: 'Blog');
      ?>
        <article class="blog-card">
          <a href="<?= e($bHref) ?>" data-spa class="blog-card-media">
            <?php if (!empty($b['image'])): ?>
              <img src="<?= e(baseUrl($b['image'])) ?>" alt="<?= e($bTitle) ?>" loading="lazy">
            <?php endif; ?>
          </a>
          <div class="blog-card-body">
            <span class="tag"><?= e($bCat) ?></span>
            <h3><a href="<?= e($bHref) ?>" data-spa><?= e($bTitle) ?></a></h3>
            <?php if ($bExcerpt): ?><p><?= e($bExcerpt) ?></p><?php endif; ?>
            <a class="sbx-btn sbx-btn-outline" href="<?= e($bHref) ?>" data-spa><?= e(t('Yazıya git')) ?> <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:28px">
      <a href="<?= e(langPath('blogs')) ?>" data-spa data-spa class="sbx-btn sbx-btn-green"><?= e(t('Tüm Yazılar')) ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="page-hero" style="margin:0">
  <div class="container" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px">
    <div>
      <h1 style="font-size:clamp(26px,3vw,36px);margin:0 0 8px"><?= e(setting('home_cta_title', t('Bizi ziyaret edin'))) ?></h1>
      <p style="margin:0;opacity:.9"><?= e(setting('home_cta_text', t('Bayraklı Metro’ya yakın sıcak bir kafe deneyimi sizi bekliyor.'))) ?></p>
    </div>
    <a class="sbx-btn sbx-btn-dark" href="<?= e(localizeUrl(setting('home_cta_url', langPath('stores')))) ?>">
      <?= e(setting('home_cta_btn', t('Mağazalar & Yol Tarifi'))) ?> <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</section>

<?php require_once __DIR__ . '/theme/footer.php'; ?>
