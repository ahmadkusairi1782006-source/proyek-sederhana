<?php
session_start();
    include'database/koneksi.php';
     if (isset($_POST['login'])) {
        $username=$_POST['username'];
        $pasword=$_POST['password'];      
     }
    $query="SELECT * FROM users WHERE nmp ='username' AND password = 'password'";

    $kirim=mysqli_query($koneksi,$query);
?>