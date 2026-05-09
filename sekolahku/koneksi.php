<?php
$conn = mysqli_connect("localhost", "root", "", "sekolahku");
if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}