<?php
require_once __DIR__ . '/../config.php';
adminRequired();

$pdo->exec("CREATE TABLE IF NOT EXISTS announcements (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    content TEXT NOT NULL,
    bg_color VARCHAR(7) NOT NULL DEFAULT '#1B1319',
    text_color VARCHAR(7) NOT NULL DEFAULT '#FFFFFF',
    status TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_announcements_active (status, sort_order, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

if (empty($_SESSION['announcement_csrf'])) {
    $_SESSION['announcement_csrf'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['announcement_csrf'];
$error = '';
$edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = (string)($_POST['csrf_token'] ?? '');
    if (!hash_equals($csrf, $postedToken)) {
        $error = 'Güvenlik doğrulaması başarısız. Sayfayı yenileyip tekrar deneyin.';
    } else {
        $action = (string)($_POST['action'] ?? 'save');
        $id = (int)($_POST['id'] ?? 0);
        if ($action === 'delete' && $id > 0) {
            $st = $pdo->prepare('DELETE FROM announcements WHERE id = ?');
            $st->execute([$id]);
            header('Location: /admin/announcements?deleted=1');
            exit;
        }
        if ($action === 'toggle' && $id > 0) {
            $st = $pdo->prepare('UPDATE announcements SET status = IF(status = 1, 0, 1) WHERE id = ?');
            $st->execute([$id]);
            header('Location: /admin/announcements?updated=1');
            exit;
        }
        if ($action === 'save') {
            $content = trim((string)($_POST['content'] ?? ''));
            $bg = (string)($_POST['bg_color'] ?? '#1B1319');
            $fg = (string)($_POST['text_color'] ?? '#FFFFFF');
            $status = isset($_POST['status']) ? 1 : 0;
            $sort = (int)($_POST['sort_order'] ?? 0);
            if ($content === '') {
                $error = 'Duyuru metni boş bırakılamaz.';
            } elseif (!preg_match('/^#[0-9a-fA-F]{6}$/', $bg) || !preg_match('/^#[0-9a-fA-F]{6}$/', $fg)) {
                $error = 'Lütfen geçerli renkler seçin.';
            } else {
                if ($id > 0) {
                    $st = $pdo->prepare('UPDATE announcements SET content=?, bg_color=?, text_color=?, status=?, sort_order=? WHERE id=?');
                    $st->execute([$content, $bg, $fg, $status, $sort, $id]);
                } else {
                    $st = $pdo->prepare('INSERT INTO announcements (content,bg_color,text_color,status,sort_order) VALUES (?,?,?,?,?)');
                    $st->execute([$content, $bg, $fg, $status, $sort]);
                }
                header('Location: /admin/announcements?saved=1');
                exit;
            }
            $edit = ['id'=>$id, 'content'=>$content, 'bg_color'=>$bg, 'text_color'=>$fg, 'status'=>$status, 'sort_order'=>$sort];
        }
    }
}

if (!$edit && isset($_GET['edit'])) {
    $st = $pdo->prepare('SELECT * FROM announcements WHERE id = ? LIMIT 1');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: null;
}
$rows = $pdo->query('SELECT * FROM announcements ORDER BY sort_order ASC, id DESC')->fetchAll();
$pageTitle = 'Duyuru Yönetimi';
require __DIR__ . '/partials/header.php';
?>
<div class="admin-top">
  <div><div class="admin-label">SİTE İÇERİĞİ</div><h1>Duyuru Yönetimi</h1></div>
  <a class="btn light" href="/" target="_blank" rel="noopener">Siteyi Gör</a>
</div>
<?php if ($error !== ''): ?><div class="panel" style="border-left:4px solid #b84d43;color:#9b332b;"><?= e($error) ?></div><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><div class="panel" style="border-left:4px solid #6e7253;">Duyuru kaydedildi.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="panel" style="border-left:4px solid #6e7253;">Duyuru silindi.</div><?php endif; ?>
<div class="panel">
  <h2><?= $edit ? 'Duyuruyu Düzenle' : 'Yeni Duyuru Ekle' ?></h2>
  <form method="post" class="form-stack">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <label>Duyuru metni
      <textarea name="content" rows="3" required placeholder="Ürün stokları mağazaya göre değişebilir."><?= e($edit['content'] ?? '') ?></textarea>
    </label>
    <div class="form-grid">
      <label>Arka plan rengi
        <input type="color" name="bg_color" value="<?= e($edit['bg_color'] ?? '#1B1319') ?>">
      </label>
      <label>Yazı rengi
        <input type="color" name="text_color" value="<?= e($edit['text_color'] ?? '#FFFFFF') ?>">
      </label>
      <label>Sıralama
        <input type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>">
      </label>
    </div>
    <label style="display:flex;align-items:center;gap:9px;"><input type="checkbox" name="status" value="1" <?= !isset($edit['status']) || (int)$edit['status'] === 1 ? 'checked' : '' ?>> Yayında göster</label>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <button class="btn primary" type="submit"><?= $edit ? 'Değişiklikleri Kaydet' : 'Duyuru Ekle' ?></button>
      <?php if ($edit): ?><a class="btn light" href="/admin/announcements">Vazgeç</a><?php endif; ?>
    </div>
  </form>
</div>
<div class="panel">
  <h2>Mevcut Duyurular</h2>
  <div class="table-wrap"><table><thead><tr><th>Duyuru</th><th>Önizleme</th><th>Durum</th><th>Sıra</th><th>İşlemler</th></tr></thead><tbody>
  <?php if (!$rows): ?><tr><td colspan="5">Henüz duyuru eklenmemiş.</td></tr><?php endif; ?>
  <?php foreach ($rows as $row): ?>
    <tr>
      <td><?= e($row['content']) ?></td>
      <td><span style="display:block;padding:8px 12px;text-align:center;background:<?= e($row['bg_color']) ?>;color:<?= e($row['text_color']) ?>;border-radius:4px;max-width:260px;"><?= e($row['content']) ?></span></td>
      <td><?= (int)$row['status'] === 1 ? 'Aktif' : 'Pasif' ?></td>
      <td><?= (int)$row['sort_order'] ?></td>
      <td style="white-space:nowrap;">
        <a class="table-link" href="/admin/announcements?edit=<?= (int)$row['id'] ?>">Düzenle</a>
        <form method="post" style="display:inline-block;margin:0 5px;">
          <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><input type="hidden" name="action" value="toggle">
          <button class="table-link" type="submit" style="border:0;background:none;cursor:pointer;font:inherit;"><?= (int)$row['status'] === 1 ? 'Pasife Al' : 'Yayına Al' ?></button>
        </form>
        <form method="post" style="display:inline-block;margin:0;" onsubmit="return confirm('Bu duyuru silinsin mi?');">
          <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><input type="hidden" name="action" value="delete">
          <button class="danger" type="submit" style="border:0;background:none;cursor:pointer;font:inherit;">Sil</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
