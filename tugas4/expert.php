    <!-- sebuah array yang menampilkan deret hari dalam seminggu,
  dengan masing-masing hari menempati kotak dengan menggunakan pengulangan -->

  <?php
$hari = array("Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu");

echo "<table border='1' cellpadding='10' cellspacing='0'><tr>";

foreach($hari as $h){
    echo "<td>$h</td>";
}

echo "</tr></table>";
?>