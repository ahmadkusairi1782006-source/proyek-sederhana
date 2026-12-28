<?php
session_start();
    include 'koneksi.php';
     if (isset($_POST['login'])) {
        $username=$_POST['username'];
        $password=$_POST['password'];      
        
      $query="SELECT * FROM users WHERE npm ='$username' AND password = '$password'";
      $kirim=mysqli_query($koneksi ,$query);
    
      if (mysqli_num_rows($kirim)==1) {
        $data=mysqli_fetch_assoc($kirim);
        $_SESSION['status']="login";
        $_SESSION['npm']=$data['npm'];
        $_SESSION['nama_lengkap']=$data['nama_lengkap'];
        $_SESSION['role']=$data['role'];
        
        if ($data['role'] == "dosen") {
            header("Location:dosen.php");
            exit();
        } else {
            
            header("Location:mahasiswa.php");
            exit();
        }
    } else {
          echo "Username atau password salah!";
      }
        }
?>  
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Login</title>
</head>
<body>
    <h2>Login Sistem Praktikum</h2>
    <form action="" method="POST">
        <label>NPM / Username:</label><br>
        <input type="text" name="username" required placeholder="nama lengkap"><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required placeholder="password"><br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>