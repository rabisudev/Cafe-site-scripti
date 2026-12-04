<?php
$pageTitle = 'Son Değişiklikler';
require __DIR__ . '/partials/header.php';
ensureActivityLogTable();

$perPage = 20;
$page = max(1, (int)($_GET['page'] ?? 1));

$total = 0;
try {
    $total = (int)$pdo->query('SELECT COUNT(*) FROM admin_activity')->fetchColumn();
} catch (Throwable $e) {
    $total = 0;
}
$totalPages = max(1, (int)ceil($total / $perPage));
if ($page > $totalPages) $page = $totalPages;
$offset = ($page - 1) * $perPage;

$rows = [];
try {
    $st = $pdo->prepare('SELECT * FROM admin_activity ORDER BY created_at DESC, id DESC LIMIT ? OFFSET ?');
    $st->bindValue(1, $perPage, PDO::PARAM_INT);
    $st->bindValue(2, $offset, PDO::PARAM_INT);
    $st->execute();
    $rows = $st->fetchAll() ?: [];
} catch (Throwable $e) {
    $rows = [];
}

$actionLabels = [
    'login' => 'Giriş yaptı',
    'blog_create' => 'Blog ekledi',
    'blog_update' => 'Blog güncelledi',
    'blog_delete' => 'Blog sildi',
    'product_create' => 'Ürün ekledi',
    'product_update' => 'Ürün güncelledi',
    'product_delete' => 'Ürün sildi',
    'settings_update' => 'Ayarları güncelledi',
    'languages_update' => 'Dilleri güncelledi',
    'languages_all' => 'Tüm dilleri açtı',
    'languages_none' => 'Diğer dilleri kapattı',
    'admin_create' => 'Yönetici ekledi',
    'admin_update' => 'Yönetici güncelledi',
    'admin_delete' => 'Yönetici sildi',
    'profile_update' => 'Profilini güncelledi',
    'slider_update' => 'Slider güncelledi',
    'category_update' => 'Kategori güncelledi',
    'ribbon_create' => 'Düzenli duyuru ekledi',
    'ribbon_update' => 'Düzenli duyuru güncelledi',
    'ribbon_delete' => 'Düzenli duyuru sildi',
    'ribbon_toggle' => 'Düzenli duyuru durumunu değiştirdi',
];

function activityPageUrl(int $p): string {
    return '/admin/activity' . ($p > 1 ? '?page=' . $p : '');
}
?>
<div class="admin-top">
  <div>
    <div class="admin-label">SİSTEM</div>
    <h1>Son Değişiklikler</h1>
  </div>
  <a class="btn" href="/admin/">Dashboard</a>
</div>

<div class="panel">
  <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px">
    <p style="margin:0;color:#777;font-size:13px">
      Toplam <strong><?= (int)$total ?></strong> kayıt
      <?php if ($total > 0): ?>
        · Sayfa <strong><?= (int)$page ?></strong> / <strong><?= (int)$totalPages ?></strong>
      <?php endif; ?>
    </p>
  </div>

  <?php if (!$rows): ?>
    <p style="color:#888;margin:0">Henüz kayıtlı aktivite yok.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th style="width:140px">Tarih</th>
            <th>Yönetici</th>
            <th>İşlem</th>
            <th>Detay</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row):
            $label = $actionLabels[$row['action']] ?? $row['action'];
            $who = $row['admin_username'] ?: ('#' . ($row['admin_id'] ?? '?'));
            $when = !empty($row['created_at']) ? date('d.m.Y H:i', strtotime($row['created_at'])) : '—';
          ?>
            <tr>
              <td style="white-space:nowrap"><?= e($when) ?></td>
              <td><strong><?= e($who) ?></strong></td>
              <td><?= e($label) ?></td>
              <td style="color:#666">
                <?= e((string)($row['detail'] ?? '')) ?>
                <?php if (!empty($row['entity_type'])): ?>
                  <span style="opacity:.6">· <?= e($row['entity_type']) ?><?= $row['entity_id'] ? ' #' . (int)$row['entity_id'] : '' ?></span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if ($totalPages > 1): ?>
      <nav class="admin-pagination" aria-label="Sayfalar">
        <?php if ($page > 1): ?>
          <a class="btn light" href="<?= e(activityPageUrl($page - 1)) ?>">‹ Önceki</a>
        <?php endif; ?>
        <?php
          $window = 2;
          $start = max(1, $page - $window);
          $endP = min($totalPages, $page + $window);
          $shown = [];
          $emit = function(int $i) use ($page, &$shown) {
              if (isset($shown[$i])) return;
              $shown[$i] = true;
              $cls = 'admin-page-num' . ($i === $page ? ' is-active' : '');
              if ($i === $page) {
                  echo '<span class="' . $cls . '" aria-current="page">' . $i . '</span>';
              } else {
                  echo '<a class="' . $cls . '" href="' . e(activityPageUrl($i)) . '">' . $i . '</a>';
              }
          };
          if ($start > 1) {
              $emit(1);
              if ($start > 2) echo '<span class="admin-page-gap">…</span>';
          }
          for ($i = $start; $i <= $endP; $i++) $emit($i);
          if ($endP < $totalPages) {
              if ($endP < $totalPages - 1) echo '<span class="admin-page-gap">…</span>';
              $emit($totalPages);
          }
        ?>
        <?php if ($page < $totalPages): ?>
          <a class="btn light" href="<?= e(activityPageUrl($page + 1)) ?>">Sonraki ›</a>
        <?php endif; ?>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
