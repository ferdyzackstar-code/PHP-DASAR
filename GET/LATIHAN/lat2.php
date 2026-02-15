<?php

// FUNCTION
    // FUNGSI DARI PHP NYA ==> DATE, TIME, DLL
    // BIKIN FUNGSI SENDIRI
        // NON PARAMETER
        // PAKE PARAMETER

// MEMBUAT FUNGSI SENDIRI PAKE PARAMMETER

function luasPersegi($sisi){
    $sisi *= $sisi;
    return $sisi;
}

function luasPersegiPanjang($panjang, $lebar){
    $hasil = $panjang * $lebar;
    return $hasil;
}

echo "Luas Persegi = " . luasPersegi(12);
echo "<hr>";

echo "Luas Persegi Panjang = " . luasPersegiPanjang(12, 5);
echo "<hr>";
?>