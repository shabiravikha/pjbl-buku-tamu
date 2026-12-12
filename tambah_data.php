<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Kampus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Buku Tamu Kampus</h1>
    <p>Semua kolom wajib diisi.</p>

    <!-- Data dikirim ke proses.php memakai metode POST -->
    <form action="proses.php" method="post">
        <label for="nama">Nama</label>
        <input id="nama" name="nama" type="text"
               required maxlength="80">

        <label for="email">Email</label>
        <input id="email" name="email" type="email"
               required maxlength="50">

        <label for="pesan">Pesan maksimal 500 karakter</label>
        <textarea id="pesan" name="pesan" rows="5"
                  required maxlength="500"></textarea>

        <button type="submit">Kirim</button>
    </form>

    <p class="tautan"><a href="daftar.php">Lihat daftar tamu</a></p>
</main>
</body>
</html>
