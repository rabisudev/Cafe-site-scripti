<?php
require_once __DIR__ . '/config.php';
$pageTitle = t('Hakkımızda');
$activePage = 'about';
$metaDescription = t('Mila Cafe & Patisserie — İzmir Bayraklı\'da kahve, tatlı ve samimi atmosfer. Hikâyemiz, değerlerimiz ve misafirperverliğimiz.');
require_once __DIR__ . '/theme/header.php';
$heroImage = siteHeroImageUrl();

$siteName = setting('site_name', 'Mila Patisserie & Cafe');
$storyImg = settingRaw('home_story_image');
$text = setting('about_text', setting('home_story_text', ''));
?>
<section class="page-hero green" style="--page-hero-image:url('<?= e($heroImage) ?>')">
  <div class="container">
    <p class="eyebrow"><?= e($siteName) ?></p>
    <h1><?= e(t('Hakkımızda')) ?></h1>
    <p><?= e(t('İyi kahve, taze tatlı ve sıcak bir karşılama. Mila\'nın hikâyesi burada başlar.')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container story-grid">
    <div class="story-media">
      <?php if ($storyImg): ?>
        <img src="<?= e(baseUrl($storyImg)) ?>" alt="<?= e($siteName) ?>" loading="lazy">
      <?php else: ?>
        <div class="story-ph">Mila</div>
      <?php endif; ?>
    </div>
    <div class="story-copy">
      <span class="kicker"><?= e(t('Hikayemiz')) ?></span>
      <h2><?= e(t('Her fincanda özen, her lokmada keyif')) ?></h2>
      <?php if ($text): ?>
        <div class="about-rich"><?= nl2br(e($text)) ?></div>
      <?php else: ?>
        <p><?= e(t('Mila Cafe & Patisserie, İzmir\'in Bayraklı ilçesinde uzun süredir hizmet veren yerel bir işletmedir. Mahalle sakinlerinin ve tatlı severlerin buluşma noktası haline geldik.')) ?></p>
        <p><?= e(t('Günlük hazırlanan pastalar, özenle seçilmiş kahve çekirdekleri ve samimi ekibimizle günün en güzel molasını sunuyoruz.')) ?></p>
      <?php endif; ?>
      <p style="margin-top:24px">
        <a class="sbx-btn sbx-btn-dark desktop-only" href="<?= e(langPath('menu')) ?>" data-spa data-spa><?= e(t('Menüyü Keşfet')) ?> <i class="fa-solid fa-arrow-right"></i></a>
      </p>
    </div>
  </div>
</section>

<section class="section" style="background:var(--beige)">
  <div class="container">
    <div class="section-head center">
      <h2><?= e(t('Değerlerimiz')) ?></h2>
      <p><?= e(t('Her gün aynı tutku ve özenle çalışıyoruz.')) ?></p>
    </div>
    <div class="values-grid">
      <div class="value-card">
        <span class="v-ico"><i class="fa-solid fa-mug-hot"></i></span>
        <h3><?= e(t('Kaliteli Kahve')) ?></h3>
        <p><?= e(t('Espresso bazlı içeceklerden soğuk demlemelere, dengeli aroma ve tutarlı lezzet.')) ?></p>
      </div>
      <div class="value-card">
        <span class="v-ico"><i class="fa-solid fa-cookie-bite"></i></span>
        <h3><?= e(t('Taze Tatlılar')) ?></h3>
        <p><?= e(t('Günlük hazırlanan pasta, cheesecake, kurabiye ve mevsimlik lezzetler.')) ?></p>
      </div>
      <div class="value-card">
        <span class="v-ico"><i class="fa-solid fa-heart"></i></span>
        <h3><?= e(t('Sıcak Atmosfer')) ?></h3>
        <p><?= e(t('Arkadaşlarınla, ailenle veya kendinle güzel bir mola için samimi bir alan.')) ?></p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:800px;text-align:center">
    <h2 style="margin-bottom:12px"><?= e(t('Bizi ziyaret edin')) ?></h2>
    <p style="color:var(--muted);margin-bottom:24px"><?= e(t('Bayraklı\'da sizi ağırlamaktan mutluluk duyarız. Mağaza bilgileri ve yol tarifi için mağazalar sayfamıza göz atın.')) ?></p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a class="sbx-btn sbx-btn-green" href="<?= e(langPath('stores')) ?>" data-spa data-spa><i class="fa-solid fa-location-dot"></i> <?= e(t('Mağazalar')) ?></a>
      <a class="sbx-btn sbx-btn-outline" href="<?= e(langPath('contact')) ?>" data-spa data-spa><?= e(t('İletişim')) ?></a>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
