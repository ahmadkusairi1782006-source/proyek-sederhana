<?php
    $host="localhost";
    $user="root";
    $paswoet="";
    $db="db_proyek_saya";

    $koneksi = mysqli_connect ($host, $user, $paswoet, $db);
if (!$koneksi) {
    die("koneksi gagal *-*".mysqli_connect_error());
}

?>