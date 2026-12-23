<?php
// HAPUS FILE install.php SETELAH INSTALASI BERHASIL.
require_once __DIR__ . '/config/database.php';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username=trim($_POST['username']??'');$password=$_POST['password']??'';
  if(strlen($username)<4 || strlen($password)<12){$message='Username minimal 4 karakter dan password minimal 12 karakter.';}
  else {
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(80) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS posts (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(200) NOT NULL, excerpt VARCHAR(500) DEFAULT '', content TEXT, image VARCHAR(255) DEFAULT NULL, status ENUM('draft','published') NOT NULL DEFAULT 'draft', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS announcements (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(200) NOT NULL, body TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $count=(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if($count===0){$s=$pdo->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)');$s->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);$message='Instalasi berhasil. Silakan login, lalu HAPUS file install.php dari server.';}
    else {$message='Admin sudah pernah dibuat. Hapus install.php dan login.';}
  }
}
?>
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Instalasi EXSA</title><link rel="stylesheet" href="assets/css/style.css"><body><main class="auth-wrap"><form class="auth-card" method="post"><span class="eyebrow blue">INSTALASI AWAL</span><h1>Buat Admin Pertama</h1><p>Pastikan database sudah dibuat dan konfigurasi config/database.php sudah benar.</p><?php if($message): ?><div class="notice"><?= htmlspecialchars($message,ENT_QUOTES,'UTF-8') ?></div><?php endif; ?><label>Username<input name="username" required minlength="4"></label><label>Password (minimal 12 karakter)<input type="password" name="password" required minlength="12"></label><button class="btn full">Buat akun admin</button></form></main></body></html>
