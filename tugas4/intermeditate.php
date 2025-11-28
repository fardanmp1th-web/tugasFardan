         <!-- Buatlah sebuah array bulan dalam setahun, 
dengan ketentuan bulan 12 harus ditambahkan dengan sebuah variable! -->

<?php
$bulan12 = "Desember";
$bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", 
               "Juli", "Agustus", "September", "Oktober", "November", $bulan12);

foreach($bulan as $b){
    echo $b . "<br>";
}
?>