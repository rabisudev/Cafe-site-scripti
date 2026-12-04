<?php
require_once __DIR__ . '/config.php';
$pageTitle = t('Gizlilik Politikası');
$activePage = 'privacy';
require_once __DIR__ . '/theme/header.php';
$heroImage = siteHeroImageUrl();
$site = setting('site_name','Mila Patisserie & Cafe');
?>
<section class="legal-hero" style="--page-hero-image:url('<?= e($heroImage) ?>')">
  <div class="legal-hero-inner">
    <div class="legal-kicker"><?= e($site) ?></div>
    <h1><?= e(t('Gizlilik Politikası')) ?></h1>
    <p class="legal-lead"><?= e(t('Kişisel verilerinizin korunması bizim için önemlidir.')) ?></p>
    <p class="legal-meta"><?= e(t('Son güncelleme')) ?>: <?= date('d.m.Y') ?></p>
  </div>
</section>
<div class="legal-layout">
  <aside class="legal-toc">
    <p class="legal-toc-title"><?= e(t('İçindekiler')) ?></p>
    <ol>
      <li><a href="#p1"><?= e(t('Toplanan Veriler')) ?></a></li>
      <li><a href="#p2"><?= e(t('Kullanım Amaçları')) ?></a></li>
      <li><a href="#p3"><?= e(t('Saklama')) ?></a></li>
      <li><a href="#p4"><?= e(t('Haklarınız')) ?></a></li>
      <li><a href="#p5"><?= e(t('İletişim')) ?></a></li>
    </ol>
  </aside>
  <article class="legal-doc">
    <section id="p1"><h2>1. <?= e(t('Toplanan Veriler')) ?></h2><p><?= e(t('İletişim formları aracılığıyla ad, e-posta, telefon ve mesaj içeriği gibi bilgileri toplayabiliriz.')) ?></p></section>
    <section id="p2"><h2>2. <?= e(t('Kullanım Amaçları')) ?></h2><p><?= e(t('Veriler taleplerinizi yanıtlamak, hizmet kalitesini artırmak ve yasal yükümlülükleri yerine getirmek için kullanılır.')) ?></p></section>
    <section id="p3"><h2>3. <?= e(t('Saklama')) ?></h2><p><?= e(t('Veriler yalnızca gerekli süre boyunca, güvenli ortamlarda saklanır ve üçüncü taraflarla izinsiz paylaşılmaz.')) ?></p></section>
    <section id="p4"><h2>4. <?= e(t('Haklarınız')) ?></h2><p><?= e(t('KVKK kapsamında verilerinize erişme, düzeltme ve silinmesini talep etme haklarına sahipsiniz.')) ?></p></section>
    <section id="p5"><h2>5. <?= e(t('İletişim')) ?></h2>
      <div class="legal-contact-box">
        <strong><?= e($site) ?></strong>
        <span><?= e(setting('email') ?: 'milacafe00@gmail.com') ?></span>
      </div>
    </section>
  </article>
</div>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
