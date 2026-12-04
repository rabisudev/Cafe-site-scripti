<?php
/** Shared settings save + field helpers for split settings pages. */
if (!function_exists('settingsSaveKeys')) {
    function settingsSaveKeys(array $keys, array $translatedKeys = []): void {
        global $pdo;
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        foreach ($keys as $k) {
            if ($k === 'footer_credit_brands') {
                $val = isset($_POST['footer_credit_brands']) ? '1' : '0';
            } else {
                $val = trim($_POST[$k] ?? '');
            }
            $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')
                ->execute([$k, $val]);
        }
        if ($translatedKeys) {
            $settingTranslations = [];
            foreach ($translatedKeys as $key) {
                $settingTranslations[$key] = $_POST['en_' . $key] ?? '';
            }
            $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')
                ->execute(['translations_settings', json_encode($settingTranslations, JSON_UNESCAPED_UNICODE)]);
        }
        // file uploads optional
        $uploadMap = [
            'logo' => 'logo',
            'favicon' => 'favicon',
            'logo_footer' => 'logo_footer',
            'home_story_image' => 'home_story_image',
            'about_hero_image' => 'about_hero_image',
        ];
        foreach ($uploadMap as $field => $settingKey) {
            if (!empty($_POST['remove_' . $field])) {
                $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')
                    ->execute([$settingKey, '']);
            }
            if (!empty($_FILES[$field]['name']) && ($_FILES[$field]['error'] ?? 1) === UPLOAD_ERR_OK) {
                $dir = __DIR__ . '/../uploads/' . ($field === 'home_story_image' || $field === 'about_hero_image' ? 'home' : 'brand');
                if (!is_dir($dir)) @mkdir($dir, 0755, true);
                $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg','jpeg','png','gif','webp','svg','ico'], true)) continue;
                $name = $field . '_' . time() . '.' . $ext;
                $dest = $dir . '/' . $name;
                if (move_uploaded_file($_FILES[$field]['tmp_name'], $dest)) {
                    $rel = 'uploads/' . basename($dir) . '/' . $name;
                    $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')
                        ->execute([$settingKey, $rel]);
                }
            }
        }
        if (function_exists('logActivity')) {
            try { logActivity('settings', 'update', 'Site ayarları güncellendi'); } catch (Throwable $e) {}
        }
        $redirect = $_POST['_settings_redirect'] ?? '/admin/settings?saved=1';
        header('Location: ' . $redirect);
        exit;
    }
    function sfield(string $k, string $d = ''): string {
        return htmlspecialchars(settingRaw($k, $d), ENT_QUOTES, 'UTF-8');
    }
    function enfield(string $k): string {
        static $en = null;
        if ($en === null) {
            $raw = settingRaw('translations_settings', '');
            $en = $raw ? (json_decode($raw, true) ?: []) : [];
        }
        return htmlspecialchars((string)($en[$k] ?? ''), ENT_QUOTES, 'UTF-8');
    }
}
