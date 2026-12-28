<?php
// Lapis pertahanan tambahan: Content-Security-Policy (blok script inline)
header("Content-Security-Policy: default-src 'self'");
require_once 'config.php'; require_login();
if (isset($_GET['reset'])) { $db->query("TRUNCATE guestbook_secure"); header('Location: xss_secure.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim($_POST['name'] ?? ''); $m = trim($_POST['message'] ?? '');
    if ($n !== '' && $m !== '' && mb_strlen($n) <= 50 && mb_strlen($m) <= 500) {
        $stmt = $db->prepare("INSERT INTO guestbook_secure (name,message) VALUES (?,?)");
        $stmt->bind_param('ss', $n, $m); $stmt->execute();
    }
    header('Location: xss_secure.php'); exit;
}
require 'header.php';
?>
<h1>Cross-Site Scripting <span class="tag aman">Aman</span></h1>
<p class="sub">Dua jenis XSS: Reflected dan Stored.</p>
<div class="catatan">Coba payload yang sama dengan versi rentan, lalu bandingkan hasilnya.</div>

<h2>1. Reflected XSS</h2>
<form method="get">
  <label>Nama</label><input type="text" name="name">
  <button>Sapa</button>
</form>
<?php if (isset($_GET['name'])): ?>
  <!-- AMAN: output encoding dengan htmlspecialchars -->
  <div class="ok">Halo, <?= h($_GET['name']) ?>!</div>
<?php endif; ?>

<h2>2. Stored XSS (Buku Tamu)</h2>
<form method="post">
  <label>Nama</label><input type="text" name="name">
  <label>Pesan</label><textarea name="message" rows="3"></textarea>
  <button>Kirim</button> <a class="tombol hapus" href="?reset=1">Hapus semua pesan</a>
</form>
<table><tr><th class="kolnama">Nama</th><th>Pesan</th></tr>
<?php $r = $db->query("SELECT * FROM guestbook_secure ORDER BY id DESC");
while ($row = $r->fetch_assoc()): ?>
  <tr><td><?= h($row['name']) ?></td><td><?= h($row['message']) ?></td></tr>
<?php endwhile; ?>
</table>
<?php require 'footer.php'; ?>
