</main>
<?php
$socials = [];
try { $socials = $pdo->query("SELECT * FROM social_links ORDER BY sort_order, id")->fetchAll(); } catch (Throwable $e) {}
$siteName = setting('site_name', 'Mila Patisserie & Cafe');
$logo_footer = setting('logo_footer') ?: setting('logo');
$footer_copy = setting('footer_copy','');
$footerLinks = [];
try {
    $footerLinks = $pdo->query("SELECT * FROM navigation_items WHERE area='footer' AND active=1 ORDER BY group_name, sort_order, id")->fetchAll();
} catch (Throwable $e) {}
$groups = [];
foreach ($footerLinks as $l) {
    $g = $l['group_name'] ?: 'Keşfet';
    $groups[$g][] = $l;
}
if (!$groups) {
    $groups = [
        'Hakkımızda' => [
            ['title' => 'Ana Sayfa', 'url' => '/'],
            ['title' => 'Hakkımızda', 'url' => langPath('about')],
            ['title' => 'Blog', 'url' => langPath('blogs')],
            ['title' => 'Galeri', 'url' => langPath('gallery')],
            ['title' => 'Kariyer', 'url' => langPath('career')],
        ],
        'Menü' => [
            ['title' => 'Tüm Menü', 'url' => langPath('menu')],
            ['title' => t('Teslimat'), 'url' => langPath('delivery')],
            ['title' => t('Ürünler'), 'url' => langPath('products')],
        ],
        'İletişim' => [
            ['title' => t('Bize Ulaşın'), 'url' => langPath('contact')],
            ['title' => t('Mağazalar'), 'url' => langPath('stores')],
        ],
        'Yasal' => [
            ['title' => t('Kullanım Koşulları'), 'url' => langPath('terms')],
            ['title' => t('Gizlilik Politikası'), 'url' => langPath('privacy')],
        ],
    ];
}

// Sağ taraftaki tek satırlık (collapsed tarzı) gruplar için ayır
$mainGroups = [];
$sideGroups = [];
$gi = 0;
foreach ($groups as $name => $links) {
    if ($gi < 4) {
        $mainGroups[$name] = $links;
    } else {
        $sideGroups[$name] = $links;
    }
    $gi++;
}
?>
<footer class="sbx-footer">
  <!-- Üst beyaz link alanı (Sabancı tarzı) -->
  <div class="sbx-footer-top">
    <div class="sbx-footer-top-inner">
      <div class="sbx-footer-cols">
        <?php foreach ($mainGroups as $name => $links): ?>
          <div class="sbx-footer-col open">
            <button class="sbx-footer-heading" type="button" aria-expanded="true">
              <span class="sbx-footer-heading-text">
                <i class="fa-solid fa-minus sbx-footer-toggle-icon"></i>
                <?= e(!empty($links[0]['id']) ? contentText('navigation_items',(int)$links[0]['id'],'group_name',$name) : t($name)) ?>
              </span>
            </button>
            <ul class="sbx-footer-links">
              <?php foreach ($links as $l): ?>
                <li>
                  <a href="<?= e(cleanPageUrl((string)($l['url'] ?? '#'))) ?>" data-spa
                     <?= !empty($l['target_blank']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                    <?php if (!empty($l['icon'])): ?><i class="<?= e($l['icon']) ?>" aria-hidden="true"></i> <?php endif; ?><?= e(contentText('navigation_items',(int)($l['id']??0),'title',$l['title'])) ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>

        <?php if ($sideGroups): ?>
          <div class="sbx-footer-col sbx-footer-col-side">
            <?php foreach ($sideGroups as $name => $links): ?>
              <div class="sbx-footer-side-group">
                <button class="sbx-footer-heading sbx-footer-heading-side" type="button" aria-expanded="false">
                  <span class="sbx-footer-heading-text">
                    <i class="fa-solid fa-plus sbx-footer-toggle-icon"></i>
                    <?= e(!empty($links[0]['id']) ? contentText('navigation_items',(int)$links[0]['id'],'group_name',$name) : t($name)) ?>
                  </span>
                </button>
                <ul class="sbx-footer-links">
                  <?php foreach ($links as $l): ?>
                    <li>
                      <a href="<?= e(cleanPageUrl((string)($l['url'] ?? '#'))) ?>" data-spa
                         <?= !empty($l['target_blank']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                        <?php if (!empty($l['icon'])): ?><i class="<?= e($l['icon']) ?>" aria-hidden="true"></i> <?php endif; ?><?= e(contentText('navigation_items',(int)($l['id']??0),'title',$l['title'])) ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Alt bar: logo + sosyal + mağaza rozetleri -->
  <div class="sbx-footer-bar">
    <div class="sbx-footer-bar-inner">
      <div class="sbx-footer-bar-left">
        <?php if ($logo_footer): ?>
          <a href="/" class="hnkmmazkka sbx-footer-bar-logo" style="background-image: url('<?=e(baseUrl($logo_footer))?>');" aria-label="<?=e($siteName)?>" title="<?=e($siteName)?>" data-spa></a>
        <?php else: ?>
          <span class="brand-wordmark"><?=e($siteName)?></span>
        <?php endif; ?>
      </div>

      <div class="sbx-footer-bar-social">
        <?php foreach ($socials as $s): ?>
          <a href="<?= e($s['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($s['name']) ?>">
            <i class="fa-brands <?= e($s['icon']) ?>"></i>
          </a>
        <?php endforeach; ?>
      </div>

      <?php
        $appStoreUrl = trim(settingRaw('app_store_url', ''));
        $playStoreUrl = trim(settingRaw('play_store_url', ''));
        if ($appStoreUrl !== '' || $playStoreUrl !== ''):
      ?>
      <div class="sbx-footer-stores">
        <?php if ($appStoreUrl !== ''): ?>
          <a class="sbx-store-badge" href="<?= e($appStoreUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="App Store">
            <img src="<?= e(baseUrl('uploads/badges/badge-app-store.png')) ?>" alt="Download on the App Store" width="120" height="40" loading="lazy" decoding="async">
          </a>
        <?php endif; ?>
        <?php if ($playStoreUrl !== ''): ?>
          <a class="sbx-store-badge" href="<?= e($playStoreUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Google Play">
            <img src="<?= e(baseUrl('uploads/badges/badge-google-play.png')) ?>" alt="Get it on Google Play" width="135" height="40" loading="lazy" decoding="async">
          </a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Alt yasal + copyright -->
  <div class="sbx-footer-bottom">
    <div class="sbx-footer-bottom-inner">
      <div class="sbx-footer-legal">
        <a href="<?= e(langPath('terms')) ?>" data-spa><?= e(t('Kullanım Koşulları')) ?></a>
        <a href="<?= e(langPath('privacy')) ?>" data-spa><?= e(t('Gizlilik Politikası')) ?></a>
      </div>
      <div class="sbx-footer-bottom-right">
        <?php
          $currentLang = function_exists('siteLang') ? siteLang() : 'tr';
          if (function_exists('supportedLanguages')) {
              $langs = supportedLanguages();
          } else {
              // Fallback if config not updated yet
              $langs = [
                  'tr' => ['native' => 'Türkçe', 'name' => 'Turkish', 'flag' => '🇹🇷'],
                  'en' => ['native' => 'English', 'name' => 'English', 'flag' => '🇬🇧'],
                  'fr' => ['native' => 'Français', 'name' => 'French', 'flag' => '🇫🇷'],
              ];
          }
          $currentMeta = $langs[$currentLang] ?? $langs['tr'] ?? ['native' => 'Türkçe', 'flag' => '🇹🇷'];
          $switchUrl = function_exists('languageSwitchUrl')
              ? function($c) { return languageSwitchUrl($c); }
              : function($c) { return '?lang=' . urlencode($c); };
        ?>
        <details class="sbx-footer-lang-dropdown">
          <summary class="sbx-footer-lang-btn" aria-label="Language / Dil">
            <i class="fa-solid fa-globe"></i>
            <span class="sbx-footer-lang-current"><?= e($currentMeta['flag'] . ' ' . $currentMeta['native']) ?></span>
            <i class="fa-solid fa-chevron-down sbx-footer-lang-chevron"></i>
          </summary>
          <div class="sbx-footer-lang-menu" role="menu">
            <?php foreach ($langs as $code => $meta): ?>
              <a href="<?= e($switchUrl($code)) ?>"
                 role="menuitem"
                 class="sbx-footer-lang-item<?= $code === $currentLang ? ' is-active' : '' ?>"
                 hreflang="<?= e($code) ?>"
                 lang="<?= e($code) ?>">
                <span class="sbx-footer-lang-flag"><?= e($meta['flag']) ?></span>
                <span class="sbx-footer-lang-name"><?= e($meta['native']) ?></span>
                <?php if ($code === $currentLang): ?><i class="fa-solid fa-check sbx-footer-lang-check"></i><?php endif; ?>
              </a>
            <?php endforeach; ?>
          </div>
        </details>
      </div>
    </div>
    <div class="sbx-footer-copy-wrap">
      <p class="sbx-footer-copy">
        <?= date('Y') ?> © <?= e(t('Tüm hakları saklıdır.')) ?> — <?= e($siteName) ?>
      </p>
      <div class="sb-copy">
        <?php if ($footer_copy): ?>
          <?= e($footer_copy) ?>
        <?php elseif (settingRaw('footer_credit_brands', '1') !== '0'): ?>
          <a href="http://www.saynom.com" target="_blank" rel="noopener" class="sb-copy-brand">
            <img src="https://i.hizliresim.com/gd7weyhq.png" width="120" height="40" alt="Saynom">
          </a>
          <a href="http://www.endulusajans.com" target="_blank" rel="noopener" class="sb-copy-brand">
            <img src="https://www.endulusajans.com/wp-content/uploads/2022/02/endulusajans-logo.png" width="120" height="40" alt="Endülüs Ajans">
          </a>

          <span class="sb-copy-text"><?= e(t('Medya tarafından')) ?> <span class="sb-copy-heart">❤️</span> <?= e(t('ile yapıldı.')) ?></span>
        <?php endif; ?>
      </div>
    </div>
  </div>

    <div class="cafe-credit-wrap">
      <a href="http://github.com/rabisudev/Cafe-site-scripti" target="_blank" class="cafe-credit">CAFE Yazılım V5 kullanarak <span class="cafe-credit-heart">❤️</span> ile yapıldı.</a>
    </div>
</footer>


<style>
.cafe-credit-wrap{text-align:center;padding:14px 12px 22px;background:transparent; background:#000;}
.cafe-credit{display:inline-block;font-size:12px;letter-spacing:.02em;color:rgba(255,255,255,.55);text-decoration:none;transition:color .25s ease, text-shadow .25s ease}
.cafe-credit-heart{display:inline-block}
.cafe-credit:hover{color:#fff;text-shadow:0 0 8px rgba(255,255,255,.85),0 0 18px rgba(255,255,255,.45)}
</style>

<script>
(function(){
  document.querySelectorAll('.sbx-footer-heading').forEach(function(btn){
    btn.addEventListener('click', function(){
      var col = btn.closest('.sbx-footer-col, .sbx-footer-side-group');
      if (!col) return;
      var isOpen = col.classList.toggle('open');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      var icon = btn.querySelector('.sbx-footer-toggle-icon');
      if (icon) {
        icon.classList.toggle('fa-plus', !isOpen);
        icon.classList.toggle('fa-minus', isOpen);
      }
    });
  });

  // Footer language dropdown: close when clicking outside
  document.addEventListener('click', function(e){
    var dd = document.querySelector('.sbx-footer-lang-dropdown');
    if (!dd || !dd.open) return;
    if (!dd.contains(e.target)) dd.open = false;
  });
})();
</script>
<script src="/theme/js/main.js" defer></script>
</body>
</html>
