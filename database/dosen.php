<?php
    session_start();
    if (!isset($_SESSION['status'])||$_SESSION['status'] !=['login'] || $_SESSION ['role'] != ['dosen']) {
        header("location: halaman_login.php");
        exit();
    }
    include 'koneksi.php';
    $query_modul="SELECT * FORM modul";
    $query_hasil=mysqli_query($koneksi, $query_modul);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASHBOART DOSEN</title>
</head>
<body>
    <h1>mandkjashdlakh</h1>
    <h2>selamat datang<?php echo $_SESSION['nama_lengkap'];?></h2>
    <p>npm:<?php echo $_SESSION ['npm'];?> | role: <?php echo $_SESSION['role'];?></p>

    <hr>
    <h2>Daftar modul praktikum</h2>
    <a href="tambah modul.php"> tambah modul baru</a>

    <table border="1" cellpadding="8" cellspacing="0">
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
            // 4. Ulangi selama masih ada baris data di dalam $hasil_modul
            while ($row = mysqli_fetch_assoc($query_hasil)) { 
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <!-- Sesuaikan nama kolom di bawah dengan tabel 'modul' kamu -->
                    <td><?php echo $row['judul_modul']; ?></td>
                    <td><?php echo $row['deskripsi']; ?></td>
                    <td>
                        <a href="edit_modul.php?id=<?php echo $row['id_modul']; ?>">Edit</a> |
                        <a href="hapus_modul.php?id=<?php echo $row['id_modul']; ?>">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <br>
    <a href="logout.php">Logout</a>

</table>
    
    <a href="logout.php">logout</a>
</body>
</html>