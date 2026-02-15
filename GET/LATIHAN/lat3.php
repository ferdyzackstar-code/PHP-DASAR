<?php

// ARRAY

// ARRAY NUMERIK ==> ANGKA SEBAGAI INDEX

$buah = [
    "pisang",
    "durian",
    "apel",
    "anggur"
];

// cara manggil array numerik ==> pake index dimulai dari angka 0
echo "aku mau buah " . $buah[0];
echo "<hr>"; 

// cara tambahin elemen di data array
$buah [] = "kelapa";
var_dump($buah);
echo "<hr>";

// ARRAY NUMERIK + PERULANGAN FOREACH
$siswa =  [
    ["farel ferdyawan", "242510334", "xi rpl 3", "ferdyawan@gmail.com"],
    ["audrel qiano", "242510332", "xi rpl 3", "drell@gmail.com"],
    ["dhany firmansyah", "242510333", "xi rpl 3", "dhannyy@gmail.com"],
    ["fazril abdillah", "242510335", "xi rpl 3", "arslenee@gmail.com"]
];

// ARRAY NUMERIK + PERULANGAN FOREACH + CSS 

$angka = [
    [1,2,3],
    [4,5,6],
    [7,8,9]
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARRAY PT 1</title>
        <style>
        .kotak {
            background-color: greenyellow;
            width: 100px;
            height: 100px;
            text-align: center;
            line-height: 100px;
            margin: 6px;
            float: left;
            transition: 1s;
        }

        .kotak:hover {
            transform: rotate(360deg);
            border-radius: 50%;
        }

        .clear {
            clear: both;
        }
    </style>
</head>
<body>
    <h1>DAFTAR SISWA</h1>

    <?php foreach($siswa as $swa) : ?>
        <ul>
            <li><?= "Nama : " . $swa[0] ?></li>
            <li><?= "NISN : " . $swa[1] ?></li>
            <li><?= "Kelas : " . $swa[2] ?></li>
            <li><?= "Email : " . $swa[3] ?></li>
        </ul>
    <?php endforeach ?>

    <?= "<hr>" ?>

    <?php foreach($angka as $a) : ?>

        <?php foreach($a as $b) : ?>
            <div class="kotak"> <?= $b ?></div>
        <?php endforeach; ?>
        <div class="clear"></div>
    <?php endforeach; ?>
</body>
</html>