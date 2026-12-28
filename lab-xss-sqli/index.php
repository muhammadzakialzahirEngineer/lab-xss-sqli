<?php require 'header.php'; ?>
<h1>Beranda</h1>
<p class="sub">Laboratorium simulasi serangan SQL Injection dan Cross-Site Scripting (XSS).</p>
<p>Setiap serangan tersedia dalam dua versi: halaman yang <b>rentan</b> dan halaman yang sudah <b>diamankan</b>. Coba payload yang sama pada keduanya dan bandingkan hasilnya.</p>
<table>
  <tr><th>Modul</th><th>Versi</th><th>Keterangan</th></tr>
  <tr><td>SQL Injection</td><td><a href="sqli_vuln.php">Rentan</a></td><td>Input disambung langsung ke query SQL</td></tr>
  <tr><td>SQL Injection</td><td><a href="sqli_secure.php">Aman</a></td><td>Validasi input dan prepared statement</td></tr>
  <tr><td>XSS</td><td><a href="xss_vuln.php">Rentan</a></td><td>Reflected dan Stored, tanpa encoding</td></tr>
  <tr><td>XSS</td><td><a href="xss_secure.php">Aman</a></td><td>htmlspecialchars dan Content-Security-Policy</td></tr>
</table>
<?php require 'footer.php'; ?>
