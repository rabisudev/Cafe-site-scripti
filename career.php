<?php
require_once __DIR__ . '/config.php';
$pageTitle = t('Kariyer');
$activePage = 'career';
require_once __DIR__ . '/theme/header.php';
$jobs = [];
try { $jobs = $pdo->query("SELECT id,title,description,requirements,apply_url FROM career_positions WHERE active=1 ORDER BY sort_order, id DESC")->fetchAll(); } catch (Throwable $e) {}
$heroImage = siteHeroImageUrl();
?>
<section class="page-hero" style="--page-hero-image:url('<?= e($heroImage) ?>')">
  <div class="container"><div class="eyebrow">Mila</div><h1><?= e(t('Kariyer')) ?></h1><p><?= e(t('Ekibimize katıl')) ?></p></div>
</section>
<section class="section">
  <div class="container">
    <?php if (!$jobs): ?><p class="empty-state"><?= e(t('Açık pozisyon bulunmuyor.')) ?></p>
    <?php else: ?>
    <div class="card-grid" style="grid-template-columns:repeat(3,1fr)">
      <?php foreach ($jobs as $j): ?>
        <div class="card"><div class="card-body">
          <h3><?= e(contentText('career_positions',(int)$j['id'],'title',$j['title']??'')) ?></h3>
          <p><?= e(mb_strimwidth(strip_tags(contentText('career_positions',(int)$j['id'],'description',$j['description']??'')),0,220,'…')) ?></p>
          <?php if (!empty($j['requirements'])): ?><p class="career-requirements"><?= e(mb_strimwidth(strip_tags(contentText('career_positions',(int)$j['id'],'requirements',$j['requirements'])),0,220,'…')) ?></p><?php endif; ?>
          <?php if (!empty($j['apply_url'])): ?><a class="sbx-btn sbx-btn-green" href="<?= e($j['apply_url']) ?>"<?= preg_match('~^https?://~i',(string)$j['apply_url']) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e(t('Başvur')) ?></a><?php else: ?><a class="sbx-btn sbx-btn-green" href="<?= e(langPath('contact')) ?>" data-spa><?= e(t('Başvur')) ?></a><?php endif; ?>
        </div></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <p style="text-align:center;margin-top:32px"><a class="sbx-btn sbx-btn-green" href="<?= e(langPath('contact')) ?>" data-spa><?= e(t('Bize Ulaşın')) ?></a></p>
  </div>
</section>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
