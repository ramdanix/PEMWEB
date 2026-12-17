<?php
// Jika kosong, kembali ke form lalu berhenti
if (empty($_POST['nama']) || empty($_POST['email'])) {
    header("Location: 02_form.php?error=1");
    exit;
}
echo "Nama: " . htmlspecialchars($_POST['nama']) . "<br>";
echo "Email: " . htmlspecialchars($_POST['email']) . "<br>";
echo "<a href='latihan2.php'>Kembali</a>";
?>