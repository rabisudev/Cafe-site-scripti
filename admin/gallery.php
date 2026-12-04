<?php
$pageTitle = 'Galeri';
require __DIR__ . '/partials/header.php';

ensureGalleryColumns();

if (isset($_GET['delete'])) {
    $st = $pdo->prepare('SELECT image FROM gallery WHERE id=?');
    $st->execute([(int)$_GET['delete']]);
    deleteFile($st->fetchColumn());
    $pdo->prepare('DELETE FROM gallery WHERE id=?')->execute([(int)$_GET['delete']]);
    header('Location: /admin/gallery');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $item = null;
    if ($id) {
        $q = $pdo->prepare('SELECT * FROM gallery WHERE id=?');
        $q->execute([$id]);
        $item = $q->fetch();
    }
    $image = $item['image'] ?? '';
    $up = uploadFile('image', 'gallery');
    if ($up) {
        if ($image) deleteFile($image);
        $image = $up;
    }
    if ($id && $item) {
        if ($image === '' && !empty($item['image'])) $image = $item['image'];
        $pdo->prepare('UPDATE gallery SET title=?, description=?, image=? WHERE id=?')
            ->execute([$title, $description, $image, $id]);
        $gid = $id;
    } elseif ($image) {
        $pdo->prepare('INSERT INTO gallery(title, description, image) VALUES(?,?,?)')
            ->execute([$title, $description, $image]);
        $gid = (int)$pdo->lastInsertId();
    } else {
        $gid = 0;
    }
    if ($gid) {
        saveContentTranslations('gallery', $gid, [
            'title' => $_POST['en_title'] ?? '',
            'description' => $_POST['en_description'] ?? '',
        ]);
    }
    header('Location: /admin/gallery');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $q = $pdo->prepare('SELECT * FROM gallery WHERE id=?');
    $q->execute([(int)$_GET['edit']]);
    $edit = $q->fetch();
}
$rows = $pdo->query('SELECT * FROM gallery ORDER BY created_at DESC, id DESC')->fetchAll();
?>
<div class="admin-top">
  <div>
    <div class="admin-label">GÖRSELLER</div>
    <h1>Galeri</h1>
  </div>
</div>
<div class="split">
  <div class="form-panel">
    <h2><?= $edit ? 'Resim Düzenle' : 'Resim Ekle' ?></h2>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <label>Başlık / Resim adı
        <input name="title" value="<?= e($edit['title'] ?? '') ?>">
      </label>
      <?= translationInput('title', 'Başlık', $edit ? contentText('gallery', (int)$edit['id'], 'title', '') : '') ?>
      <label>Açıklama
        <textarea name="description" rows="3"><?= e($edit['description'] ?? '') ?></textarea>
      </label>
      <?= translationInput('description', 'Açıklama', $edit ? contentText('gallery', (int)$edit['id'], 'description', '') : '', true, 3) ?>
      <label>Resim
        <input type="file" name="image" accept="image/*" <?= $edit ? '' : 'required' ?>>
      </label>
      <?php if (!empty($edit['image'])): ?>
        <div style="margin:8px 0"><img src="../<?= e($edit['image']) ?>" alt="" style="max-width:180px;border-radius:8px"></div>
      <?php endif; ?>
      <button class="btn primary" type="submit"><?= $edit ? 'Güncelle' : 'Yükle' ?></button>
      <?php if ($edit): ?>
        <a class="btn light" href="/admin/gallery">İptal</a>
      <?php endif; ?>
    </form>
  </div>
  <div class="panel">
    <div class="gallery-grid">
      <?php foreach ($rows as $r): ?>
        <div class="gallery-item">
          <img src="../<?= e($r['image']) ?>" alt="">
          <div>
            <span><?= e(contentText('gallery', (int)$r['id'], 'title', $r['title'])) ?></span>
            <?php if (!empty($r['created_at'])): ?>
              <small style="display:block;opacity:.65;margin-top:2px"><?= date('d.m.Y', strtotime($r['created_at'])) ?></small>
            <?php endif; ?>
            <a class="table-link" href="?edit=<?= (int)$r['id'] ?>">Düzenle</a>
            <a class="danger" href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Silinsin mi?')">Sil</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
