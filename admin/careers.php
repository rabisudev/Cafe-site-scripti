<?php
$pageTitle = 'Kariyer Pozisyonları';
require __DIR__ . '/partials/header.php';

// Auto create table
try { $pdo->query('SELECT 1 FROM career_positions LIMIT 1'); }
catch (Throwable $e) {
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS career_positions (
          id int(11) NOT NULL AUTO_INCREMENT,
          title varchar(180) NOT NULL,
          description text,
          requirements text,
          apply_url varchar(500) DEFAULT NULL,
          active tinyint(1) NOT NULL DEFAULT 1,
          sort_order int(11) DEFAULT 0,
          created_at timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    } catch (Throwable $x) {}
}

if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM career_positions WHERE id=?')->execute([(int)$_GET['delete']]);
    header('Location: /admin/careers'); exit;
}
if (isset($_GET['toggle'])) {
    $pdo->prepare('UPDATE career_positions SET active=1-active WHERE id=?')->execute([(int)$_GET['toggle']]);
    header('Location: /admin/careers'); exit;
}

$rows = $pdo->query('SELECT * FROM career_positions ORDER BY sort_order, id')->fetchAll();
?>
<div class="admin-top">
  <div>
    <div class="admin-label">İÇERİK</div>
    <h1>Kariyer Pozisyonları</h1>
  </div>
  <a class="btn primary" href="/admin/career-form">+ Pozisyon Ekle</a>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Pozisyon</th>
          <th>Sıra</th>
          <th>Durum</th>
          <th>İşlem</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="4" style="text-align:center;padding:24px;color:#888">Henüz pozisyon yok.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><b><?= e($r['title']) ?></b></td>
            <td><?= (int)$r['sort_order'] ?></td>
            <td><span class="status <?= $r['active'] ? 'on' : 'off' ?>"><?= $r['active'] ? 'Aktif' : 'Pasif' ?></span></td>
            <td class="actions">
              <a href="/admin/career-form?id=<?= $r['id'] ?>">Düzenle</a>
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
