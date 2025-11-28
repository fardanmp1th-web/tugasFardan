<!-- Gabungkan semuanya + gunakan var_dump() dan operator logika. -->

<?php
$nama = "fardan";
$alamat = "Jl. payakumbuah kab padang";
$jenis_kelamin = "Laki-laki";
$no_hp = "083824150732";

echo "<h2>Identitas Diri (Expert)</h2>";
echo "Nama Lengkap: $nama<br>";
echo "Alamat: $alamat<br>";
echo "Jenis Kelamin: $jenis_kelamin<br>";
echo "No HP: $no_hp<br><br>";


// ubah string jadi array karakter
$angka_array = str_split($no_hp);

// ubah semua elemen array jadi integer
$angka_array = array_map('intval', $angka_array);

// jumlahkan semua elemen array
$nilai = array_sum($angka_array);

echo "Hasil penjumlahan semua angka di no HP = $nilai<br><br>";

// Operator logika
echo "Cek kondisi 1: (\$nilai < 30 && \$nilai % 2 == 1) = ";
var_dump($nilai < 30 && $nilai % 2 == 1);
echo "<br>";

echo "Cek kondisi 2: (\$nilai > 30 || \$nilai % 2 == 2) = ";
var_dump($nilai > 30 || $nilai % 2 == 2);
?>