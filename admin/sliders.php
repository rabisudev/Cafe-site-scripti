<?php
$pageTitle = 'Slider Yönetimi';
require __DIR__ . '/partials/header.php';

if (isset($_GET['delete'])) {
    $st = $pdo->prepare('SELECT image FROM sliders WHERE id=?');
    $st->execute([(int)$_GET['delete']]);
    deleteFile($st->fetchColumn());
    $pdo->prepare('DELETE FROM sliders WHERE id=?')->execute([(int)$_GET['delete']]);
    header('Location: /admin/sliders');
    exit;
}
if (isset($_GET['toggle'])) {
    $pdo->prepare('UPDATE sliders SET active=1-active WHERE id=?')->execute([(int)$_GET['toggle']]);
    header('Location: /admin/sliders');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $item = null;
    if ($id) {
        $q = $pdo->prepare('SELECT * FROM sliders WHERE id=?');
        $q->execute([$id]);
        $item = $q->fetch();
    }
    $eyebrow = trim($_POST['eyebrow'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $buttonText = trim($_POST['button_text'] ?? '');
    $buttonUrl = trim($_POST['button_url'] ?? '');
    $sort = (int)($_POST['sort_order'] ?? 0);
    $active = isset($_POST['active']) ? 1 : 0;
    $image = $item['image'] ?? '';
    $up = uploadFile('image', 'sliders');
    if ($up) {
        deleteFile($image);
        $image = $up;
    }
    if ($id) {
        $pdo->prepare('UPDATE sliders SET eyebrow=?,title=?,description=?,button_text=?,button_url=?,image=?,active=?,sort_order=? WHERE id=?')
            ->execute([$eyebrow, $title, $description, $buttonText, $buttonUrl, $image, $active, $sort, $id]);
    } elseif ($image) {
        $pdo->prepare('INSERT INTO sliders(eyebrow,title,description,button_text,button_url,image,active,sort_order) VALUES(?,?,?,?,?,?,?,?)')
            ->execute([$eyebrow, $title, $description, $buttonText, $buttonUrl, $image, $active, $sort]);
    }
    saveContentTranslations('sliders', $id ?: (int)$pdo->lastInsertId(), [
        'eyebrow' => $_POST['en_eyebrow'] ?? '',
        'title' => $_POST['en_title'] ?? '',
        'description' => $_POST['en_description'] ?? '',
        'button_text' => $_POST['en_button_text'] ?? ''
    ]);
    header('Location: /admin/sliders');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $q = $pdo->prepare('SELECT * FROM sliders WHERE id=?');
    $q->execute([(int)$_GET['edit']]);
    $edit = $q->fetch();
}
$rows = $pdo->query('SELECT * FROM sliders ORDER BY sort_order, id')->fetchAll();
?>
<div class="admin-top">
  <div>
    <div class="admin-label">ANA SAYFA</div>
    <h1>Slider Yönetimi</h1>
  </div>
</div>

<div class="split">
  <div class="form-panel">
    <h2><?= $edit ? 'Slider Düzenle' : 'Yeni Slider' ?></h2>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= e($edit['id'] ?? 0) ?>">

      <?= translationInput('eyebrow', 'Üst yazı', $edit ? contentText('sliders', (int)$edit['id'], 'eyebrow', '') : '') ?>
      <label>Üst yazı
        <input name="eyebrow" value="<?= e($edit['eyebrow'] ?? 'Mila Patisserie & Cafe') ?>">
      </label>

      <label>Başlık
        <textarea name="title" rows="2" required><?= e($edit['title'] ?? 'Kahve keyfine, tatlı bir mola.') ?></textarea>
      </label>
      <?= translationInput('title', 'Başlık', $edit ? contentText('sliders', (int)$edit['id'], 'title', '') : '', true, 2) ?>

      <label>Açıklama
        <textarea name="description" rows="3"><?= e($edit['description'] ?? '') ?></textarea>
      </label>
      <?= translationInput('description', 'Açıklama', $edit ? contentText('sliders', (int)$edit['id'], 'description', '') : '', true, 3) ?>

      <div class="form-grid">
        <label>Buton yazısı
          <input name="button_text" value="<?= e($edit['button_text'] ?? 'Menüyü Keşfet') ?>">
        </label>
        <?= translationInput('button_text', 'Buton yazısı', $edit ? contentText('sliders', (int)$edit['id'], 'button_text', '') : '') ?>
        <label>Buton linki
          <input name="button_url" value="<?= e($edit['button_url'] ?? '/menu') ?>">
        </label>
      </div>

      <label>Görsel
        <input type="file" name="image" accept="image/*" <?= $edit ? '' : 'required' ?>>
      </label>
      <?php if ($edit && !empty($edit['image'])): ?>
        <img class="preview" src="<?= e(baseUrl($edit['image'])) ?>" alt="Mevcut görsel">
      <?php endif; ?>

      <div class="form-grid">
        <label>Sıra
          <input type="number" name="sort_order" value="<?= e($edit['sort_order'] ?? 0) ?>">
        </label>
        <label class="check" style="margin-top:22px">
          <input type="checkbox" name="active" <?= ($edit === null || !empty($edit['active'])) ? 'checked' : '' ?>>
          Aktif
        </label>
      </div>

      <div style="display:flex;gap:10px;margin-top:8px;flex-wrap:wrap">
        <button class="btn primary" type="submit">Kaydet</button>
        <?php if ($edit): ?>
          <a class="btn light" href="/admin/sliders">Vazgeç</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2 style="margin:0">Slaytlar</h2>
      <span class="muted"><?= count($rows) ?> adet</span>
    </div>

    <div class="slider-admin-list">
      <?php if (!$rows): ?>
        <div class="empty-state">Henüz slider eklenmemiş.</div>
      <?php else: ?>
        <?php foreach ($rows as $r): ?>
          <div class="slider-admin-card">
            <?php if ($r['image']): ?>
              <img src="../<?= e($r['image']) ?>" alt="">
            <?php else: ?>
              <div style="width:140px;height:90px;border-radius:10px;background:#eee;flex-shrink:0"></div>
            <?php endif; ?>
            <div>
              <b><?= e(contentText('sliders', (int)$r['id'], 'title', $r['title'])) ?></b>
              <?php if (!empty($r['description'])): ?>
                <small><?= e(contentText('sliders', (int)$r['id'], 'description', $r['description'])) ?></small>
              <?php endif; ?>
              <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-top:6px">
                <span class="status <?= $r['active'] ? 'on' : 'off' ?>">
                  <?= $r['active'] ? 'Aktif' : 'Pasif' ?>
                </span>
                <span class="muted" style="font-size:12px">Sıra: <?= (int)$r['sort_order'] ?></span>
              </div>
              <div class="actions" style="margin-top:10px">
                <a href="?edit=<?= $r['id'] ?>">Düzenle</a>
                <a href="?toggle=<?= $r['id'] ?>">Durum</a>
                <a class="danger" href="?delete=<?= $r['id'] ?>" onclick="return confirm('Bu slayt silinsin mi?')">Sil</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
