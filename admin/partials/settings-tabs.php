<?php
$__settingsTab = $__settingsTab ?? 'general';
$tabs = [
  'general' => ['url' => '/admin/settings', 'label' => 'Genel', 'icon' => 'fa-gear'],
  'home' => ['url' => '/admin/settings-home', 'label' => 'Ana Sayfa', 'icon' => 'fa-house'],
  'about' => ['url' => '/admin/settings-about', 'label' => 'Hakkımızda', 'icon' => 'fa-circle-info'],
  'app' => ['url' => '/admin/settings-app', 'label' => 'Uygulama & Delivery', 'icon' => 'fa-mobile-screen'],
  'career' => ['url' => '/admin/settings-career', 'label' => 'Kariyer', 'icon' => 'fa-briefcase'],
];
?>
<nav class="settings-tabs" style="display:flex;flex-wrap:wrap;gap:8px;margin:0 0 20px;padding:12px;background:#f7f5f3;border-radius:12px">
<?php foreach ($tabs as $id => $t): $active = $__settingsTab === $id; ?>
  <a href="<?= htmlspecialchars($t['url']) ?>" class="btn <?= $active ? 'primary' : '' ?>" style="text-decoration:none;<?= $active ? '' : 'background:#fff;color:#333;border:1px solid #ddd' ?>">
    <i class="fa-solid <?= $t['icon'] ?>"></i> <?= htmlspecialchars($t['label']) ?>
  </a>
<?php endforeach; ?>
</nav>
