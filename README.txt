BUKU TAMU KAMPUS
================

IDENTITAS
Nama        : Shabira Vikha Setyanto
NIM         : A12.2025.07420
Mata kuliah : Pemrograman Web Dasar (PjBL 1, Minggu 9-12)
Tema        : Buku Tamu

TUJUAN DAN BATAS
Aplikasi menerima tiga input (nama, email, pesan) melalui form dengan
metode POST, memvalidasinya di server dengan PHP, lalu menampilkan
respons sukses atau daftar kesalahan.
Bonus (atas arahan dosen): data yang valid juga disimpan ke database
MySQL buku_tamu dan bisa dilihat di halaman daftar.php. Jika database
belum aktif, data tetap ditampilkan, hanya tidak tersimpan.
Batas aplikasi: tidak mengirim email.

CARA MENJALANKAN
Kebutuhan       : XAMPP (Apache dan MySQL), PHP 8.x dengan mbstring aktif
Lingkungan uji  : PHP 8.2.12, mbstring tersedia (cek-lingkungan.php)
Folder          : C:\xampp\htdocs\pwebdasar\buku_tamu_db
Langkah:
1. Jalankan XAMPP, lalu Start Apache dan MySQL.
2. Buka http://localhost/phpmyadmin, tab Import, pilih
   database/buku_tamu.sql, lalu klik Go (sekali saja).
3. Buka http://localhost/pwebdasar/buku_tamu_db/tambah_data.php

DAFTAR BERKAS
tambah_data.php     : form buku tamu (nama, email, pesan);
                      nama file sesuai arahan dosen (pengganti index.php)
style.css           : tampilan form, respons, dan tabel
proses.php          : penerima POST, validasi server, simpan ke database,
                      respons sukses/gagal
koneksi.php         : koneksi ke database MySQL (bonus)
daftar.php          : menampilkan semua data tamu dari database (bonus)
database/buku_tamu.sql : struktur database dan tabel tamu (bonus)
latihan.php         : latihan variabel, echo, dan if (minggu 10)
cek-lingkungan.php  : alat bantu cek versi PHP dan mbstring
README.txt          : dokumentasi proyek

ATURAN INPUT (diperiksa di server setelah trim)
Nama  : wajib diisi, maksimal 80 karakter
Email : format valid (FILTER_VALIDATE_EMAIL), maksimal 50 karakter
        (disamakan dengan kolom email VARCHAR(50) di database)
Pesan : wajib diisi, maksimal 500 karakter
Jika ada aturan yang gagal, server mengirim status 422 dan menampilkan
daftar kesalahan. Permintaan selain POST ditolak dengan status 405.
Semua output memakai htmlspecialchars.

HASIL UJI AKTUAL (MINGGU 12)
Uji server dilakukan dengan novalidate sementara pada form, dan
maxlength dilepas sementara untuk uji batas. Data batas dibuat dengan
alat bantu data-uji.php (tidak termasuk luaran).

Gabungan
  Input  : nama 3 spasi; rani@; Halo
  Harapan: 2 kesalahan, 422
  Hasil  : tampil "Nama wajib diisi..." dan "Email belum valid...";
           Network 422
  Status : Lulus

W12-01
  Input  : Rani; rani@example.com; Halo Kampus
  Harapan: sukses, 200
  Hasil  : "Data berhasil diterima", tiga nilai sesuai; Network 200
  Status : Lulus

W12-02
  Input  : nama 3 spasi; lainnya valid
  Harapan: nama ditolak, 422
  Hasil  : hanya "Nama wajib diisi, maksimal 80 karakter."; Network 422
  Status : Lulus

W12-03
  Input  : email rani@; lainnya valid
  Harapan: email ditolak, 422
  Hasil  : hanya "Email belum valid atau terlalu panjang."; Network 422
  Status : Lulus

W12-04
  Input  : pesan spasi saja; lainnya valid
  Harapan: pesan ditolak, 422
  Hasil  : hanya "Pesan wajib diisi, maksimal 500 karakter."; Network 422
  Status : Lulus

W12-05a
  Input  : nama 80 huruf A
  Harapan: lolos
  Hasil  : "Data berhasil diterima", nama 80 huruf A tampil
  Status : Lulus

W12-05b
  Input  : nama 81 huruf A
  Harapan: ditolak
  Hasil  : "Nama wajib diisi, maksimal 80 karakter."
  Status : Lulus

W12-06a
  Input  : pesan 500 huruf A
  Harapan: lolos
  Hasil  : "Data berhasil diterima", pesan 500 huruf A tampil
  Status : Lulus

W12-06b
  Input  : pesan 501 huruf A
  Harapan: ditolak
  Hasil  : "Pesan wajib diisi, maksimal 500 karakter."
  Status : Lulus

W12-07a
  Input  : email 50 karakter (20 a + @ + 25 b + .com)
  Harapan: lolos dan tersimpan ke database
  Hasil  : "Data berhasil diterima", email tampil, info "Data
           tersimpan ke database (ID tamu: 3)"
  Status : Lulus

W12-07b
  Input  : email 51 karakter (26 b)
  Harapan: ditolak
  Hasil  : "Email belum valid atau terlalu panjang."
  Status : Lulus

W12-08
  Input  : pesan <b>Halo</b>
  Harapan: tag tampil literal
  Hasil  : tampil sebagai teks <b>Halo</b>, tidak tebal; Network 200
  Status : Lulus

W12-09
  Input  : buka proses.php dari address bar (GET)
  Harapan: ditolak, 405
  Hasil  : tampil "Gunakan form untuk mengirim data."
  Status : Lulus

Pemulihan
  Input  : hapus novalidate, pulihkan maxlength; kirim nama kosong
           lalu data normal
  Harapan: browser menahan; data normal sukses
  Hasil  : browser menampilkan "Harap isi bidang ini."; data normal
           "Data berhasil diterima"
  Status : Lulus

PERBAIKAN
Gejala    : pada percobaan pertama W12-06a, respons sukses menampilkan
            kalimat instruksi, bukan 500 huruf A.
Penyebab  : data uji salah. Yang ditempel ke kolom pesan adalah teks
            instruksi, bukan baris "Pesan 500" dari data-uji.php.
Perbaikan : baris "Pesan 500" disalin utuh (klik tiga kali) dari
            data-uji.php.
Uji ulang : 500 huruf A diterima, 501 huruf A ditolak dengan pesan
            kesalahan pesan.

Gejala    : setelah bonus database ditambahkan, semua kiriman ditolak
            "Nama wajib diisi" dan data tidak masuk ke database.
Penyebab  : (1) koneksi.php memakai mysql_connect yang sudah dihapus
            sejak PHP 7 dan ada tanda * yang membuat syntax error;
            (2) proses.php memakai variabel $nama, $email, $pesan yang
            belum dibuat (yang ada $nama_a, $email_a, $pesan_a);
            (3) blok simpan ke database menunggu $_POST['submit'],
            padahal tombol tidak punya name="submit", dan blok itu
            menyimpan data sebelum divalidasi;
            (4) batas email di PHP (120) tidak sama dengan kolom email
            di database (VARCHAR(50)), sehingga email 51-120 karakter
            lolos validasi tetapi gagal disimpan.
Perbaikan : koneksi diganti mysqli_connect; penamaan variabel
            diseragamkan: _a = data mentah $_POST, _b = hasil trim;
            data divalidasi dulu, baru disimpan dengan prepared
            statement; batas email di PHP, form, dan data uji diubah
            menjadi 50 karakter; ditambah daftar.php dan
            database/buku_tamu.sql.

UJI DATABASE (BONUS)
D-01
  Input  : Rani; rani@example.com; halo kampus (MySQL aktif)
  Harapan: sukses, muncul "Data tersimpan ke database"
  Hasil  : "Data berhasil diterima", info "Data tersimpan ke database
           (ID tamu: 1)"
  Status : Lulus

D-02
  Input  : buka daftar.php
  Harapan: data Rani tampil di tabel
  Hasil  : Jumlah tamu: 1, baris Rani; rani@example.com; halo kampus
  Status : Lulus

D-03
  Input  : Stop MySQL, kirim data valid
  Harapan: data tetap ditampilkan, muncul info belum tersimpan
  Hasil  : "Data berhasil diterima", info merah "belum tersimpan ke
           database" 
  Status : Lulus

LUARAN AKHIR
Tautan repository: https://github.com/shabiravikha/pjbl-buku-tamu 