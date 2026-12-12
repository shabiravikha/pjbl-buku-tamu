<?php
// Bonus: menampilkan semua data tamu dari database
function e($teks)
{
    return htmlspecialchars($teks, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

$daftarTamu = [];
$gagal      = false;

try {
    include "koneksi.php";

    $hasil = mysqli_query($koneksi,
        "SELECT id, nama, email, pesan FROM tamu ORDER BY id DESC");
    $daftarTamu = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
    mysqli_close($koneksi);
} catch (mysqli_sql_exception $ex) {
    $gagal = true;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Tamu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="lebar">
  <h1>Daftar Tamu</h1>

  <?php if ($gagal): ?>
    <p class="info gagal">Database belum bisa diakses. Pastikan MySQL di XAMPP
       sudah Start dan database buku_tamu sudah dibuat.</p>
  <?php elseif (!$daftarTamu): ?>
    <p>Belum ada tamu yang mengisi buku tamu.</p>
  <?php else: ?>
    <p>Jumlah tamu: <?= count($daftarTamu) ?></p>
    <div class="tabel-wrap">
      <table>
        <thead>
          <tr><th>No</th><th>Nama</th><th>Email</th><th>Pesan</th></tr>
        </thead>
        <tbody>
          <?php foreach ($daftarTamu as $no => $tamu): ?>
            <tr>
              <td><?= $no + 1 ?></td>
              <td><?= e($tamu["nama"]) ?></td>
              <td><?= e($tamu["email"]) ?></td>
              <td class="pesan"><?= e($tamu["pesan"]) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <p class="tautan"><a href="tambah_data.php">Kembali ke form</a></p>
</main>
</body>
</html>
