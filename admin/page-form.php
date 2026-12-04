<?php
$pageTitle = 'Sayfa Düzenle';
require __DIR__ . '/partials/header.php';

try {
    $pdo->query('SELECT 1 FROM pages LIMIT 1');
} catch (Throwable $e) {
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS pages (
          id int(11) NOT NULL AUTO_INCREMENT, title varchar(220) NOT NULL, slug varchar(240) NOT NULL,
          content longtext NOT NULL, meta_description text DEFAULT NULL, active tinyint(1) NOT NULL DEFAULT 1,
          sort_order int(11) DEFAULT 0, created_at timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (id), UNIQUE KEY slug (slug)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    } catch (Throwable $x) {}
}

$id = (int)($_GET['id'] ?? 0);
$item = null;
if ($id) {
    $st = $pdo->prepare('SELECT * FROM pages WHERE id=?');
    $st->execute([$id]);
    $item = $st->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    if ($slug === '') $slug = slugify($title);
    $slug = slugify($slug);
    $baseSlug = $slug;
    $n = 2;
    while (true) {
        $q = $pdo->prepare('SELECT id FROM pages WHERE slug=? AND id<>? LIMIT 1');
        $q->execute([$slug, $id]);
        if (!$q->fetchColumn()) break;
        $slug = $baseSlug . '-' . $n++;
    }
    $content = (string)($_POST['content'] ?? '');
    $meta = trim($_POST['meta_description'] ?? '');
    $sort = (int)($_POST['sort_order'] ?? 0);
    $active = isset($_POST['active']) ? 1 : 0;

    if ($id) {
        $pdo->prepare('UPDATE pages SET title=?, slug=?, content=?, meta_description=?, active=?, sort_order=? WHERE id=?')
            ->execute([$title, $slug, $content, $meta, $active, $sort, $id]);
    } else {
        $pdo->prepare('INSERT INTO pages(title, slug, content, meta_description, active, sort_order) VALUES(?,?,?,?,?,?)')
            ->execute([$title, $slug, $content, $meta, $active, $sort]);
        $id = (int)$pdo->lastInsertId();
    }
    saveContentTranslations('pages', $id, [
        'title' => $_POST['en_title'] ?? '',
        'content' => $_POST['en_content'] ?? '',
        'meta_description' => $_POST['en_meta_description'] ?? '',
    ]);
    header('Location: /admin/pages');
    exit;
}
?>
<div class="admin-top">
  <div>
    <div class="admin-label">İÇERİK</div>
    <h1><?= $item ? 'Sayfayı Düzenle' : 'Yeni Sayfa' ?></h1>
  </div>
</div>

<div class="form-panel">
  <form method="post" id="pageForm">
    <input type="hidden" name="id" value="<?= (int)$id ?>">
    <div class="form-grid">
      <label>Başlık
        <input name="title" required value="<?= e($item['title'] ?? '') ?>">
      </label>
      <?= translationInput('title', 'Başlık', $item ? contentText('pages', (int)$item['id'], 'title', '') : '') ?>
      <label>URL (slug)
        <input name="slug" value="<?= e($item['slug'] ?? '') ?>" placeholder="franchise">
        <small class="form-help">Boş bırakırsanız otomatik oluşur. Adres: /sayfa/slug</small>
      </label>
      <label>Sıra
        <input name="sort_order" type="number" value="<?= (int)($item['sort_order'] ?? 0) ?>">
      </label>
      <label class="checkbox-label">
        <input type="checkbox" name="active" value="1" <?= !isset($item) || !empty($item['active']) ? 'checked' : '' ?>> Aktif
      </label>
    </div>
    <label>Meta açıklama (SEO)
      <input name="meta_description" value="<?= e($item['meta_description'] ?? '') ?>">
    </label>
    <?= translationInput('meta_description', 'Meta açıklama', $item ? contentText('pages', (int)$item['id'], 'meta_description', '') : '') ?>

    <div class="editor-block" style="margin-bottom:16px">
      <div style="font-size:12px;font-weight:600;margin-bottom:6px;color:#333">İçerik</div>
      <textarea name="content" id="content" rows="16"><?= e($item['content'] ?? '') ?></textarea>
    </div>

    <div class="editor-block" style="margin-bottom:16px">
      <div style="font-size:12px;font-weight:600;margin-bottom:6px;color:#333">İçerik (English)</div>
      <textarea name="en_content" id="en_content" rows="12"><?= e($item ? contentText('pages', (int)$item['id'], 'content', '') : '') ?></textarea>
    </div>

    <div class="form-actions" style="margin-top:20px">
      <button type="submit" class="btn primary">Kaydet</button>
      <a href="/admin/pages" class="btn">İptal</a>
    </div>
  </form>
</div>
<?php
$richEditors = [
    ['id' => 'content', 'folder' => 'pages', 'placeholder' => 'Sayfa içeriğini yazın…'],
    ['id' => 'en_content', 'folder' => 'pages', 'placeholder' => 'Write page content in English…'],
];
require __DIR__ . '/partials/rich-editor.php';
require __DIR__ . '/partials/footer.php';
