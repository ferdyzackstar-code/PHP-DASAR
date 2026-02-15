<?php
// koneksi ke halaman functions
require 'functions.php';

// ambil data dari function query
$siswas = query("SELECT * FROM siswa");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
</head>

<body>
    <h1>Daftar Siswa</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Aksi</th>
            <th>Gambar</th>
            <th>NISN</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jurusan</th>
        </tr>

        <?php $no = 1; ?>
        <?php foreach ( $siswas as $siswa) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td>
                <a href="">edit</a> |
                <a href="">hapus</a>
            </td>
            <td><img src="img/<?= $siswa["gambar"] ?>" alt="" width="100"></td>
            <td><?= $siswa["nisn"] ?></td>
            <td><?= $siswa["nama"] ?></td>
            <td><?= $siswa["email"] ?></td>
            <td><?= $siswa["jurusan"] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>
