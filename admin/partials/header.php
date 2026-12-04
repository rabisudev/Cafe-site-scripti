<?php
require_once __DIR__ . '/../../config.php';
adminRequired();

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$currentPath = rtrim($currentPath, '/') ?: '/admin';

function adminNavActive(string $href, string $currentPath): string {
    $h = rtrim($href, '/') ?: '/admin';
    if ($h === '/admin') {
        return ($currentPath === '/admin' || $currentPath === '/admin/index.php') ? ' active' : '';
    }
    return (strpos($currentPath, $h) === 0) ? ' active' : '';
}
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($pageTitle ?? 'Yönetim Paneli') ?> | Mila</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="stylesheet" href="/admin/admin.css">
  <link rel="icon" href="/admin/partials/img/favicon.jpg">
</head>
<body>
<button type="button" class="admin-mobile-toggle" id="adminMobileToggle" aria-label="Menüyü aç">
  <i class="fa-solid fa-bars"></i>
</button>
<div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>
<aside class="sidebar" id="adminSidebar">
  <div class="side-logo">Mila <small>ADMIN</small></div>
  <nav>
    <a href="/admin/" class="<?= adminNavActive('/admin/', $currentPath) ?>"><i class="fa-solid fa-gauge"></i> <span>Dashboard</span></a>
    <a href="/admin/sliders" class="<?= adminNavActive('/admin/sliders', $currentPath) ?>"><i class="fa-solid fa-images"></i> <span>Ana Sayfa Slider</span></a>
    <a href="/admin/products" class="<?= adminNavActive('/admin/products', $currentPath) ?>"><i class="fa-solid fa-mug-hot"></i> <span>Ürünler</span></a>
    <a href="/admin/categories" class="<?= adminNavActive('/admin/categories', $currentPath) ?>"><i class="fa-solid fa-layer-group"></i> <span>Menü Kategorileri</span></a>
    <a href="/admin/blogs" class="<?= adminNavActive('/admin/blogs', $currentPath) ?>"><i class="fa-solid fa-newspaper"></i> <span>Bloglar</span></a>
    <a href="/admin/announcements" class="<?= adminNavActive('/admin/announcements', $currentPath) ?>"><i class="fa-solid fa-bullhorn"></i> <span>Duyurular</span></a>
    <a href="/admin/promo-ribbons" class="<?= adminNavActive('/admin/promo-ribbons', $currentPath) ?>"><i class="fa-solid fa-ribbon"></i> <span>Düzenli Duyuru</span></a>
    <a href="/admin/blog-categories" class="<?= adminNavActive('/admin/blog-categories', $currentPath) ?>"><i class="fa-solid fa-tags"></i> <span>Blog Kategorileri</span></a>
    <a href="/admin/gallery" class="<?= adminNavActive('/admin/gallery', $currentPath) ?>"><i class="fa-solid fa-images"></i> <span>Galeri</span></a>
    <a href="/admin/videos" class="<?= adminNavActive('/admin/videos', $currentPath) ?>"><i class="fa-solid fa-video"></i> <span>Videolar</span></a>
    <a href="/admin/pages" class="<?= adminNavActive('/admin/pages', $currentPath) ?>"><i class="fa-solid fa-file-lines"></i> <span>Sayfalar</span></a>
    <a href="/admin/careers" class="<?= adminNavActive('/admin/careers', $currentPath) ?>"><i class="fa-solid fa-briefcase"></i> <span>Kariyer</span></a>
    <a href="/admin/messages" class="<?= adminNavActive('/admin/messages', $currentPath) ?>"><i class="fa-solid fa-envelope"></i> <span>Mesajlar</span></a>
    <a href="/admin/contact" class="<?= adminNavActive('/admin/contact', $currentPath) ?>"><i class="fa-solid fa-address-book"></i> <span>İletişim & Saatler</span></a>
    <a href="/admin/delivery" class="<?= adminNavActive('/admin/delivery', $currentPath) ?>"><i class="fa-solid fa-motorcycle"></i> <span>Delivery Partnerleri</span></a>
    <a href="/admin/stores" class="<?= adminNavActive('/admin/stores', $currentPath) ?>"><i class="fa-solid fa-store"></i> <span>Mağazalar</span></a>
    <a href="/admin/menu" class="<?= adminNavActive('/admin/menu', $currentPath) ?>"><i class="fa-solid fa-bars"></i> <span>Header & Footer Menüsü</span></a>
    <a href="/admin/settings" class="<?= adminNavActive('/admin/settings', $currentPath) ?>"><i class="fa-solid fa-gear"></i> <span>Site Ayarları</span></a>
    <a href="/admin/languages" class="<?= adminNavActive('/admin/languages', $currentPath) ?>"><i class="fa-solid fa-language"></i> <span>Diller</span></a>
    <a href="/admin/account" class="<?= adminNavActive('/admin/account', $currentPath) ?>"><i class="fa-solid fa-user"></i> <span>Profilim</span></a>
    <a href="/admin/admins" class="<?= adminNavActive('/admin/admins', $currentPath) ?>"><i class="fa-solid fa-user-shield"></i> <span>Yöneticiler</span></a>
    <a href="/admin/activity" class="<?= adminNavActive('/admin/activity', $currentPath) ?>"><i class="fa-solid fa-clock-rotate-left"></i> <span>Son Değişiklikler</span></a>
  </nav>
  <div class="side-bottom">
    <a href="/" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> <span>Siteyi Gör</span></a>
    <a href="/admin/logout"><i class="fa-solid fa-right-from-bracket"></i> <span>Çıkış</span></a>
  </div>
</aside>
<main class="admin-main">
