<?php
$pageTitle = 'Sayfalar';
require __DIR__ . '/partials/header.php';

// Auto-create pages table if missing
try {
    $pdo->query('SELECT 1 FROM pages LIMIT 1');
} catch (Throwable $e) {
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS pages (
          id int(11) NOT NULL AUTO_INCREMENT,
          title varchar(220) NOT NULL,
          slug varchar(240) NOT NULL,
          content longtext NOT NULL,
          meta_description text DEFAULT NULL,
          active tinyint(1) NOT NULL DEFAULT 1,
          sort_order int(11) DEFAULT 0,
          created_at timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (id),
          UNIQUE KEY slug (slug)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    } catch (Throwable $x) {}
}

if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM pages WHERE id=?')->execute([(int)$_GET['delete']]);
    header('Location: /admin/pages');
    exit;
}
if (isset($_GET['toggle'])) {
    $pdo->prepare('UPDATE pages SET active=1-active WHERE id=?')->execute([(int)$_GET['toggle']]);
    header('Location: /admin/pages');
    exit;
}

$rows = $pdo->query('SELECT * FROM pages ORDER BY sort_order, id DESC')->fetchAll();
?>
<div class="admin-top">
  <div>
    <div class="admin-label">İÇERİK</div>
    <h1>Sayfalar</h1>
  </div>
  <a class="btn primary" href="/admin/page-form">+ Sayfa Ekle</a>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Başlık</th>
          <th>Slug</th>
          <th>Durum</th>
          <th>İşlem</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="4" style="text-align:center;padding:24px;color:#888">Henüz sayfa yok.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><b><?= e($r['title']) ?></b></td>
            <td><code>/sayfa/<?= e($r['slug']) ?></code></td>
            <td><span class="status <?= $r['active'] ? 'on' : 'off' ?>"><?= $r['active'] ? 'Aktif' : 'Pasif' ?></span></td>
            <td class="actions">
              <a href="/admin/page-form?id=<?= $r['id'] ?>">Düzenle</a>
              <a href="?toggle=<?= $r['id'] ?>">Durum</a>
              <a class="danger" href="?delete=<?= $r['id'] ?>" onclick="return confirm('Silinsin mi?')">Sil</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
