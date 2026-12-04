<?php
$pageTitle = 'Videolar';
require __DIR__ . '/partials/header.php';

ensureVideosTable();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $st = $pdo->prepare('SELECT thumbnail FROM videos WHERE id=?');
    $st->execute([$id]);
    deleteFile($st->fetchColumn());
    $pdo->prepare('DELETE FROM videos WHERE id=?')->execute([$id]);
    header('Location: /admin/videos');
    exit;
}
if (isset($_GET['toggle'])) {
    $pdo->prepare('UPDATE videos SET active=1-active WHERE id=?')->execute([(int)$_GET['toggle']]);
    header('Location: /admin/videos');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $item = null;
    if ($id) {
        $q = $pdo->prepare('SELECT * FROM videos WHERE id=?');
        $q->execute([$id]);
        $item = $q->fetch();
    }
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $embedUrl = trim($_POST['embed_url'] ?? '');
    $sort = (int)($_POST['sort_order'] ?? 0);
    $active = isset($_POST['active']) ? 1 : 0;
    $thumbnail = $item['thumbnail'] ?? '';
    $up = uploadFile('thumbnail', 'videos');
    if ($up) {
        deleteFile($thumbnail);
        $thumbnail = $up;
    }
    // Normalize common YouTube/Vimeo share URLs into embed form
    if ($embedUrl !== '') {
        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/shorts/)([A-Za-z0-9_-]{6,})~', $embedUrl, $m)) {
            $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
        } elseif (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $embedUrl, $m)) {
            $embedUrl = 'https://player.vimeo.com/video/' . $m[1];
        }
    }
    if ($id) {
        $pdo->prepare('UPDATE videos SET title=?,description=?,embed_url=?,thumbnail=?,active=?,sort_order=? WHERE id=?')
            ->execute([$title, $description, $embedUrl, $thumbnail, $active, $sort, $id]);
        $vid = $id;
    } else {
        $pdo->prepare('INSERT INTO videos(title,description,embed_url,thumbnail,active,sort_order) VALUES(?,?,?,?,?,?)')
            ->execute([$title, $description, $embedUrl, $thumbnail, $active, $sort]);
        $vid = (int)$pdo->lastInsertId();
    }
    saveContentTranslations('videos', $vid, [
        'title' => $_POST['en_title'] ?? '',
        'description' => $_POST['en_description'] ?? '',
    ]);
    header('Location: /admin/videos');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $q = $pdo->prepare('SELECT * FROM videos WHERE id=?');
    $q->execute([(int)$_GET['edit']]);
    $edit = $q->fetch();
}
$rows = $pdo->query('SELECT * FROM videos ORDER BY sort_order, id DESC')->fetchAll();
?>
<div class="admin-top">
  <div>
    <div class="admin-label">MEDYA</div>
    <h1>Videolar</h1>
  </div>
</div>

<div class="split">
  <div class="form-panel">
    <h2><?= $edit ? 'Video Düzenle' : 'Video Ekle' ?></h2>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <label>Başlık
        <input name="title" required value="<?= e($edit['title'] ?? '') ?>">
      </label>
      <?= translationInput('title', 'Başlık', $edit ? contentText('videos', (int)$edit['id'], 'title', '') : '') ?>
      <label>Açıklama
        <textarea name="description" rows="4"><?= e($edit['description'] ?? '') ?></textarea>
      </label>
      <?= translationInput('description', 'Açıklama', $edit ? contentText('videos', (int)$edit['id'], 'description', '') : '', true, 4) ?>
      <label>Embed / Video URL
        <input name="embed_url" placeholder="https://www.youtube.com/watch?v=... veya embed URL" value="<?= e($edit['embed_url'] ?? '') ?>">
      </label>
      <p class="hint" style="margin-top:-8px;opacity:.7;font-size:13px">YouTube veya Vimeo linki yapıştırın; otomatik embed formatına çevrilir.</p>
      <label>Kapak görseli (opsiyonel)
        <input type="file" name="thumbnail" accept="image/*">
      </label>
      <?php if (!empty($edit['thumbnail'])): ?>
        <div style="margin:8px 0"><img src="../<?= e($edit['thumbnail']) ?>" alt="" style="max-width:180px;border-radius:8px"></div>
      <?php endif; ?>
      <label>Sıra
        <input type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>">
      </label>
      <label class="check">
        <input type="checkbox" name="active" value="1" <?= !isset($edit['active']) || !empty($edit['active']) ? 'checked' : '' ?>> Aktif
      </label>
      <button class="btn primary" type="submit"><?= $edit ? 'Güncelle' : 'Ekle' ?></button>
      <?php if ($edit): ?>
        <a class="btn light" href="/admin/videos">İptal</a>
      <?php endif; ?>
    </form>
  </div>

  <div class="panel">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Başlık</th>
            <th>Tarih</th>
            <th>Durum</th>
            <th>Sıra</th>
            <th>İşlem</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="5">Henüz video eklenmemiş.</td></tr>
          <?php else: foreach ($rows as $r): ?>
            <tr>
              <td>
                <strong><?= e(contentText('videos', (int)$r['id'], 'title', $r['title'])) ?></strong>
                <?php if (!empty($r['embed_url'])): ?>
                  <div style="font-size:12px;opacity:.65;margin-top:2px;max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= e($r['embed_url']) ?></div>
                <?php endif; ?>
              </td>
              <td><?= !empty($r['created_at']) ? date('d.m.Y', strtotime($r['created_at'])) : '—' ?></td>
              <td>
                <a href="?toggle=<?= (int)$r['id'] ?>" class="table-link"><?= !empty($r['active']) ? 'Aktif' : 'Pasif' ?></a>
              </td>
              <td><?= (int)$r['sort_order'] ?></td>
              <td>
                <a class="table-link" href="?edit=<?= (int)$r['id'] ?>">Düzenle</a>
                <a class="table-link" href="/video.php?id=<?= (int)$r['id'] ?>" target="_blank">Görüntüle</a>
                <a class="danger" href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Silinsin mi?')">Sil</a>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
