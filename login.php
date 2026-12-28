<?php
require_once 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Login dibuat AMAN (prepared statement) supaya fokus demo ada di modul SQLi/XSS
    $stmt = $db->prepare("SELECT username FROM users WHERE username=? AND password=?");
    $u = $_POST['username'] ?? ''; $p = md5($_POST['password'] ?? '');
    $stmt->bind_param('ss', $u, $p);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()) {
        $_SESSION['user'] = $u; header('Location: index.php'); exit;
    }
    $error = 'Nama pengguna atau kata sandi salah.';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk - Lab XSS &amp; SQLi</title><link rel="stylesheet" href="style.css"></head><body>
<div class="kotak-login"><div class="kepala">Lab XSS &amp; SQLi</div><div class="isi">
<?php if ($error): ?><div class="err"><?= h($error) ?></div><?php endif; ?>
<form method="post">
  <label>Nama pengguna</label><input type="text" name="username" autofocus>
  <label>Kata sandi</label><input type="password" name="password">
  <button>Masuk</button>
</form>
<p class="kecil">Akun bawaan: admin / password</p>
</div></div></body></html>
