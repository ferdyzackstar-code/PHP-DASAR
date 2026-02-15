<?php

// GET

// cek apakah data TIDAK ADA di $_GET

if( !isset($_GET["nama"]) ||
    !isset($_GET["nisn"]) ||
    !isset($_GET["kelas"]) ||
    !isset($_GET["email"]) ||
    !isset($_GET["nama"])) {
    // kalo bener TIDAK ADA ==> maka balikin ke halaman index
    // redirect
    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa</title>
</head>
<body>
    <ul>
        <li><img src="img/<?= $_GET["gambar"]; ?>" alt="" width="100" height="100"></li>
        <li><?= $_GET["nama"]; ?></li>
        <li><?= $_GET["nisn"]; ?></li>
        <li><?= $_GET["kelas"]; ?></li>
        <li><?= $_GET["email"]; ?></li>
    </ul>

<a href="index.php">kembali</a>
</body>
</html>