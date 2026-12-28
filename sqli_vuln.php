<?php require 'header.php';
$query = ''; $rows = []; $err = '';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // RENTAN: input user langsung disambung ke query (string concatenation)
    $query = "SELECT first_name, last_name FROM users WHERE id = '$id'";
    $r = $db->query($query);
    if ($r) { while ($row = $r->fetch_assoc()) $rows[] = $row; }
    else    { $err = pesan_sql($db); }
}
?>
<h1>SQL Injection <span class="tag rentan">Rentan</span></h1>
<p class="sub">Cari data pengguna berdasarkan ID.</p>
<div class="catatan">Contoh input: <code>1</code> lalu <code>'</code> lalu <code>' OR '1'='1</code> lalu <code>' UNION SELECT username, password FROM users-- -</code></div>
<form method="get">
  <label>ID Pengguna</label><input type="text" name="id" value="<?= h($_GET['id'] ?? '') ?>">
  <button>Cari</button>
</form>
<?php if ($query): ?>
<h2>Query yang dijalankan</h2><pre><?= h($query) ?></pre>
<?php if ($err): ?><div class="err"><?= h($err) ?></div>
<?php elseif ($rows): ?>
<h2>Hasil</h2>
<table><tr><th>Nama Depan</th><th>Nama Belakang</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= h($r['first_name']) ?></td><td><?= h($r['last_name']) ?></td></tr><?php endforeach; ?>
</table>
<?php else: ?><p>Data tidak ditemukan.</p><?php endif; endif; ?>
<?php require 'footer.php'; ?>
