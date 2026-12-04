<?php
require_once __DIR__ . '/config.php';
$pageTitle = t('Teslimat');
$activePage = 'delivery';
require_once __DIR__ . '/theme/header.php';
$heroImage = siteHeroImageUrl();
if (function_exists('ensureDeliveryPartnersTable')) ensureDeliveryPartnersTable();
$partners = [];
try { $partners = $pdo->query("SELECT * FROM delivery_partners WHERE active=1 ORDER BY sort_order, id")->fetchAll(); } catch (Throwable $e) {}
?>
<section class="dlv-hero" style="--page-hero-image:url('<?= e($heroImage) ?>')">
  <div class="dlv-kicker">MILA DELIVERS</div>
  <h1><?= e(t('Teslimat')) ?></h1>
  <p class="dlv-lead"><?= e(t('Favori lezzetlerin kapına gelsin. Partner platformlarımızdan kolayca sipariş ver.')) ?></p>
</section>
<section class="dlv-main">
  <div class="dlv-container">
    <div class="dlv-spotlight">
      <div class="dlv-spotlight-copy">
        <span class="dlv-badge"><?= e(t('Kolay Sipariş')) ?></span>
        <h2><?= e(t('Mila lezzetleri kapında')) ?></h2>
        <p><?= e(t('Yemeksepeti, Getir ve diğer partnerler üzerinden siparişini ver, taze kahve ve tatlıların gelsin.')) ?></p>
        <ul class="dlv-points">
          <li><i class="fa-solid fa-bolt"></i> <?= e(t('Hızlı teslimat')) ?></li>
          <li><i class="fa-solid fa-mug-hot"></i> <?= e(t('Taze hazırlanır')) ?></li>
          <li><i class="fa-solid fa-shield-heart"></i> <?= e(t('Güvenli paketleme')) ?></li>
        </ul>
      </div>
      <div class="dlv-spotlight-art">
        <div class="dlv-art-ring"></div>
        <div class="dlv-art-cup"><i class="fa-solid fa-bag-shopping"></i></div>
      </div>
    </div>
    <div class="dlv-section-head">
      <h3><?= e(t('Sipariş platformları')) ?></h3>
      <p><?= e(t('Aşağıdaki uygulamalardan Mila\'yı bulabilirsin.')) ?></p>
    </div>
    <?php if (!$partners): ?>
      <p class="dlv-empty"><?= e(t('Partnerler yakında eklenecek.')) ?></p>
    <?php else: ?>
      <div class="dlv-grid">
        <?php foreach ($partners as $pr):
          $color = $pr['color'] ?: '#006241';
        ?>
          <div class="dlv-card" style="--dlv-accent:<?= e($color) ?>">
            <div class="dlv-card-top">
              <div class="dlv-logo-wrap">
                <?php if (!empty($pr['logo'])): ?>
                  <img src="<?= e(baseUrl($pr['logo'])) ?>" alt="<?= e($pr['name']) ?>">
                <?php else: ?>
                  <span class="dlv-logo-fallback"><?= e(mb_substr($pr['name'],0,1)) ?></span>
                <?php endif; ?>
              </div>
              <h4><?= e($pr['name']) ?></h4>
            </div>
            <div class="dlv-card-body">
              <a class="dlv-btn" href="<?= e($pr['url']) ?>" target="_blank" rel="noopener">
                <i class="fa-solid fa-user-unlock"></i> <?= e(t('Sipariş Ver')) ?>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="dlv-disclaimer">
      <i class="fa-solid fa-circle-info"></i>
      <div>
        <strong><?= e(t('Bilgi')) ?></strong>
        <p><?= e(t('Teslimat süreleri ve ücretleri ilgili platformun koşullarına göre değişir. Stok mağazaya göre farklılık gösterebilir.')) ?></p>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
