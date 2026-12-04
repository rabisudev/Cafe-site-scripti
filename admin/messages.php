<?php
$pageTitle = 'Gelen Mesajlar';
require __DIR__ . '/partials/header.php';

try { $pdo->query('SELECT 1 FROM contact_messages LIMIT 1'); }
catch (Throwable $e) {
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
          id int(11) NOT NULL AUTO_INCREMENT,
          name varchar(150) NOT NULL,
          email varchar(180) NOT NULL,
          phone varchar(40) DEFAULT NULL,
          subject varchar(200) DEFAULT NULL,
          message text NOT NULL,
          is_read tinyint(1) NOT NULL DEFAULT 0,
          created_at timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    } catch (Throwable $x) {}
}

if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM contact_messages WHERE id=?')->execute([(int)$_GET['delete']]);
    header('Location: /admin/messages'); exit;
}
if (isset($_GET['read'])) {
    $pdo->prepare('UPDATE contact_messages SET is_read=1 WHERE id=?')->execute([(int)$_GET['read']]);
    header('Location: /admin/messages'); exit;
}
if (isset($_GET['unread'])) {
    $pdo->prepare('UPDATE contact_messages SET is_read=0 WHERE id=?')->execute([(int)$_GET['unread']]);
    header('Location: /admin/messages'); exit;
}

$rows = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC')->fetchAll();
$unread = 0;
foreach ($rows as $r) if (!$r['is_read']) $unread++;
?>
<div class="admin-top">
  <div>
    <div class="admin-label">İLETİŞİM</div>
    <h1>Gelen Mesajlar <?= $unread ? '<span style="background:#e74c3c;color:#fff;font-size:13px;padding:2px 10px;border-radius:20px;margin-left:8px">'.$unread.' yeni</span>' : '' ?></h1>
  </div>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Durum</th>
          <th>Ad</th>
          <th>E-posta</th>
          <th>Telefon</th>
          <th>Konu</th>
          <th>Mesaj</th>
          <th>Tarih</th>
          <th>İşlem</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="8" style="text-align:center;padding:28px;color:#888">Henüz mesaj yok.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
          <tr style="<?= !$r['is_read'] ? 'background:#f0faf5;font-weight:600' : '' ?>">
            <td>
              <?php if (!$r['is_read']): ?>
                <span class="status on">Yeni</span>
              <?php else: ?>
                <span class="status off">Okundu</span>
              <?php endif; ?>
            </td>
            <td><?= e($r['name']) ?></td>
            <td><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></td>
            <td><?= e($r['phone'] ?: '-') ?></td>
            <td><?= e($r['subject'] ?: '-') ?></td>
            <td style="max-width:260px;white-space:pre-wrap;font-weight:400"><?= e(mb_strimwidth($r['message'], 0, 120, '…')) ?></td>
            <td style="white-space:nowrap;font-size:12px"><?= e(date('d.m.Y H:i', strtotime($r['created_at']))) ?></td>
            <td class="actions">
              <?php if (!$r['is_read']): ?>
                <a href="?read=<?= $r['id'] ?>">Okundu</a>
              <?php else: ?>
                <a href="?unread=<?= $r['id'] ?>">Okunmadı</a>
              <?php endif; ?>
              <a href="#msg-<?= $r['id'] ?>" onclick="document.getElementById('full-<?= $r['id'] ?>').style.display='block';return false">Detay</a>
              <a class="danger" href="?delete=<?= $r['id'] ?>" onclick="return confirm('Silinsin mi?')">Sil</a>
            </td>
          </tr>
          <tr id="full-<?= $r['id'] ?>" style="display:none;background:#fafafa">
            <td colspan="8" style="padding:16px 20px">
              <strong><?= e($r['name']) ?></strong> &lt;<?= e($r['email']) ?>&gt;<br>
              <?php if ($r['phone']): ?>Tel: <?= e($r['phone']) ?><br><?php endif; ?>
              <?php if ($r['subject']): ?>Konu: <?= e($r['subject']) ?><br><?php endif; ?>
              <div style="margin-top:10px;white-space:pre-wrap;line-height:1.6"><?= e($r['message']) ?></div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
