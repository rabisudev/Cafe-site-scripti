<?php
$pageTitle = 'Düzenli Duyuru';
require __DIR__ . '/partials/header.php';
ensurePromoRibbonsTable();

if (empty($_SESSION['promo_ribbon_csrf'])) {
    $_SESSION['promo_ribbon_csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['promo_ribbon_csrf'];
$error = '';
$msg = '';
$edit = null;

if (isset($_GET['edit'])) {
    $st = $pdo->prepare('SELECT * FROM promo_ribbons WHERE id=? LIMIT 1');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string)($_POST['csrf_token'] ?? '');
    if (!hash_equals($csrf, $token)) {
        $error = 'Güvenlik doğrulaması başarısız. Sayfayı yenileyin.';
    } else {
        $action = (string)($_POST['action'] ?? 'save');
        $id = (int)($_POST['id'] ?? 0);

        if ($action === 'delete' && $id > 0) {
            $pdo->prepare('DELETE FROM promo_ribbons WHERE id=?')->execute([$id]);
            logAdminActivity('ribbon_delete', 'promo_ribbons', $id);
            header('Location: /admin/promo-ribbons?deleted=1');
            exit;
        }
        if ($action === 'toggle' && $id > 0) {
            $pdo->prepare('UPDATE promo_ribbons SET status = IF(status=1,0,1) WHERE id=?')->execute([$id]);
            logAdminActivity('ribbon_toggle', 'promo_ribbons', $id);
            header('Location: /admin/promo-ribbons?updated=1');
            exit;
        }
        if ($action === 'save') {
            $leftText = trim((string)($_POST['left_text'] ?? ''));
            $linkText = trim((string)($_POST['link_text'] ?? ''));
            $linkUrl = trim((string)($_POST['link_url'] ?? '#'));
            $leftBg = (string)($_POST['left_bg'] ?? '#0B6B4F');
            $leftFg = (string)($_POST['left_text_color'] ?? '#FFFFFF');
            $linkColor = (string)($_POST['link_color'] ?? '#F5D76E');
            $rightText = trim((string)($_POST['right_text'] ?? ''));
            $rightBg = (string)($_POST['right_bg'] ?? '#F4F1EC');
            $rightFg = (string)($_POST['right_text_color'] ?? '#1B1319');
            $showClose = isset($_POST['show_close']) ? 1 : 0;
            $showLeft = isset($_POST['show_left']) ? 1 : 0;
            $linkNewTab = isset($_POST['link_new_tab']) ? 1 : 0;
            $status = isset($_POST['status']) ? 1 : 0;
            $sort = (int)($_POST['sort_order'] ?? 0);

            $hex = static function (string $c): bool {
                return (bool)preg_match('/^#[0-9a-fA-F]{6}$/', $c);
            };

            if ($leftText === '' && $rightText === '') {
                $error = 'Sol veya sağ metinden en az biri dolu olmalı.';
            } elseif (!$hex($leftBg) || !$hex($leftFg) || !$hex($linkColor) || !$hex($rightBg) || !$hex($rightFg)) {
                $error = 'Lütfen geçerli renk kodları seçin (#RRGGBB).';
            } else {
                if ($id > 0) {
                    $pdo->prepare('UPDATE promo_ribbons SET left_text=?, link_text=?, link_url=?, left_bg=?, left_text_color=?, link_color=?, right_text=?, right_bg=?, right_text_color=?, show_left=?, show_close=?, link_new_tab=?, status=?, sort_order=? WHERE id=?')
                        ->execute([$leftText, $linkText, $linkUrl ?: '#', $leftBg, $leftFg, $linkColor, $rightText, $rightBg, $rightFg, $showLeft, $showClose, $linkNewTab, $status, $sort, $id]);
                    logAdminActivity('ribbon_update', 'promo_ribbons', $id, $leftText ?: $rightText);
                } else {
                    $pdo->prepare('INSERT INTO promo_ribbons(left_text,link_text,link_url,left_bg,left_text_color,link_color,right_text,right_bg,right_text_color,show_left,show_close,link_new_tab,status,sort_order) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                        ->execute([$leftText, $linkText, $linkUrl ?: '#', $leftBg, $leftFg, $linkColor, $rightText, $rightBg, $rightFg, $showLeft, $showClose, $linkNewTab, $status, $sort]);
                    $id = (int)$pdo->lastInsertId();
                    logAdminActivity('ribbon_create', 'promo_ribbons', $id, $leftText ?: $rightText);
                }
                header('Location: /admin/promo-ribbons?saved=1');
                exit;
            }
            $edit = [
                'id' => $id,
                'left_text' => $leftText,
                'link_text' => $linkText,
                'link_url' => $linkUrl,
                'left_bg' => $leftBg,
                'left_text_color' => $leftFg,
                'link_color' => $linkColor,
                'right_text' => $rightText,
                'right_bg' => $rightBg,
                'right_text_color' => $rightFg,
                'show_left' => $showLeft,
                'show_close' => $showClose,
                'link_new_tab' => $linkNewTab,
                'status' => $status,
                'sort_order' => $sort,
            ];
        }
    }
}

if (isset($_GET['saved'])) $msg = 'Düzenli duyuru kaydedildi.';
if (isset($_GET['deleted'])) $msg = 'Duyuru silindi.';
if (isset($_GET['updated'])) $msg = 'Durum güncellendi.';

$rows = $pdo->query('SELECT * FROM promo_ribbons ORDER BY sort_order ASC, id DESC')->fetchAll();
$e = static function (?array $row, string $key, $default = '') {
    return e((string)($row[$key] ?? $default));
};
?>
<div class="admin-top">
  <div>
    <div class="admin-label">DUYURU</div>
    <h1>Düzenli Duyuru (Şerit Afiş)</h1>
  </div>
  <a class="btn" href="/admin/announcements">Klasik duyurular</a>
</div>

<?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

<div class="form-panel" style="margin-bottom:24px">
  <h2 style="margin:0 0 8px;font-size:18px"><?= $edit ? 'Düzenle #' . (int)$edit['id'] : 'Yeni düzenli duyuru' ?></h2>
  <p style="margin:0 0 16px;color:#777;font-size:13px;line-height:1.45">
    Solda ok uçlu renkli blok + link, sağda kampanya metni. Birden fazla ekleyebilir, aktif/pasif yapabilirsiniz.
    Sağ metinde <code>&lt;strong&gt;</code> ile kelime vurgulayabilirsiniz.
  </p>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">

    <div class="form-grid">
      <label>Sol metin
        <input name="left_text" value="<?= $e($edit, 'left_text', 'Kurumsal hediyeler, kurumlara özel fiyatlarıyla') ?>" placeholder="Sol blok metni">
      </label>
      <label>Link yazısı
        <input name="link_text" value="<?= $e($edit, 'link_text', 'ornek.com\'da') ?>" placeholder="görünen link metni">
      </label>
      <label>Link URL
        <input name="link_url" value="<?= $e($edit, 'link_url', '#') ?>" placeholder="https://...">
      </label>
      <label>Sıra
        <input type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>">
      </label>
    </div>

    <div class="form-grid">
      <label>Sol arka plan
        <input type="color" name="left_bg" value="<?= $e($edit, 'left_bg', '#0B6B4F') ?>">
      </label>
      <label>Sol yazı rengi
        <input type="color" name="left_text_color" value="<?= $e($edit, 'left_text_color', '#FFFFFF') ?>">
      </label>
      <label>Link rengi
        <input type="color" name="link_color" value="<?= $e($edit, 'link_color', '#F5D76E') ?>">
      </label>
      <label>Sağ arka plan
        <input type="color" name="right_bg" value="<?= $e($edit, 'right_bg', '#F4F1EC') ?>">
      </label>
      <label>Sağ yazı rengi
        <input type="color" name="right_text_color" value="<?= $e($edit, 'right_text_color', '#1B1319') ?>">
      </label>
    </div>

    <label>Sağ metin
      <textarea name="right_text" rows="3" placeholder="1250 TL VE ÜZERİ SİPARİŞLERİNİZDE <strong>KARGO BEDAVA!</strong>"><?= $e($edit, 'right_text', '1250 TL VE ÜZERİ SİPARİŞLERİNİZDE <strong>KARGO BEDAVA!</strong>') ?></textarea>
    </label>

    <div style="display:flex;flex-wrap:wrap;gap:18px;margin:12px 0 18px">
      <label class="check" style="display:flex;align-items:center;gap:8px">
        <input type="checkbox" name="status" value="1" <?= !isset($edit['status']) || !empty($edit['status']) ? 'checked' : '' ?>> Aktif
      </label>
      <label class="check" style="display:flex;align-items:center;gap:8px">
        <input type="checkbox" name="show_left" value="1" <?= !isset($edit['show_left']) || !empty($edit['show_left']) ? 'checked' : '' ?>> Sol kısmı göster
      </label>
      <label class="check" style="display:flex;align-items:center;gap:8px">
        <input type="checkbox" name="show_close" value="1" <?= !isset($edit['show_close']) || !empty($edit['show_close']) ? 'checked' : '' ?>> Çarpı (kapat) butonu göster
      </label>
      <label class="check" style="display:flex;align-items:center;gap:8px">
        <input type="checkbox" name="link_new_tab" value="1" <?= !isset($edit['link_new_tab']) || !empty($edit['link_new_tab']) ? 'checked' : '' ?>> Linki yeni sekmede aç
      </label>
    </div>

    <button class="btn primary" type="submit">Kaydet</button>
    <?php if ($edit): ?><a class="btn" href="/admin/promo-ribbons">Yeni kayıt</a><?php endif; ?>
  </form>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Önizleme</th>
          <th>Durum</th>
          <th>Sol</th>
          <th>Çarpı</th>
          <th>Yeni sekme</th>
          <th>Sıra</th>
          <th>İşlem</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="7">Henüz düzenli duyuru yok.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td style="min-width:280px">
              <div style="display:flex;align-items:stretch;border-radius:6px;overflow:hidden;font-size:12px;line-height:1.3;max-width:420px">
                <div style="background:<?= e($r['left_bg']) ?>;color:<?= e($r['left_text_color']) ?>;padding:8px 12px;flex:1">
                  <?= e($r['left_text']) ?>
                  <?php if ($r['link_text']): ?><div style="color:<?= e($r['link_color']) ?>;text-decoration:underline;margin-top:2px"><?= e($r['link_text']) ?></div><?php endif; ?>
                </div>
                <div style="background:<?= e($r['right_bg']) ?>;color:<?= e($r['right_text_color']) ?>;padding:8px 12px;flex:1.2"><?= strip_tags((string)$r['right_text'], '<strong><b><em><span><br>') ?></div>
              </div>
            </td>
            <td><?= !empty($r['status']) ? 'Aktif' : 'Pasif' ?></td>
            <td><?= (!isset($r['show_left']) || !empty($r['show_left'])) ? 'Açık' : 'Kapalı' ?></td>
            <td><?= !empty($r['show_close']) ? 'Açık' : 'Kapalı' ?></td>
            <td><?= (!isset($r['link_new_tab']) || !empty($r['link_new_tab'])) ? 'Evet' : 'Hayır' ?></td>
            <td><?= (int)$r['sort_order'] ?></td>
            <td style="white-space:nowrap">
              <a class="table-link" href="/admin/promo-ribbons?edit=<?= (int)$r['id'] ?>">Düzenle</a>
              <form method="post" style="display:inline">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="action" value="toggle">
                <button type="submit" class="table-link" style="border:0;background:none;cursor:pointer;font:inherit"><?= !empty($r['status']) ? 'Pasife Al' : 'Yayına Al' ?></button>
              </form>
              <form method="post" style="display:inline" onsubmit="return confirm('Silinsin mi?')">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="action" value="delete">
                <button type="submit" class="danger" style="border:0;background:none;cursor:pointer;font:inherit">Sil</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
