<?php
require_once __DIR__ . '/config.php';
$pageTitle = t('İletişim');
$activePage = 'contact';
$metaDescription = setting('site_name','Mila Cafe') . (siteLang()==='en' ? ' contact information' : ' iletişim bilgileri');
require_once __DIR__ . '/theme/header.php';
$heroImage = siteHeroImageUrl();
$contacts = [];
try { $contacts = $pdo->query("SELECT * FROM contact_items ORDER BY sort_order, id")->fetchAll(); } catch (Throwable $e) {}
$hours = [];
try { $hours = $pdo->query("SELECT * FROM business_hours ORDER BY sort_order, id")->fetchAll(); } catch (Throwable $e) {}
$maps = [];
try { $maps = $pdo->query("SELECT * FROM maps ORDER BY sort_order, id")->fetchAll(); } catch (Throwable $e) {}
?>
<section class="page-hero" style="--page-hero-image:url('<?= e($heroImage) ?>')">
  <div class="container">
    <div class="eyebrow">Mila</div>
    <h1><?= e(t('İletişim')) ?></h1>
    <p><?= e(t('Bize ulaşın, mağazamıza bekleriz.')) ?></p>
  </div>
</section>
<section class="section">
  <div class="container contact-grid">
    <div class="contact-block">
      <h2><?= e(t('Bize Ulaşın')) ?></h2>
      <p><?= e(setting('address') ?: 'Osmangazi Mah., 617. Sok. No:1A, Bayraklı/İzmir') ?></p>
      <div class="info-list">
        <?php if ($contacts): foreach ($contacts as $c):
          $v = $c['value'];
          $href = $c['type']==='phone' ? 'tel:'.preg_replace('/\s+/','',$v) : ($c['type']==='email' ? 'mailto:'.$v : '');
        ?>
          <div>
            <strong><?= e(contentText('contact_items',(int)$c['id'],'label',$c['label'] ?: $c['type'])) ?></strong>
            <span><?php if ($href): ?><a href="<?= e($href) ?>"><?= e($v) ?></a><?php else: ?><?= e($v) ?><?php endif; ?></span>
          </div>
        <?php endforeach; else: ?>
          <div><strong><?= e(t('Telefon')) ?></strong><span>(0232) 341 41 46</span></div>
          <div><strong><?= e(t('E-posta')) ?></strong><span>milacafe00@gmail.com</span></div>
        <?php endif; ?>
      </div>
      <h2 style="margin-top:36px"><?= e(t('Çalışma Saatleri')) ?></h2>
      <div class="info-list">
        <?php if ($hours): foreach ($hours as $h): ?>
          <div>
            <strong><?= e(contentText('business_hours',(int)$h['id'],'day_name',$h['day_name'])) ?></strong>
            <span><?= !empty($h['is_closed']) ? e(t('Kapalı')) : e(substr((string)$h['open_time'],0,5).' - '.substr((string)$h['close_time'],0,5)) ?></span>
          </div>
        <?php endforeach; else: ?>
          <div><strong><?= e(t('Her gün')) ?></strong><span>06:00 - 00:00</span></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="contact-block">
      <h2><?= e(t('Mesaj Gönder')) ?></h2>
      <form class="contact-form" id="contactForm">
        <input required name="name" placeholder="<?= e(t('Ad Soyad')) ?>">
        <input required type="email" name="email" placeholder="<?= e(t('E-posta')) ?>">
        <input name="phone" placeholder="<?= e(t('Telefon')) ?>">
        <input name="subject" placeholder="<?= e(t('Konu')) ?>">
        <textarea required name="message" rows="5" placeholder="<?= e(t('Mesajınız')) ?>"></textarea>
        <button class="sbx-btn sbx-btn-dark desktop-only" type="submit" id="contactSubmitBtn"><?= e(t('Mesajı Gönder')) ?></button>
        <p id="contactFormMsg" style="display:none;font-size:14px;margin-top:8px"></p>
      </form>
      <script>
      document.getElementById('contactForm').addEventListener('submit',function(e){
        e.preventDefault();
        const btn=document.getElementById('contactSubmitBtn'),msg=document.getElementById('contactFormMsg');
        btn.disabled=true;btn.textContent='...';
        fetch('/contact-submit',{method:'POST',body:new FormData(this)})
          .then(r=>r.json()).then(d=>{
            msg.style.display='block';
            if(d.ok){msg.style.color='#006241';msg.textContent=d.msg||'OK';this.reset();}
            else{msg.style.color='#c0392b';msg.textContent=d.error||'Error';}
          }).catch(()=>{msg.style.display='block';msg.style.color='#c0392b';msg.textContent='Error';})
          .finally(()=>{btn.disabled=false;btn.textContent=<?= json_encode(t('Mesajı Gönder')) ?>;});
      });
      </script>
    </div>
  </div>
  <?php if ($maps): foreach ($maps as $m): ?>
    <div class="container map-wrap" id="subelerimiz" style="margin-top:40px">
      <h2><?= e(contentText('maps',(int)$m['id'],'title',$m['title'] ?: t('Konum'))) ?></h2>
      <iframe src="<?= e($m['embed_url']) ?>" loading="lazy" allowfullscreen title="map"></iframe>
    </div>
  <?php endforeach; else: ?>
    <div class="container map-wrap" id="subelerimiz" style="margin-top:40px">
      <h2><?= e(t('Mağazalarımız')) ?></h2>
      <p style="padding:24px;color:#666"><?= e(t('Harita bilgisi yönetim panelinden eklenebilir.')) ?></p>
    </div>
  <?php endif; ?>
</section>
<?php require_once __DIR__ . '/theme/footer.php'; ?>
