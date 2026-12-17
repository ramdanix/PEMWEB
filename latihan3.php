<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koneksi</title>
</head>
<body>
    <?php
        include "koneksi.php";  // memuat file koneksi

        $hasil = mysqli_query($conn, "SELECT * FROM liga");  // $conn di depan
        echo "<h3>Data Liga (" . mysqli_num_rows($hasil) . ")</h3><table border='1'>";

        while ($row = mysqli_fetch_assoc($hasil)) {
            echo "<tr><td>{$row['kode']}</td><td>{$row['negara']}</td><td>{$row['champion']}</td></tr>";
        }
        echo "</table>";
    ?>
</body>
</html>