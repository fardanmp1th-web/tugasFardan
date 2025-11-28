<?php
echo "<table border='1' cellpadding='5' cellspacing='0'>";

for ($i = 0; $i <= 7; $i++) {
    // Warna baris genap = silver, ganjil = putih
    if ($i % 2 == 0) {
        echo "<tr style='background-color: silver;'>";
    } else {
        echo "<tr style='background-color: white;'>";
    }

    // Perulangan kolom
    for ($j = 0; $j <= 7; $j++) {
        echo "<td>$i , $j</td>";
    }

    echo "</tr>";
}

echo "</table>";
?>