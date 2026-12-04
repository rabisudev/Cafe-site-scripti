<?php
$pageTitle = 'Dashboard';
require __DIR__ . '/partials/header.php';

ensureVideosTable();
ensureGalleryColumns();
ensureActivityLogTable();
$counts = [];
foreach (['products' => 'Ürün', 'blogs' => 'Blog', 'gallery' => 'Galeri', 'videos' => 'Video', 'categories' => 'Menü Kategorisi', 'sliders' => 'Slider', 'admins' => 'Yönetici'] as $t => $l) {
    try { $counts[$t] = $pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn(); } catch (Throwable $e) { $counts[$t] = 0; }
}
$activity = recentAdminActivity(8);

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
];
?>
<div class="admin-top">
  <div>
    <div class="admin-label">MILA YÖNETİM</div>
    <h1>Hoş geldin, <?= e($_SESSION['admin_username'] ?? 'MilaAdmin') ?></h1>
  </div>
  <a class="btn primary" href="/" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> Siteyi Gör</a>
</div>

<div class="stats">
  <?php foreach ($counts as $k => $v): ?>
    <div class="stat">
      <span><?= e(ucwords(str_replace('_', ' ', $k))) ?></span>
      <strong><?= (int)$v ?></strong>
    </div>
  <?php endforeach; ?>
</div>

<div class="panel">
  <h2>Hızlı İşlemler</h2>
  <div class="actions" style="gap:10px;flex-wrap:wrap">
    <a class="btn light" href="/admin/sliders">Slider Yönet</a>
    <a class="btn light" href="/admin/product-form">+ Ürün Ekle</a>
    <a class="btn light" href="/admin/blog-form">+ Blog Ekle</a>
    <a class="btn light" href="/admin/announcements">Duyurular</a>
    <a class="btn light" href="/admin/gallery">Galeri</a>
    <a class="btn light" href="/admin/videos">Videolar</a>
    <a class="btn light" href="/admin/languages">Diller</a>
    <a class="btn light" href="/admin/settings">Site Ayarları</a>
    <a class="btn primary" href="/admin/messages">Mesajlar</a>
    <a class="btn light" href="/admin/careers">Kariyer</a>
  </div>
</div>

<div class="panel" style="margin-top:20px">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:4px">
    <h2 style="margin:0">Son değişiklikler</h2>
    <a class="btn light" href="/admin/activity">Tümünü gör</a>
  </div>
  <?php if (!$activity): ?>
    <p style="color:#888;margin:0">Henüz kayıtlı aktivite yok. Panelde yaptığınız işlemler burada listelenir.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Tarih</th>
            <th>Yönetici</th>
            <th>İşlem</th>
            <th>Detay</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($activity as $row):
            $label = $actionLabels[$row['action']] ?? $row['action'];
            $who = $row['admin_username'] ?: ('#' . ($row['admin_id'] ?? '?'));
            $when = !empty($row['created_at']) ? date('d.m.Y H:i', strtotime($row['created_at'])) : '—';
          ?>
            <tr>
              <td style="white-space:nowrap"><?= e($when) ?></td>
              <td><strong><?= e($who) ?></strong></td>
              <td><?= e($label) ?></td>
              <td style="color:#666"><?= e((string)($row['detail'] ?? '')) ?><?php if (!empty($row['entity_type'])): ?> <span style="opacity:.6">· <?= e($row['entity_type']) ?><?= $row['entity_id'] ? ' #' . (int)$row['entity_id'] : '' ?></span><?php endif; ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
