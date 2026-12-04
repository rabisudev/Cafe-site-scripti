<?php
require_once __DIR__ . '/../config.php';
adminRequired();
$pageTitle = 'Mağazalar';
ensureStoresTable();
$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $district = trim($_POST['district'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $hours = trim($_POST['hours'] ?? '');
        $map_url = trim($_POST['map_url'] ?? '');
        $lat = trim($_POST['lat'] ?? '') ?: null;
        $lng = trim($_POST['lng'] ?? '') ?: null;
        $active = !empty($_POST['active']) ? 1 : 0;
        $sort = (int)($_POST['sort_order'] ?? 0);
        if ($name === '') {
            $error = 'Mağaza adı zorunlu.';
        } else {
            if ($id > 0) {
                $pdo->prepare('UPDATE stores SET name=?,address=?,city=?,district=?,phone=?,hours=?,map_url=?,lat=?,lng=?,active=?,sort_order=? WHERE id=?')
                    ->execute([$name, $address, $city, $district, $phone, $hours, $map_url, $lat, $lng, $active, $sort, $id]);
                $msg = 'Mağaza güncellendi.';
            } else {
                $pdo->prepare('INSERT INTO stores (name,address,city,district,phone,hours,map_url,lat,lng,active,sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
                    ->execute([$name, $address, $city, $district, $phone, $hours, $map_url, $lat, $lng, $active, $sort]);
                $msg = 'Mağaza eklendi.';
            }
            // başarılı kayıttan sonra edit'ten çık
            if (!$error) {
                header('Location: /admin/stores');
                exit;
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $pdo->prepare('DELETE FROM stores WHERE id=?')->execute([$id]);
            $msg = 'Silindi.';
        }
    }
}

$rows = $pdo->query('SELECT * FROM stores ORDER BY sort_order, id')->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $st = $pdo->prepare('SELECT * FROM stores WHERE id=?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: null;
}
require __DIR__ . '/partials/header.php';
?>
<div class="admin-top">
  <div>
    <div class="admin-label">LOKASYON</div>
    <h1>Mağazalar</h1>
  </div>
</div>

<?php if ($msg): ?><div class="alert ok"><?= e($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>

<div class="admin-grid-2">
  <div class="form-panel">
    <h2><?= $edit ? 'Mağaza Düzenle' : 'Yeni Mağaza' ?></h2>
    <form method="post" class="form-stack">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">

      <label>Ad *
        <input name="name" required value="<?= e($edit['name'] ?? '') ?>">
      </label>

      <label>Adres
        <textarea name="address" rows="2"><?= e($edit['address'] ?? '') ?></textarea>
      </label>

      <div class="form-row">
        <label>İl
          <input name="city" value="<?= e($edit['city'] ?? 'İzmir') ?>">
        </label>
        <label>İlçe
          <input name="district" value="<?= e($edit['district'] ?? '') ?>">
        </label>
      </div>

      <div class="form-row">
        <label>Telefon
          <input name="phone" value="<?= e($edit['phone'] ?? '') ?>">
        </label>
        <label>Çalışma saatleri
          <input name="hours" placeholder="09:00 – 22:00" value="<?= e($edit['hours'] ?? '') ?>">
        </label>
      </div>

      <label>Harita / Yol tarifi URL
        <input name="map_url" value="<?= e($edit['map_url'] ?? '') ?>" placeholder="https://maps.google.com/...">
      </label>

      <div class="form-row">
        <label>Lat
          <input name="lat" value="<?= e($edit['lat'] ?? '') ?>">
        </label>
        <label>Lng
          <input name="lng" value="<?= e($edit['lng'] ?? '') ?>">
        </label>
      </div>

      <div class="form-row">
        <label>Sıra
          <input type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>">
        </label>
        <label class="chk" style="margin-top:22px">
          <input type="checkbox" name="active" value="1" <?= !isset($edit['active']) || !empty($edit['active']) ? 'checked' : '' ?>>
          Aktif
        </label>
      </div>

      <div style="display:flex;gap:10px;margin-top:6px;flex-wrap:wrap">
        <button class="btn primary" type="submit"><?= $edit ? 'Güncelle' : 'Ekle' ?></button>
        <?php if ($edit): ?>
          <a class="btn light" href="/admin/stores">İptal</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2 style="margin:0">Kayıtlı Mağazalar</h2>
      <span class="muted"><?= count($rows) ?> adet</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Ad</th>
            <th>Şehir</th>
            <th>Saat</th>
            <th>Durum</th>
            <th style="width:130px">İşlem</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr>
              <td colspan="5" class="empty-state">Henüz mağaza eklenmemiş.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td>
                  <b><?= e($r['name']) ?></b>
                  <?php if (!empty($r['district'])): ?>
                    <div class="muted" style="font-size:12px;margin-top:2px"><?= e($r['district']) ?></div>
                  <?php endif; ?>
                </td>
                <td><?= e($r['city']) ?></td>
                <td><?= e($r['hours'] ?: '—') ?></td>
                <td>
                  <span class="status <?= $r['active'] ? 'on' : 'off' ?>">
                    <?= $r['active'] ? 'Aktif' : 'Pasif' ?>
                  </span>
                </td>
                <td class="actions">
                  <a href="?edit=<?= (int)$r['id'] ?>">Düzenle</a>
                  <form method="post" style="display:inline" onsubmit="return confirm('Bu mağaza silinsin mi?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button type="submit" class="link-danger">Sil</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
