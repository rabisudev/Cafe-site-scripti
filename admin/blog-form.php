<?php
$pageTitle = 'Blog Düzenle';
require __DIR__ . '/partials/header.php';

$id = (int)($_GET['id'] ?? 0);
$item = null;
if ($id) {
    $st = $pdo->prepare('SELECT * FROM blogs WHERE id=?');
    $st->execute([$id]);
    $item = $st->fetch();
}

ensureAdminsSchema();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = (string)($_POST['content'] ?? '');
    $cat = (int)($_POST['category_id'] ?? 0);
    $authorId = (int)($_POST['author_id'] ?? 0);
    if ($authorId <= 0) {
        $authorId = (int)($_SESSION['admin_id'] ?? 0) ?: null;
    }
    $active = isset($_POST['active']) ? 1 : 0;
    if ($slug === '') {
        $slug = function_exists('slugify') ? slugify($title) : trim(preg_replace('/[^a-z0-9]+/i', '-', iconv('UTF-8', 'ASCII//TRANSLIT', $title) ?: $title), '-');
    }
    $image = $item['image'] ?? '';
    $up = uploadFile('image', 'blogs');
    if ($up) {
        deleteFile($image);
        $image = $up;
    }
    if ($id) {
        $pdo->prepare('UPDATE blogs SET category_id=?,author_id=?,title=?,slug=?,excerpt=?,content=?,image=?,active=? WHERE id=?')
            ->execute([$cat ?: null, $authorId ?: null, $title, $slug, $excerpt, $content, $image, $active, $id]);
    } else {
        $pdo->prepare('INSERT INTO blogs(category_id,author_id,title,slug,excerpt,content,image,active) VALUES(?,?,?,?,?,?,?,?)')
            ->execute([$cat ?: null, $authorId ?: null, $title, $slug, $excerpt, $content, $image, $active]);
        $id = (int)$pdo->lastInsertId();
    }
    saveContentTranslations('blogs', $id, [
        'title' => $_POST['en_title'] ?? '',
        'excerpt' => $_POST['en_excerpt'] ?? '',
        'content' => $_POST['en_content'] ?? '',
    ]);
    logAdminActivity($id && !empty($_POST['id']) ? 'blog_update' : 'blog_create', 'blogs', $id, $title);
    header('Location: /admin/blogs');
    exit;
}

$cats = $pdo->query('SELECT * FROM blog_categories ORDER BY sort_order,id')->fetchAll();
$authors = $pdo->query('SELECT id, username, display_name FROM admins WHERE active=1 ORDER BY is_super DESC, id ASC')->fetchAll();
$currentAuthorId = (int)($item['author_id'] ?? $_SESSION['admin_id'] ?? 0);
?>
<div class="admin-top">
  <div>
    <div class="admin-label">BLOG</div>
    <h1><?= $item ? 'Blog Düzenle' : 'Blog Yazısı Ekle' ?></h1>
  </div>
</div>

<div class="form-panel">
  <form method="post" enctype="multipart/form-data" id="blogForm">
    <input type="hidden" name="id" value="<?= (int)$id ?>">

    <label>Başlık
      <input name="title" required value="<?= e($item['title'] ?? '') ?>">
    </label>
    <?= translationInput('title', 'Başlık', $item ? contentText('blogs', (int)$item['id'], 'title', '') : '') ?>

    <label>Slug
      <input name="slug" value="<?= e($item['slug'] ?? '') ?>">
    </label>

    <label>Kategori
      <select name="category_id">
        <option value="0">Kategori seç</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $item && (int)$item['category_id'] === (int)$c['id'] ? 'selected' : '' ?>>
            <?= e(contentText('blog_categories', (int)$c['id'], 'name', $c['name'])) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Yazar
      <select name="author_id">
        <?php foreach ($authors as $a): ?>
          <option value="<?= (int)$a['id'] ?>" <?= $currentAuthorId === (int)$a['id'] ? 'selected' : '' ?>>
            <?= e(trim(($a['display_name'] ?? '') !== '' ? $a['display_name'] . ' (' . $a['username'] . ')' : $a['username'])) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Kapak görseli
      <input type="file" name="image" accept="image/*">
      <?php if (!empty($item['image'])): ?>
        <div style="margin-top:8px"><img src="/<?= e($item['image']) ?>" alt="" style="max-width:180px;border-radius:8px"></div>
      <?php endif; ?>
    </label>

    <label>Kısa açıklama
      <textarea name="excerpt" rows="3"><?= e($item['excerpt'] ?? '') ?></textarea>
    </label>
    <?= translationInput('excerpt', 'Kısa açıklama', $item ? contentText('blogs', (int)$item['id'], 'excerpt', '') : '', true, 3) ?>

    <!-- Editor fields: NOT wrapped in <label> (label steals focus from Quill) -->
    <div class="editor-block" style="margin-bottom:16px">
      <div style="font-size:12px;font-weight:600;margin-bottom:6px;color:#333">İçerik</div>
      <textarea name="content" id="content" rows="14"><?= e($item['content'] ?? '') ?></textarea>
    </div>

    <div class="editor-block" style="margin-bottom:16px">
      <div style="font-size:12px;font-weight:600;margin-bottom:6px;color:#333">İçerik (English)</div>
      <textarea name="en_content" id="en_content" rows="10"><?= e($item ? contentText('blogs', (int)$item['id'], 'content', '') : '') ?></textarea>
    </div>

    <label class="check">
      <input type="checkbox" name="active" <?= !isset($item['active']) || !empty($item['active']) ? 'checked' : '' ?>> Aktif
    </label>

    <div class="form-actions" style="margin-top:20px">
      <button type="submit" class="btn primary">Kaydet</button>
      <a href="/admin/blogs" class="btn">İptal</a>
    </div>
  </form>
</div>
<?php
$richEditors = [
    ['id' => 'content', 'folder' => 'blogs', 'placeholder' => 'Yazınızı buraya yazın…'],
    ['id' => 'en_content', 'folder' => 'blogs', 'placeholder' => 'Write in English…'],
];
require __DIR__ . '/partials/rich-editor.php';
require __DIR__ . '/partials/footer.php';
