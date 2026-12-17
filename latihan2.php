<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Form Sederhana</title></head>
<body>
<h2>Form Sederhana</h2>
<?php if (isset($_GET['error'])) echo "<p style='color:red'>Semua kolom wajib diisi!</p>"; ?>
<form method="POST" action="proses.php">
    Nama: <input type="text" name="nama"><br><br>
    Email: <input type="email" name="email"><br><br>
    <input type="submit" value="Kirim">
</form>
</body>
</html>