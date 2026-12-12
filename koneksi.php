<?php
// Koneksi ke database MySQL (fitur bonus).
// Sejak PHP 8.1, mysqli melempar exception jika gagal,
// jadi file yang memanggil koneksi ini membungkusnya dengan try...catch.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$koneksi = mysqli_connect("localhost", "root", "", "buku_tamu");
mysqli_set_charset($koneksi, "utf8mb4");
