<?php
require_once __DIR__.'/config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok'=>false,'error'=>'Method not allowed']);
    exit;
}

// Auto create table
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

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    echo json_encode(['ok'=>false,'error'=>'Lütfen zorunlu alanları doldurun.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok'=>false,'error'=>'Geçerli bir e-posta girin.']);
    exit;
}

$pdo->prepare('INSERT INTO contact_messages(name,email,phone,subject,message) VALUES(?,?,?,?,?)')
    ->execute([$name, $email, $phone ?: null, $subject ?: null, $message]);

echo json_encode(['ok'=>true,'msg'=>'Mesajınız alındı. En kısa sürede dönüş yapacağız.']);
