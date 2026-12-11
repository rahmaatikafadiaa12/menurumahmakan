<?php
$koneksi = mysqli_connect("localhost", "root", "", "pemesananrahma");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>