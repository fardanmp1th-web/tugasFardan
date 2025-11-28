<!-- Array Associative Multi Dimensi berisi data siswa -->

<?php
// Array associative multidimensi
$siswa = [
    [
        "NIS" => "101",
        "Nama Lengkap" => "fardan",
        "Alamat Rumah" => "Jl. Mawar No.10",
        "No Telp/WA" => "081234567890",
        "Jenis Kelamin" => "Laki-laki"
    ],
    [
        "NIS" => "102",
        "Nama Lengkap" => "Siti Nurhaliza",
        "Alamat Rumah" => "Jl. Melati No.5",
        "No Telp/WA" => "082345678901",
        "Jenis Kelamin" => "Perempuan"
    ],
    [
        "NIS" => "103",
        "Nama Lengkap" => "Dewi Lestari",
        "Alamat Rumah" => "Jl. Kenanga No.7",
        "No Telp/WA" => "083456789012",
        "Jenis Kelamin" => "Perempuan"
    ]
];

// Menampilkan data setiap siswa
foreach ($siswa as $data) {
    echo "NIS: " . $data["NIS"] . "<br>";
    echo "Nama Lengkap: " . $data["Nama Lengkap"] . "<br>";
    echo "Alamat Rumah: " . $data["Alamat Rumah"] . "<br>";
    echo "No Telp/WA: " . $data["No Telp/WA"] . "<br>";
    echo "Jenis Kelamin: " . $data["Jenis Kelamin"] . "<br><br>";
}
?>