<?php
include "03_koneksi.php";

// CREATE & UPDATE: form yang sama, dibedakan oleh ada/tidaknya id
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['nama'])) {
    if (!empty($_POST['id'])) {   // ada id → UPDATE
        $stmt = mysqli_prepare($conn, "UPDATE buku_tamu SET nama=?, email=?, isi=? WHERE id_bt=?");
        mysqli_stmt_bind_param($stmt, "sssi", $_POST['nama'], $_POST['email'], $_POST['isi'], $_POST['id']);
    } else {                      // tanpa id → CREATE
        $stmt = mysqli_prepare($conn, "INSERT INTO buku_tamu (nama, email, isi) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $_POST['nama'], $_POST['email'], $_POST['isi']);
    }
    mysqli_stmt_execute($stmt);
    header("Location: 05_crud.php"); exit;
}

// DELETE: dipanggil lewat link ?hapus=ID
if (isset($_GET['hapus'])) {
    $stmt = mysqli_prepare($conn, "DELETE FROM buku_tamu WHERE id_bt=?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['hapus']);
    mysqli_stmt_execute($stmt);
    header("Location: 05_crud.php"); exit;
}

// Mode edit: ambil satu data untuk mengisi form
$e = ['id_bt' => '', 'nama' => '', 'email' => '', 'isi' => ''];
if (isset($_GET['edit'])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM buku_tamu WHERE id_bt=?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['edit']);
    mysqli_stmt_execute($stmt);
    $e = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: $e;
}
?>
<h2>Buku Tamu</h2>
<form method="POST">
    <input type="hidden" name="id" value="<?= $e['id_bt'] ?>">
    Nama: <input name="nama" value="<?= htmlspecialchars($e['nama']) ?>" required><br><br>
    Email: <input name="email" value="<?= htmlspecialchars($e['email']) ?>"><br><br>
    Isi: <textarea name="isi"><?= htmlspecialchars($e['isi']) ?></textarea><br><br>
    <button type="submit">Simpan</button>
    <a href="05_crud.php">Batal</a>
</form>
<hr>

<?php
// READ: tampilkan semua data
$hasil = mysqli_query($conn, "SELECT * FROM buku_tamu ORDER BY id_bt DESC");
echo "<table border='1' cellpadding='5'><tr><th>Nama</th><th>Email</th><th>Isi</th><th>Aksi</th></tr>";
while ($r = mysqli_fetch_assoc($hasil)) {
    echo "<tr>
            <td>" . htmlspecialchars($r['nama']) . "</td>
            <td>" . htmlspecialchars($r['email']) . "</td>
            <td>" . htmlspecialchars($r['isi']) . "</td>
            <td><a href='?edit={$r['id_bt']}'>Edit</a> |
                <a href='?hapus={$r['id_bt']}' onclick=\"return confirm('Hapus data ini?')\">Hapus</a></td>
          </tr>";
}
echo "</table>";