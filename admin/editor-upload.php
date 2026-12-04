<?php
/**
 * Image upload for Quill rich text editor.
 * POST file field "file" or "image" → JSON { ok, url } | { ok:false, error }
 */
require_once dirname(__DIR__) . '/config.php';
adminRequired();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'POST required']);
    exit;
}

$folder = preg_replace('/[^a-z0-9_-]/i', '', (string)($_POST['folder'] ?? 'editor')) ?: 'editor';
$path = uploadFile('file', $folder);
if (!$path) {
    $path = uploadFile('image', $folder);
}
if (!$path) {
    echo json_encode(['ok' => false, 'error' => 'Yükleme başarısız. JPG, PNG, WEBP, GIF veya SVG kullanın.']);
    exit;
}

echo json_encode(['ok' => true, 'url' => '/' . ltrim($path, '/')]);
