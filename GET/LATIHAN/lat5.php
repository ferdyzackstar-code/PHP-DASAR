<?php

// ARRAY 

// ARRAY ASSOSIATIVE ==> STRING SEBAGAI INDEX

$siswa =  [
    [
    "nama"=>"farel ferdyawan",
    "nisn"=>"242510334",
    "kelas"=>"xi rpl 3",
    "email"=>"ferdyawan@gmail.com"
    ],

    [
    "nama"=>"audrel qiano",
    "nisn"=>"242510332",
    "kelas"=>"xi rpl 3",
    "email"=>"audrell@gmail.com"
    ],

    [
    "nama"=>"dhany firmansyah",
    "nisn"=>"242510333",
    "kelas"=>"xi rpl 3",
    "email"=>"dhannyy@gmail.com"
    ],

    [
    "nama"=>"fazril abdillah",
    "nisn"=>"242510335",
    "kelas"=>"xi rpl 3",
    "email"=>"arslenee@gmail.com"
    ],
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARRAY PT 3</title>
</head>
<body>
    <h1>DAFTAR SISWA</h1>

    <?php foreach($siswa as $swa) : ?>
        <ul>
            <li><?= "Nama : " . $swa["nama"] ?></li>
            <li><?= "NISN : " . $swa["nisn"] ?></li>
            <li><?= "Kelas : " . $swa["kelas"] ?></li>
            <li><?= "Email : " . $swa["email"] ?></li>
        </ul>
    <?php endforeach ?>
    
</body>
</html>