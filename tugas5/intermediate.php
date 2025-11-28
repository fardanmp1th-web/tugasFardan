<!-- Array Numerik Multi Dimensi berisi data siswa -->

<?php
// Array numerik multidimensi
$siswa = [
    [101, "fardan mhs", "Jl. Mawar No.10", "081234567890", "Laki-laki"],
    [102, "Siti Nurhaliza", "Jl. Melati No.5", "082345678901", "Perempuan"],
    [103, "Dewi Lestari", "Jl. Kenanga No.7", "083456789012", "Perempuan"]
];

// Menampilkan data setiap siswa
foreach ($siswa as $data) {
    echo "NIS: " . $data[0] . "<br>";
    echo "Nama Lengkap: " . $data[1] . "<br>";
    echo "Alamat Rumah: " . $data[2] . "<br>";
    echo "No Telp/WA: " . $data[3] . "<br>";
    echo "Jenis Kelamin: " . $data[4] . "<br><br>";
}
?>