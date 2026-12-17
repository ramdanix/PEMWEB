<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengenalan PHP</title>
</head>
<body>
    <?php
date_default_timezone_set('Asia/Jakarta');

$nama = "Budi";                      // variabel diawali $
$luas = 10 * 3;                      // aritmatika
$buah = ["Apel", "Jeruk", "Mangga"]; // array (indeks mulai 0)

echo "Halo, $nama <br>";
echo "Luas = $luas, sisa bagi 10 % 3 = " . (10 % 3) . "<br>";
echo "Buah pertama: $buah[0], jumlah: " . count($buah) . "<br>";
echo "Sekarang: " . date("d-m-Y H:i:s");
?>
</body>
</html>