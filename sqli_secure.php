<?php require 'header.php';
$rows = []; $note = '';
if (isset($_GET['id'])) {
    // AMAN: validasi tipe data + prepared statement (data dipisah dari perintah SQL)
    if (!ctype_digit($_GET['id'])) {
        $note = 'Input ditolak: ID harus berupa angka.';
    } else {
        $id = (int)$_GET['id'];
        $stmt = $db->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $r = $stmt->get_result();
        while ($row = $r->fetch_assoc()) $rows[] = $row;
        if (!$rows) $note = 'Data tidak ditemukan.';
    }
}
?>
<h1>SQL Injection <span class="tag aman">Aman</span></h1>
<p class="sub">Cari data pengguna berdasarkan ID.</p>
<div class="catatan">Coba payload yang sama dengan versi rentan, lalu bandingkan hasilnya.</div>
<form method="get">
  <label>ID Pengguna</label><input type="text" name="id" value="<?= h($_GET['id'] ?? '') ?>">
  <button>Cari</button>
</form>
<?php if (isset($_GET['id'])): ?>
<h2>Query (template)</h2><pre>SELECT first_name, last_name FROM users WHERE id = ?</pre>
<?php if ($note): ?><div class="err"><?= h($note) ?></div><?php endif; ?>
<?php if ($rows): ?><h2>Hasil</h2>
<table><tr><th>Nama Depan</th><th>Nama Belakang</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= h($r['first_name']) ?></td><td><?= h($r['last_name']) ?></td></tr><?php endforeach; ?>
</table><?php endif; endif; ?>
<?php require 'footer.php'; ?>
