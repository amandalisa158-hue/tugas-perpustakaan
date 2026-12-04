<!-- 
 Nama   : Amanda Lisa Asriningsih
 NIM    : 250202001
 KELAS  : TI-2A
 -->
 <?php
require_once "koneksi.php";
require_once "auth.php";

$sql ="SELECT * FROM anggota ";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota</title>
    <style>
    table {
        border-collapse: collapse;
    }

    table, th, td {
        border: 1px solid black;
    }

    th, td {
        padding: 10px;
        text-align: left;
    }

    th {
        background-color: #ffffff;
    }
    </style>
</head>
<body>
    <h2>Selamat Datang <?= $_SESSION['nama_lengkap'] ?></h2>
    <h2>Data Anggota Perpustakaan</h2>

    <button><a href="form_anggota.php">Tambah Anggota</a></button>

    <form action="logout.php" method="POST" style="display:inline;"
    onsubmit="return confirm('Yakin ingin logout?')">
        <button type="submit">Logout</button>
    </form>
    <p>Jumlah data : <?php echo $jumlah; ?></p>
    <table>
        <tr>
            <th>No</th>
            <th>No Anggota</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Nomor HP</th>
            <th>Jenis Anggota</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)){ ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($baris["no_anggota"]);?></td>
            <td><?php echo htmlspecialchars($baris["nama_lengkap"]);?></td>
            <td><?php echo htmlspecialchars($baris["email"]);?></td>
            <td><?php echo htmlspecialchars($baris["no_hp"]);?></td>
            <td><?php echo htmlspecialchars($baris["jenis_anggota"]);?></td>
            <td><?php echo htmlspecialchars($baris["alamat"]);?></td>
            <td>

                <a href="edit_anggota.php?id=<?= $baris["id"]; ?>">
                    Edit    
                </a>
                
                <form action="hapus_anggota.php" method="post"
                    style="display:inline;"
                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    <input type="hidden" name="id" value="<?= $baris['id'] ?>">
                    <button type="submit">Hapus</button>   
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php mysqli_free_result($hasil); ?>
    <br>

</body>
</html>