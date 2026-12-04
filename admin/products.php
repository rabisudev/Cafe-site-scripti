<?php
$pageTitle = 'Ürünler';
require __DIR__ . '/partials/header.php';

if (isset($_GET['delete'])) {
    $st = $pdo->prepare('SELECT image FROM products WHERE id=?');
    $st->execute([(int)$_GET['delete']]);
    deleteFile($st->fetchColumn());
    $pdo->prepare('DELETE FROM products WHERE id=?')->execute([(int)$_GET['delete']]);
    header('Location: /admin/products');
    exit;
}
if (isset($_GET['toggle'])) {
    $pdo->prepare('UPDATE products SET active=1-active WHERE id=?')->execute([(int)$_GET['toggle']]);
    header('Location: /admin/products');
    exit;
}

// Kategoriler (filtre için)
$allCats = $pdo->query("SELECT c.*, pc.name parent_name FROM categories c
    LEFT JOIN categories pc ON pc.id = c.parent_id
    ORDER BY COALESCE(c.parent_id, c.id), c.sort_order, c.id")->fetchAll();

$catFilter = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$q = trim($_GET['q'] ?? '');

$sql = "SELECT p.*, c.name category_name, c.parent_id, pc.name parent_name
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    LEFT JOIN categories pc ON pc.id = c.parent_id
    WHERE 1=1";
$params = [];

if ($catFilter > 0) {
    $sql .= " AND (p.category_id = ? OR c.parent_id = ?)";
    $params[] = $catFilter;
    $params[] = $catFilter;
}
if ($q !== '') {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
$sql .= " ORDER BY p.sort_order, p.id DESC";

$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();
$total = count($rows);
?>
<div class="admin-top">
  <div>
    <div class="admin-label">MENÜ</div>
    <h1>Ürünler</h1>
  </div>
  <a class="btn primary" href="/admin/product-form"><i class="fa-solid fa-plus"></i> Ürün Ekle</a>
</div>

<div class="panel">
  <form class="filter-bar" method="get" action="/admin/products">
    <input type="search" name="q" placeholder="Ürün adı veya açıklama ara…" value="<?= e($q) ?>" autocomplete="off">
    <select name="cat" onchange="this.form.submit()">
      <option value="0">Tüm Kategoriler</option>
      <?php foreach ($allCats as $c): ?>
        <?php
          $label = contentText('categories', (int)$c['id'], 'name', $c['name']);
          if (!empty($c['parent_name'])) {
              $label = contentText('categories', (int)$c['parent_id'], 'name', $c['parent_name']) . ' › ' . $label;
          }
        ?>
        <option value="<?= (int)$c['id'] ?>" <?= $catFilter === (int)$c['id'] ? 'selected' : '' ?>>
          <?= e($label) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn light sm">Filtrele</button>
    <?php if ($q !== '' || $catFilter > 0): ?>
      <a href="/admin/products" class="btn light sm">Temizle</a>
    <?php endif; ?>
    <span class="filter-meta"><?= $total ?> ürün</span>
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:42%">Ürün</th>
          <th>Kategori</th>
          <th>Fiyat</th>
          <th>Durum</th>
          <th style="width:160px">İşlem</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr>
            <td colspan="5" class="empty-state">
              <?= ($q !== '' || $catFilter > 0) ? 'Filtrelere uygun ürün bulunamadı.' : 'Henüz ürün eklenmemiş.' ?>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <?php
            $catLabel = contentText('categories', (int)$r['category_id'], 'name', $r['category_name'] ?: '-');
            if (!empty($r['parent_name'])) {
                $parentLabel = contentText('categories', (int)$r['parent_id'], 'name', $r['parent_name']);
                $catLabel = $parentLabel . ' › ' . $catLabel;
            }
            ?>
            <tr>
              <td>
                <div class="table-product">
                  <?php if ($r['image']): ?>
                    <img src="../<?= e($r['image']) ?>" alt="">
                  <?php else: ?>
                    <div style="width:46px;height:46px;border-radius:10px;background:#eee;flex-shrink:0"></div>
                  <?php endif; ?>
                  <div>
                    <b><?= e(contentText('products', (int)$r['id'], 'name', $r['name'])) ?></b>
                    <?php if (!empty($r['sort_order'])): ?>
                      <div class="muted" style="font-size:11px;margin-top:2px">Sıra: <?= (int)$r['sort_order'] ?></div>
                    <?php endif; ?>
                  </div>
                </div>
              </td>
              <td><?= e($catLabel) ?></td>
              <td><strong>₺<?= number_format((float)$r['price'], 2, ',', '.') ?></strong></td>
              <td>
                <span class="status <?= $r['active'] ? 'on' : 'off' ?>">
                  <?= $r['active'] ? 'Aktif' : 'Pasif' ?>
                </span>
              </td>
              <td class="actions">
                <a href="/admin/product-form?id=<?= $r['id'] ?>">Düzenle</a>
                <a href="?toggle=<?= $r['id'] ?><?= $q !== '' ? '&q='.urlencode($q) : '' ?><?= $catFilter ? '&cat='.$catFilter : '' ?>">Durum</a>
                <a class="danger" href="?delete=<?= $r['id'] ?>" onclick="return confirm('Bu ürün silinsin mi?')">Sil</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
