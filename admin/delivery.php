<?php
require_once __DIR__.'/../config.php';
adminRequired();
$pageTitle = 'Delivery Partnerleri';
ensureDeliveryPartnersTable();

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $url = trim($_POST['url'] ?? '#') ?: '#';
        $button = trim($_POST['button_text'] ?? 'Sipariş Ver') ?: 'Sipariş Ver';
        $color = trim($_POST['color'] ?? '#006241') ?: '#006241';
        $active = !empty($_POST['active']) ? 1 : 0;
        $sort = (int)($_POST['sort_order'] ?? 0);
        if ($name === '') {
            $error = 'Partner adı zorunlu.';
        } else {
            $logo = null;
            $up = uploadFile('logo', 'delivery');
            if ($id > 0) {
                $row = $pdo->prepare('SELECT * FROM delivery_partners WHERE id=?');
                $row->execute([$id]);
                $existing = $row->fetch();
                if (!$existing) {
                    $error = 'Kayıt bulunamadı.';
                } else {
                    $logoPath = $existing['logo'];
                    if ($up) {
                        deleteFile($logoPath);
                        $logoPath = $up;
                    }
                    if (!empty($_POST['remove_logo'])) {
                        deleteFile($logoPath);
                        $logoPath = null;
                    }
                    $pdo->prepare('UPDATE delivery_partners SET name=?, logo=?, url=?, button_text=?, color=?, active=?, sort_order=? WHERE id=?')
                        ->execute([$name, $logoPath, $url, $button, $color, $active, $sort, $id]);
                    $msg = 'Partner güncellendi.';
                }
            } else {
                $pdo->prepare('INSERT INTO delivery_partners(name,logo,url,button_text,color,active,sort_order) VALUES(?,?,?,?,?,?,?)')
                    ->execute([$name, $up, $url, $button, $color, $active, $sort]);
                $msg = 'Partner eklendi.';
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $st = $pdo->prepare('SELECT logo FROM delivery_partners WHERE id=?');
        $st->execute([$id]);
        $logo = $st->fetchColumn();
        deleteFile($logo ?: null);
        $pdo->prepare('DELETE FROM delivery_partners WHERE id=?')->execute([$id]);
        $msg = 'Partner silindi.';
    }
}

$partners = $pdo->query('SELECT * FROM delivery_partners ORDER BY sort_order, id')->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $st = $pdo->prepare('SELECT * FROM delivery_partners WHERE id=?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: null;
}

require __DIR__.'/partials/header.php';
?>
<style>
.del-grid{display:grid;grid-template-columns:1.2fr .8fr;gap:24px}
@media(max-width:960px){.del-grid{grid-template-columns:1fr}}
.partner-table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.06)}
.partner-table th,.partner-table td{padding:12px 14px;border-bottom:1px solid #eee;text-align:left;font-size:14px}
.partner-table th{background:#f7f7f5;font-weight:600}
.partner-table img{height:36px;max-width:100px;object-fit:contain;background:#f3f3f3;border-radius:6px;padding:4px}
.swatch{display:inline-block;width:18px;height:18px;border-radius:4px;vertical-align:middle;margin-right:6px;border:1px solid rgba(0,0,0,.1)}
.form-card{background:#fff;border-radius:12px;padding:22px;box-shadow:0 1px 4px rgba(0,0,0,.06)}
.form-card label{display:block;margin-bottom:12px;font-size:13px;font-weight:600;color:#333}
.form-card input[type=text],.form-card input[type=url],.form-card input[type=number],.form-card input[type=color]{width:100%;padding:10px 12px;border:1px solid #ddd;border-radius:8px;font-size:14px;margin-top:4px}
.form-card .row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.form-actions{display:flex;gap:10px;margin-top:8px;flex-wrap:wrap}
.badge-on{background:#e6f4ea;color:#137333;padding:3px 8px;border-radius:999px;font-size:12px}
.badge-off{background:#fce8e6;color:#c5221f;padding:3px 8px;border-radius:999px;font-size:12px}
.hint{font-size:12px;color:#777;font-weight:400;margin-top:4px}
</style>

<div class="page-head" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px">
  <div>
    <h1 style="margin:0">Delivery Partnerleri</h1>
    <p style="margin:6px 0 0;color:#666;font-size:14px">Teslimat sayfasında görünen platform logoları ve linkleri.</p>
  </div>
  <a class="btn" href="<?= e(langPath('delivery')) ?>" target="_blank" style="text-decoration:none"><i class="fa-solid fa-arrow-up-right-from-square"></i> Sayfayı Gör</a>
</div>

<?php if ($msg): ?><div class="alert success" style="background:#e6f4ea;color:#137333;padding:12px 16px;border-radius:8px;margin-bottom:16px"><?= e($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert" style="background:#fce8e6;color:#c5221f;padding:12px 16px;border-radius:8px;margin-bottom:16px"><?= e($error) ?></div><?php endif; ?>

<div class="del-grid">
  <div>
    <table class="partner-table">
      <thead>
        <tr>
          <th>Logo</th>
          <th>Ad</th>
          <th>Renk</th>
          <th>Sıra</th>
          <th>Durum</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$partners): ?>
          <tr><td colspan="6" style="color:#888">Henüz partner yok.</td></tr>
        <?php endif; ?>
        <?php foreach ($partners as $p): ?>
          <tr>
            <td><?php if ($p['logo']): ?><img src="/<?= e($p['logo']) ?>" alt=""><?php else: ?>—<?php endif; ?></td>
            <td>
              <strong><?= e($p['name']) ?></strong><br>
              <a href="<?= e($p['url']) ?>" target="_blank" style="font-size:12px;color:#666;word-break:break-all"><?= e($p['url']) ?></a>
            </td>
            <td><span class="swatch" style="background:<?= e($p['color']) ?>"></span><?= e($p['color']) ?></td>
            <td><?= (int)$p['sort_order'] ?></td>
            <td><?= $p['active'] ? '<span class="badge-on">Aktif</span>' : '<span class="badge-off">Pasif</span>' ?></td>
            <td style="white-space:nowrap">
              <a class="btn" href="?edit=<?= (int)$p['id'] ?>" style="padding:6px 10px;font-size:12px">Düzenle</a>
              <form method="post" style="display:inline" onsubmit="return confirm('Silinsin mi?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button class="btn" type="submit" style="padding:6px 10px;font-size:12px;background:#fce8e6;color:#c5221f;border:0;cursor:pointer">Sil</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="form-card">
    <h3 style="margin:0 0 16px"><?= $edit ? 'Partneri Düzenle' : 'Yeni Partner Ekle' ?></h3>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <label>Ad
        <input type="text" name="name" required value="<?= e($edit['name'] ?? '') ?>" placeholder="Yemeksepeti">
      </label>
      <label>Sipariş linki (URL)
        <input type="url" name="url" value="<?= e($edit['url'] ?? '#') ?>" placeholder="https://...">
      </label>
      <label>Buton yazısı
        <input type="text" name="button_text" value="<?= e($edit['button_text'] ?? 'Sipariş Ver') ?>">
      </label>
      <div class="row2">
        <label>Kart rengi
          <input type="color" name="color" value="<?= e($edit['color'] ?? '#006241') ?>">
        </label>
        <label>Sıra
          <input type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>">
        </label>
      </div>
      <label>Logo
        <input type="file" name="logo" accept="image/*">
        <div class="hint">PNG/SVG önerilir. Şeffaf arka planlı logo en iyi görünür.</div>
        <?php if (!empty($edit['logo'])): ?>
          <div style="margin-top:8px"><img src="/<?= e($edit['logo']) ?>" alt="" style="height:40px;background:#eee;padding:4px;border-radius:6px">
          <label style="display:inline;font-weight:400;margin-left:8px"><input type="checkbox" name="remove_logo" value="1"> Logoyu kaldır</label></div>
        <?php endif; ?>
      </label>
      <label style="display:flex;align-items:center;gap:8px;font-weight:500">
        <input type="checkbox" name="active" value="1" <?= !isset($edit['active']) || !empty($edit['active']) ? 'checked' : '' ?>> Aktif (sitede göster)
      </label>
      <div class="form-actions">
        <button class="btn primary" type="submit"><?= $edit ? 'Güncelle' : 'Ekle' ?></button>
        <?php if ($edit): ?><a class="btn" href="/admin/delivery">İptal</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
