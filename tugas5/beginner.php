<!-- Array berisi angka 1–20 dan ditampilkan dengan foreach -->

<?php
// Membuat array berisi angka 1 sampai 20
$angka = range(1, 20);

// Menampilkan isi array menggunakan foreach
foreach ($angka as $nilai) {
    echo $nilai . "<br>";
}
?>