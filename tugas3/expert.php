<!-- Menjumlahkan dua angka dari umur dan menampilkan hasilnya -->

<?php
function hitung() {
    $umur = 18;
    $angka_array = str_split($umur); // Pisahkan angka jadi array
    $hasil = 0;

    foreach($angka_array as $a) {
        $hasil += $a;
    }

    echo "Jumlah angka umur saya $hasil";
}

hitung();
?>