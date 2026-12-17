<?php
$host = "localhost";
$user = "root";          // default XAMPP
$pass = "";              // default XAMPP: kosong
$db   = "db_praktikum";

// mysqli_connect sudah sekaligus memilih database (menggantikan mysql_select_db)
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}