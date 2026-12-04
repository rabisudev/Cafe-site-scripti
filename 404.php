<?php
if (!defined('MILA_404')) {
  require_once __DIR__ . '/config.php';
  $pageTitle = '404';
  $activePage = '';
  require_once __DIR__ . '/theme/header.php';
}
?>
<section class="err-page">
  <div>
    <h1>404</h1>
    <p><?= e(t('Aradığınız sayfa bulunamadı.')) ?></p>
    <a class="sbx-btn sbx-btn-green" href="/"><?= e(t('Ana Sayfa')) ?></a>
  </div>
</section>
<?php if (!defined('MILA_404')) require_once __DIR__ . '/theme/footer.php'; ?>
