<?php

// koneksi ke database
$conn = mysqli_connect('localhost', 'root', '', 'phpdasar');

// bikin function query

function query($query)
{
    // ambil $conn dari luar function
    global $conn;
    $result = mysqli_query($conn, $query);
    $siswas = [];
    while ($siswa = mysqli_fetch_assoc($result))
        {
            $siswas[] = $siswa;
        }
    return $siswas;
}
?>