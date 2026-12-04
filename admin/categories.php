<?php
$pageTitle = 'Menü Kategorileri';
require __DIR__ . '/partials/header.php';

// Ensure columns exist
try {
    $pdo->query("SELECT image, parent_id FROM categories LIMIT 1");
} catch (Throwable $e) {
    try { $pdo->exec("ALTER TABLE categories ADD COLUMN parent_id INT(11) DEFAULT NULL AFTER id"); } catch (Throwable $x) {}
    try { $pdo->exec("ALTER TABLE categories ADD COLUMN image VARCHAR(255) DEFAULT NULL AFTER name"); } catch (Throwable $x) {}
    try { $pdo->exec("ALTER TABLE categories ADD KEY parent_id (parent_id)"); } catch (Throwable $x) {}
}
try {
    $pdo->query("SELECT slug FROM categories LIMIT 1");
} catch (Throwable $e) {
    try { $pdo->exec("ALTER TABLE categories ADD COLUMN slug VARCHAR(180) DEFAULT NULL AFTER name"); } catch (Throwable $x) {}
    try { $pdo->exec("ALTER TABLE categories ADD UNIQUE KEY slug (slug)"); } catch (Throwable $x) {}
}
ensureCategorySlugs();

if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    // Alt kategorileri de üst kategoriye taşı veya sil
    $pdo->prepare('UPDATE categories SET parent_id = NULL WHERE parent_id = ?')->execute([$delId]);
    $st = $pdo->prepare('SELECT image FROM categories WHERE id = ?');
    $st->execute([$delId]);
    $img = $st->fetchColumn();
    deleteFile($img);
    $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$delId]);
    header('Location: /admin/categories');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $sort = (int)($_POST['sort_order'] ?? 0);
    $parent = (int)($_POST['parent_id'] ?? 0);
    if ($parent === $id) $parent = 0; // kendi kendinin altı olamaz

    if ($slug === '' && $name !== '') {
        $slug = slugify($name);
    } else {
        $slug = slugify($slug);
    }
    // Unique slug
    if ($slug !== '') {
        $base = $slug;
        $i = 2;
        while (true) {
            $st = $pdo->prepare('SELECT id FROM categories WHERE slug=? AND id<>? LIMIT 1');
            $st->execute([$slug, $id]);
            if (!$st->fetchColumn()) break;
            $slug = $base . '-' . $i;
            $i++;
        }
    }

    $image = '';
    if ($id) {
        $st = $pdo->prepare('SELECT image FROM categories WHERE id = ?');
        $st->execute([$id]);
        $image = (string)$st->fetchColumn();
    }
    $up = uploadFile('image', 'categories');
    if ($up) {
        deleteFile($image);
        $image = $up;
    }
    if (!empty($_POST['remove_image'])) {
        deleteFile($image);
        $image = '';
    }

    if ($name) {
        if ($id) {
            $pdo->prepare('UPDATE categories SET name=?, slug=?, sort_order=?, parent_id=?, image=? WHERE id=?')
                ->execute([$name, $slug ?: null, $sort, $parent ?: null, $image ?: null, $id]);
        } else {
            $pdo->prepare('INSERT INTO categories(name, slug, sort_order, parent_id, image) VALUES(?,?,?,?,?)')
                ->execute([$name, $slug ?: null, $sort, $parent ?: null, $image ?: null]);
            $id = (int)$pdo->lastInsertId();
        }
        saveContentTranslations('categories', $id, ['name' => $_POST['en_name'] ?? '']);
    }
    header('Location: /admin/categories');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $st = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch();
}

$all = $pdo->query('SELECT * FROM categories ORDER BY sort_order, id')->fetchAll();
$byParent = [];
foreach ($all as $r) {
    $pid = (int)($r['parent_id'] ?? 0);
    $byParent[$pid][] = $r;
}
$parents = $byParent[0] ?? [];
?>
<div class="admin-top">
  <div>
    <div class="admin-label">MENÜ</div>
    <h1>Kategoriler & Alt Kategoriler</h1>
  </div>
</div>

<div class="split">
  <div class="form-panel">
    <h2><?= $edit ? 'Düzenle' : 'Yeni Kategori' ?></h2>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= e($edit['id'] ?? '0') ?>">

      <label>Kategori adı
        <input name="name" required value="<?= e($edit['name'] ?? '') ?>">
      </label>
      <?= translationInput('name', 'Kategori adı', $edit ? contentText('categories', (int)$edit['id'], 'name', '') : '') ?>

      <label>Slug (URL)
        <input name="slug" value="<?= e($edit['slug'] ?? '') ?>" placeholder="ör. kahveler">
      </label>

      <label>Üst Kategori (Alt kategori yapmak için seçin)
        <select name="parent_id">
          <option value="0">— Ana Kategori —</option>
          <?php foreach ($all as $c): ?>
            <?php if ($edit && (int)$c['id'] === (int)$edit['id']) continue; ?>
            <?php if (!empty($c['parent_id'])) continue; // sadece ana kategoriler üst olabilir ?>
            <option value="<?= (int)$c['id'] ?>" <?= ((int)($edit['parent_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>>
              <?= e(contentText('categories', (int)$c['id'], 'name', $c['name'])) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <label>Sıra
        <input type="number" name="sort_order" value="<?= e($edit['sort_order'] ?? '0') ?>">
      </label>

      <label>Kategori Görseli
        <input type="file" name="image" accept="image/*">
        <?php if (!empty($edit['image'])): ?>
          <div class="current-image" style="margin-top:10px">
            <img src="/<?= e($edit['image']) ?>" alt="" style="max-height:100px;border-radius:8px;display:block">
            <label style="margin-top:8px;display:flex;align-items:center;gap:6px;font-size:13px">
              <input type="checkbox" name="remove_image" value="1"> Görseli kaldır
            </label>
          </div>
        <?php endif; ?>
        <small class="form-help">Yoksa ana sayfada "Mila" yazısı görünür.</small>
      </label>

      <button class="btn primary" style="margin-top:12px">Kaydet</button>
      <?php if ($edit): ?>
        <a href="/admin/categories" class="btn" style="margin-left:8px">İptal</a>
      <?php endif; ?>
    </form>
  </div>

  <div class="panel">
    <h2>Mevcut Kategoriler</h2>
    <div class="category-list">
      <?php if (!$parents): ?>
        <p class="empty-state">Henüz kategori yok.</p>
      <?php endif; ?>
      <?php foreach ($parents as $r): ?>
        <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #eee">
          <span style="display:flex;align-items:center;gap:10px">
            <?php if (!empty($r['image'])): ?>
              <img src="/<?= e($r['image']) ?>" alt="" style="width:36px;height:36px;object-fit:cover;border-radius:50%">
            <?php else: ?>
              <span style="width:36px;height:36px;border-radius:50%;background:#f0ebe3;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:#8a7355">Mila</span>
            <?php endif; ?>
            <strong><?= e(contentText('categories', (int)$r['id'], 'name', $r['name'])) ?></strong>
            <small style="color:#999">(Ana)</small>
          </span>
          <span>
            <a class="table-link" href="?edit=<?= (int)$r['id'] ?>">Düzenle</a>
            <a class="table-link danger" href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Silinsin mi? Alt kategoriler ana kategoriye taşınır.')">Sil</a>
          </span>
        </div>
        <?php
        $subs = $byParent[(int)$r['id']] ?? [];
        foreach ($subs as $sub):
        ?>
          <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0 8px 28px;border-bottom:1px solid #f5f5f5;background:#fafafa">
            <span style="display:flex;align-items:center;gap:10px">
              <?php if (!empty($sub['image'])): ?>
                <img src="/<?= e($sub['image']) ?>" alt="" style="width:28px;height:28px;object-fit:cover;border-radius:50%">
              <?php else: ?>
                <span style="width:28px;height:28px;border-radius:50%;background:#f0ebe3;display:inline-flex;align-items:center;justify-content:center;font-size:10px;font-weight:600;color:#8a7355">Mila</span>
              <?php endif; ?>
              <span>↳ <?= e(contentText('categories', (int)$sub['id'], 'name', $sub['name'])) ?></span>
              <small style="color:#999">(Alt)</small>
            </span>
            <span>
              <a class="table-link" href="?edit=<?= (int)$sub['id'] ?>">Düzenle</a>
              <a class="table-link danger" href="?delete=<?= (int)$sub['id'] ?>" onclick="return confirm('Silinsin mi?')">Sil</a>
            </span>
          </div>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
