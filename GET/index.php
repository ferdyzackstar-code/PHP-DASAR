<?php
// GET ==> Mengirim data lewat URL

// DATA ARRAY
$siswa =  [
    [
    "nama"=>"farel ferdyawan",
    "nisn"=>"242510334",
    "kelas"=>"xi rpl 3",
    "email"=>"ferdyawan@gmail.com",
    "gambar"=>"ferdy.jpg"
    ],

    [
    "nama"=>"audrel qiano",
    "nisn"=>"242510332",
    "kelas"=>"xi rpl 3",
    "email"=>"audrell@gmail.com",
    "gambar"=>"audrel.jpg"
    ],

    [
    "nama"=>"dhany firmansyah",
    "nisn"=>"242510333",
    "kelas"=>"xi rpl 3",
    "email"=>"dhannyy@gmail.com",
    "gambar"=>"dhany.jpg"
    ],

    [
    "nama"=>"fazril abdillah",
    "nisn"=>"242510335",
    "kelas"=>"xi rpl 3",
    "email"=>"arslenee@gmail.com",
    "gambar"=>"fazril.jpg"
    ],
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GET</title>
</head>
<body>
    <h1>Daftar Siswa</h1>
    
    <?php foreach($siswa as $swa) : ?>
        <ul>
            <li>
                <a href="detail.php?nama=<?= $swa["nama"]; ?>&nisn=<?= $swa["nisn"]; ?>&kelas=<?= $swa["kelas"]; ?>&email=<?= $swa["email"]; ?>&gambar=<?= $swa["gambar"]; ?>"><?= $swa["nama"]; ?></a>
            </li>
        </ul>
    <?php endforeach ?>

</body>
</html>