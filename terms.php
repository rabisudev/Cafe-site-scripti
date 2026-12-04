<?php
require_once __DIR__ . '/config.php';
$pageTitle = t('Kullanım Koşulları');
$activePage = 'terms';
require_once __DIR__ . '/theme/header.php';
$heroImage = siteHeroImageUrl();
$site = setting('site_name','Mila Patisserie & Cafe');
?>
<section class="legal-hero" style="--page-hero-image:url('<?= e($heroImage) ?>')">
  <div class="legal-hero-inner">
    <div class="legal-kicker"><?= e($site) ?></div>
    <h1><?= e(t('Kullanım Koşulları')) ?></h1>
    <p class="legal-lead"><?= e(t('Web sitemizi kullanarak aşağıdaki koşulları kabul etmiş sayılırsınız.')) ?></p>
    <p class="legal-meta"><?= e(t('Son güncelleme')) ?>: <?= date('d.m.Y') ?></p>
  </div>
</section>
<div class="legal-layout">
  <aside class="legal-toc">
    <p class="legal-toc-title"><?= e(t('İçindekiler')) ?></p>
    <ol>
      <li><a href="#s1"><?= e(t('Genel')) ?></a></li>
      <li><a href="#s2"><?= e(t('Hizmetler')) ?></a></li>
      <li><a href="#s3"><?= e(t('Fikri Mülkiyet')) ?></a></li>
      <li><a href="#s4"><?= e(t('Sorumluluk')) ?></a></li>
      <li><a href="#s5"><?= e(t('İletişim')) ?></a></li>
    </ol>
  </aside>
  <article class="legal-doc">
    <section id="s1"><h2>1. <?= e(t('Genel')) ?></h2><p><?= e(t('Bu web sitesi Mila tarafından işletilmektedir. Siteyi ziyaret eden tüm kullanıcılar bu koşullara tabidir.')) ?></p></section>
    <section id="s2"><h2>2. <?= e(t('Hizmetler')) ?></h2><p><?= e(t('Sitede sunulan menü, fiyat ve kampanya bilgileri bilgilendirme amaçlıdır; mağaza stok ve fiyatları değişiklik gösterebilir.')) ?></p></section>
    <section id="s3"><h2>3. <?= e(t('Fikri Mülkiyet')) ?></h2><p><?= e(t('Sitedeki tüm içerik, görseller ve markalar Mila’ya aittir. İzinsiz kopyalanamaz.')) ?></p></section>
    <section id="s4"><h2>4. <?= e(t('Sorumluluk')) ?></h2><p><?= e(t('Site içeriğinin doğruluğu için azami özen gösterilir; teknik kesintilerden doğan dolaylı zararlardan sorumluluk kabul edilmez.')) ?></p></section>
    <section id="s5"><h2>5. <?= e(t('İletişim')) ?></h2>
      <div class="legal-contact-box">
        <strong><?= e($site) ?></strong>
        <span><?= e(setting('address') ?: 'Bayraklı / İzmir') ?></span>
        <span><?= e(setting('email') ?: 'milacafe00@gmail.com') ?></span>
      </div>
    </section>
  </article>
</div>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
