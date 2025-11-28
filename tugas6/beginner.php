<!-- Form input Nama (method POST), tampilkan di halaman yang sama -->

<!DOCTYPE html>
<html>
<head>
    <title>Form Input Nama</title>
</head>
<body>
    <h2>Form Input Nama</h2>
    <form method="post" action="">
        Nama: <input type="text" name="nama">
        <input type="submit" value="Kirim">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        echo "<h3>Halo, $nama!</h3>";
    }
    ?>
</body>
</html>