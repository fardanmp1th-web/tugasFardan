<!-- Gunakan variable dan operator matematika. -->

<?php
// Intermediate
$nama = "fardan m";
$umur = 39;

// Pecah angka umur menjadi karakter dan menjumlahkan
$angka_array = str_split($umur);
$hasil = 0;

foreach($angka_array as $a){
    $hasil += $a;
}

echo "<h2>Data Intermediate</h2>";
echo "Nama: $nama<br>";
echo "Umur: $umur<br>";
echo "Hasil penjumlahan kedua angka dari umur = $hasil";
?>
