<?php
    session_start();
       if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "dosen") {
        header("Location: halamanlogin.php");
        exit();
    }
    include 'koneksi.php';
    $query_modul = "SELECT * FROM modul ORDER BY id_modul DESC";
    $query_hasil = mysqli_query($koneksi, $query_modul);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HALAMAN DOSEN</title>
</head>
<body>
    <h2>Selamat Datang, <?php echo $_SESSION['nama_lengkap']; ?></h2>
    <p>NPM: <?php echo $_SESSION['npm']; ?> | Role: <?php echo $_SESSION['role']; ?></p>

    <h2>Daftar Modul Praktikum</h2>
    <a href="tambah_modul.php">+ Tambah Modul Baru</a>
    <br><br>

    <table border="1" >
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Modul</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($query_hasil)) {?> 
            <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['judul_modul']; ?></td>
                    <td><?php echo $row['deskripsi']; ?></td>
                <td>
                    <a href="edit_modul.php?id=<?php echo $row['id_modul']; ?>">Edit</a> |
                    <a href="hapus_modul.php?id=<?php echo $row['id_modul']; ?>" onclick="return confirm('Yakin hapus modul ini?')">Hapus</a>
                    </td>
                </tr>
            <?php }?>
    </table>

    <br>
    <a href="logout.php">Logout</a>
</body>
</html>