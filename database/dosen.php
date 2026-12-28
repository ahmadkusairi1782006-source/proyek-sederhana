<?php
    session_start();
    if (!isset($_SESSION['status'])||$_SESSION['status'] !=['login'] || $_SESSION ['role'] != ['dosen']) {
        header("location: halaman_login.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>selamat datang<?php echo $_SESSION['nama_lengkap'];?></h2>
    <p>npm:<?php echo $_SESSION ['npm'];?> | role: <?php echo $_SESSION['role'];?></p>
    
    <a href="logout.php">logout</a>
</body>
</html>