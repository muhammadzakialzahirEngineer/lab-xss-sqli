# Lab XSS & SQL Injection

Aplikasi web PHP + MySQL untuk belajar **SQL Injection** dan **Cross-Site Scripting (XSS)**. Setiap modul punya versi **rentan** dan versi **aman**, sehingga hasil payload yang sama bisa dibandingkan.

> **Peringatan:** aplikasi ini sengaja dibuat rentan. Jalankan hanya di komputer lokal (localhost). Jangan di-hosting di server publik, dan uji hanya sistem milik sendiri atau yang sudah memberi izin.

## Fitur

| Modul | Versi rentan | Versi aman |
|---|---|---|
| SQL Injection | Input disambung langsung ke query | Validasi angka + prepared statement |
| XSS (Reflected & Stored) | Output tanpa encoding | `htmlspecialchars` + Content-Security-Policy |

Halaman lab dilindungi login.

## Kebutuhan

- XAMPP (Apache, MySQL/MariaDB, PHP dengan ekstensi `mysqli` dan `mbstring`)

## Instalasi

1. Clone atau unduh repository ini ke folder `htdocs` dengan nama `lab-xss-sqli`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/lab-xss-sqli/setup.php` untuk membuat database.
4. Login di `http://localhost/lab-xss-sqli/login.php` dengan `admin` / `password`.

**Catatan:** `setup.php` menghapus lalu membuat ulang database `lab_xss_sqli`.
Koneksi memakai `root` tanpa password (bawaan XAMPP). Jika berbeda, ubah di `config.php` dan `setup.php`.

## Skenario Uji

### SQL Injection (`sqli_vuln.php`)

| Input | Hasil di versi rentan |
|---|---|
| `1` | Menampilkan satu pengguna |
| `'` | Muncul pesan kesalahan SQL |
| `' OR '1'='1` | Menampilkan semua pengguna |
| `' UNION SELECT username, password FROM users-- -` | Membocorkan username dan hash password |

Di `sqli_secure.php`, input selain angka ditolak.

### XSS (`xss_vuln.php`)

Masukkan pada form Reflected atau Buku Tamu:

```html
<script>alert('XSS')</script>
<img src=x onerror=alert('XSS')>
```

Di `xss_secure.php`, payload tampil sebagai teks biasa dan tidak dijalankan.

## Struktur File

```
lab-xss-sqli/
├── config.php        # Koneksi database dan fungsi bantu
├── setup.php         # Membuat database dan data awal
├── header.php        # Layout atas dan menu
├── footer.php        # Layout bawah
├── index.php         # Beranda
├── login.php         # Login
├── logout.php        # Logout
├── sqli_vuln.php     # SQL Injection (rentan)
├── sqli_secure.php   # SQL Injection (aman)
├── xss_vuln.php      # XSS (rentan)
├── xss_secure.php    # XSS (aman)
├── style.css         # Tampilan
└── README.md
```

## Batasan

Versi "aman" hanya menunjukkan perbaikan untuk SQL Injection dan XSS, bukan contoh siap produksi:

- Belum ada proteksi CSRF.
- Password disimpan dengan MD5; untuk aplikasi nyata gunakan `password_hash()`.
