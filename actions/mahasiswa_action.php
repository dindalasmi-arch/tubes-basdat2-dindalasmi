<?php
// 1. Panggil file koneksi
require '../config/database.php';

// 2. Ambil data dari tabel mahasiswa
$query = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
    </head>
<body>
    <h2>Data Mahasiswa</h2>
    
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Angkatan</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($query)) : ?>
            <tr>
                <td><?= $row['nim']; ?></td>
                <td><?= $row['nama_mahasiswa']; ?></td>
                <td><?= $row['program_studi']; ?></td>
                <td><?= $row['angkatan']; ?></td>
                <td><?= $row['jenis_kelamin']; ?></td>
                <td><?= $row['alamat']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>