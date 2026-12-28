<?php require_once 'config.php'; require_login();
if (isset($_GET['reset'])) { $db->query("TRUNCATE guestbook_vuln"); header('Location: xss_vuln.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // RENTAN: disimpan apa adanya tanpa validasi (aman dari SQLi, tapi tidak aman dari XSS)
    $n = $db->real_escape_string($_POST['name']); $m = $db->real_escape_string($_POST['message']);
    $db->query("INSERT INTO guestbook_vuln (name,message) VALUES ('$n','$m')");
    header('Location: xss_vuln.php'); exit;
}
require 'header.php';
?>
<h1>Cross-Site Scripting <span class="tag rentan">Rentan</span></h1>
<p class="sub">Dua jenis XSS: Reflected dan Stored.</p>
<div class="catatan">Contoh input: <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code> atau <code>&lt;img src=x onerror=alert('XSS')&gt;</code></div>

<h2>1. Reflected XSS</h2>
<form method="get">
  <label>Nama</label><input type="text" name="name">
  <button>Sapa</button>
</form>
<?php if (isset($_GET['name'])): ?>
  <!-- RENTAN: output langsung di-echo tanpa encoding -->
  <div class="ok">Halo, <?= $_GET['name'] ?>!</div>
<?php endif; ?>

<h2>2. Stored XSS (Buku Tamu)</h2>
<form method="post">
  <label>Nama</label><input type="text" name="name">
  <label>Pesan</label><textarea name="message" rows="3"></textarea>
  <button>Kirim</button> <a class="tombol hapus" href="?reset=1">Hapus semua pesan</a>
</form>
<table><tr><th class="kolnama">Nama</th><th>Pesan</th></tr>
<?php $r = $db->query("SELECT * FROM guestbook_vuln ORDER BY id DESC");
while ($row = $r->fetch_assoc()): ?>
  <!-- RENTAN: data dari database ditampilkan mentah -->
  <tr><td><?= $row['name'] ?></td><td><?= $row['message'] ?></td></tr>
<?php endwhile; ?>
</table>
<?php require 'footer.php'; ?>
