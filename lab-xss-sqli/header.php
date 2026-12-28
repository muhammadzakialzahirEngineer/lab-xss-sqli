<?php require_once 'config.php'; require_login();
$cur = basename($_SERVER['SCRIPT_NAME']);
function menu($file, $label, $cls = '') {
    global $cur;
    $a = ($cur === $file) ? ' aktif' : '';
    echo "<a class=\"$cls$a\" href=\"$file\">$label</a>";
} ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Lab XSS &amp; SQLi</title><link rel="stylesheet" href="style.css"></head><body>
<div class="top">
  <span class="judul">Lab XSS &amp; SQLi</span>
  <span class="user">Masuk sebagai: <b><?= h($_SESSION['user']) ?></b><a href="logout.php">Keluar</a></span>
</div>
<div class="wrap">
<aside>
  <?php menu('index.php', 'Beranda'); ?>
  <div class="grup">SQL Injection</div>
  <?php menu('sqli_vuln.php', 'Versi Rentan'); menu('sqli_secure.php', 'Versi Aman', 'aman'); ?>
  <div class="grup">Cross-Site Scripting</div>
  <?php menu('xss_vuln.php', 'Versi Rentan'); menu('xss_secure.php', 'Versi Aman', 'aman'); ?>
</aside>
<main>
