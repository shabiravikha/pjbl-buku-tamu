<?php
// Fungsi bantu: amankan teks sebelum ditampilkan ke HTML
function e($teks)
{
    return htmlspecialchars($teks, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

// 1. Halaman ini hanya menerima metode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}

// 2. Ambil data mentah dari superglobal $_POST (akhiran _a)
$nama_a  = $_POST["nama"] ?? "";
$email_a = $_POST["email"] ?? "";
$pesan_a = $_POST["pesan"] ?? "";

if (!is_string($nama_a) || !is_string($email_a) || !is_string($pesan_a)) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

// 3. Buang spasi di awal dan akhir (hasilnya akhiran _b)
$nama_b  = trim($nama_a);
$email_b = trim($email_a);
$pesan_b = trim($pesan_a);

// 4. Validasi server, semua kesalahan ditampung di array $errors
$errors = [];
if ($nama_b === "" || mb_strlen($nama_b, "UTF-8") > 80) {
    $errors[] = "Nama wajib diisi, maksimal 80 karakter.";
}
if (mb_strlen($email_b, "UTF-8") > 50 ||
    filter_var($email_b, FILTER_VALIDATE_EMAIL) === false) {
    $errors[] = "Email belum valid atau terlalu panjang.";
}
if ($pesan_b === "" || mb_strlen($pesan_b, "UTF-8") > 500) {
    $errors[] = "Pesan wajib diisi, maksimal 500 karakter.";
}

// 5. Bonus: jika data valid, simpan ke database
$tersimpan = false;
$idTamu    = null;

if ($errors) {
    http_response_code(422);
} else {
    try {
        include "koneksi.php";

        $query = mysqli_prepare($koneksi,
            "INSERT INTO tamu (nama, email, pesan) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($query, "sss", $nama_b, $email_b, $pesan_b);
        mysqli_stmt_execute($query);

        $tersimpan = true;
        $idTamu    = mysqli_insert_id($koneksi);
        mysqli_close($koneksi);
    } catch (mysqli_sql_exception $ex) {
        // Database gagal: data tetap ditampilkan, hanya tidak tersimpan
        $tersimpan = false;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Respons Buku Tamu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
  <?php if ($errors): ?>
    <h1>Periksa kembali isian</h1>
    <ul class="kesalahan">
      <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <h1>Data berhasil diterima</h1>
    <p>Nama: <?= e($nama_b) ?></p>
    <p>Email: <?= e($email_b) ?></p>
    <h2>Pesan</h2>
    <p class="pesan"><?= e($pesan_b) ?></p>

    <?php if ($tersimpan): ?>
      <p class="info sukses">Data tersimpan ke database (ID tamu: <?= e((string) $idTamu) ?>).</p>
    <?php else: ?>
      <p class="info gagal">Data ditampilkan, tetapi belum tersimpan ke database.
         Pastikan MySQL di XAMPP sudah Start dan database buku_tamu sudah dibuat.</p>
    <?php endif; ?>
  <?php endif; ?>

  <p class="tautan">
    <a href="tambah_data.php">Kembali ke form</a>
    <a href="daftar.php">Lihat daftar tamu</a>
  </p>
</main>
</body>
</html>
