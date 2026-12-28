<?php
// Buat database + tabel + data awal. Buka sekali: http://localhost/lab-xss-sqli/setup.php
mysqli_report(MYSQLI_REPORT_OFF);
$db = new mysqli('localhost', 'root', '');
if ($db->connect_errno) die('Gagal terhubung ke MySQL. Pastikan MySQL di XAMPP sudah dijalankan (Start).');
$q = [
 "DROP DATABASE IF EXISTS lab_xss_sqli",
 "CREATE DATABASE lab_xss_sqli",
 "USE lab_xss_sqli",
 "CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, first_name VARCHAR(50), last_name VARCHAR(50), username VARCHAR(50), password VARCHAR(64))",
 "CREATE TABLE guestbook_vuln (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50), message TEXT)",
 "CREATE TABLE guestbook_secure (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50), message TEXT)",
 "INSERT INTO users (first_name,last_name,username,password) VALUES
   ('Admin','Admin','admin','".md5('password')."'),
   ('Gordon','Brown','gordon','".md5('abc123')."'),
   ('Hack','Me','1337','".md5('charley')."'),
   ('Pablo','Picasso','pablo','".md5('letmein')."'),
   ('Bob','Smith','smith','".md5('password')."')",
];
foreach ($q as $s) { if (!$db->query($s)) die('Gagal membuat database (kode ' . $db->errno . '). Coba jalankan ulang setup.php.'); }
echo "<h3>Setup selesai</h3><p>Database dan data awal berhasil dibuat.<br>Login: <b>admin</b> / <b>password</b></p><a href='login.php'>Ke halaman login</a>";
