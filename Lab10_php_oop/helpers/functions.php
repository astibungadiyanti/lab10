<?php

// 1. Function format rupiah
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// 2. Function menghitung diskon
function hitungDiskon($harga, $persen) {
    return $harga * ($persen / 100);
}

// 3. Function validasi email
function validasiEmail($email) {
    return filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    );
}

// 4. Function meringkas teks
function ringkasTeks($teks, $batas = 30) {
    if (strlen($teks) > $batas) {
        return substr($teks, 0, $batas) . "...";
    }

    return $teks;
}

// 5. Function keamanan output
function e($teks) {
    return htmlspecialchars(
        (string) $teks,
        ENT_QUOTES,
        'UTF-8'
    );
}

// 6. Function konversi Celcius ke Fahrenheit
function konversiCelciusKeFahrenheit($c) {
    return ($c * 9 / 5) + 32;
}

// 7. Function menentukan status nilai
function tentukanStatusNilai($nilai) {
    if ($nilai >= 85) {
        return "A";
    } elseif ($nilai >= 75) {
        return "B";
    } elseif ($nilai >= 65) {
        return "C";
    } else {
        return "D";
    }
}

// 8. Function menghitung total belanja
function hitungTotal($harga, $jumlah) {
    return $harga * $jumlah;
}

?>