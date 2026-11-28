<?php 
require_once "koneksi.php";

$id = $_GET['id'] ;

//Membuat query edit
$query = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
</head>
<body>
    <h2>Edit Data Anggota</h2>
    <form action="proses_update.php" method="post">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <label for="no_anggota">Nomor Anggota:</label>
        <input type="text" id="no_anggota" name="no_anggota" value="<?= htmlspecialchars($data['no_anggota']) ?>" required><br><br>

        <label for="nama_lengkap">Nama Lengkap:</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required><br><br>

        <label for="no_hp">Nomor HP:</label>
        <input type="text" id="no_hp" name="no_hp" value="<?= htmlspecialchars($data['no_hp']) ?>" maxlength="15" required><br><br>

        <label for="jenis_anggota">Jenis Anggota:</label>
        <select id="jenis_anggota" name="jenis_anggota" required>
            <option value="">-- Pilih Jenis Anggota --</option>
            <option value="Mahasiswa" <?= $data['jenis_anggota'] === 'Mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
            <option value="Dosen" <?= $data['jenis_anggota'] === 'Dosen' ? 'selected' : '' ?>>Dosen</option>
            <option value="Tenaga Kependidikan" <?= $data['jenis_anggota'] === 'Tenaga Kependidikan' ? 'selected' : '' ?>>Tenaga Kependidikan</option>
        </select><br><br>

        <label for="alamat">Alamat:</label>
        <textarea id="alamat" name="alamat" rows="4" required><?= htmlspecialchars($data['alamat']) ?></textarea><br><br>

        <button type="submit">Simpan Perubahan</button>
        </form>
</body>
</html>