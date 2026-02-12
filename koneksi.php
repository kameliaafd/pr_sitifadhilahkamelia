<?php
$koneksi = mysqli_connect("localhost", "root", "", "pr_sitifadhilahkamelia");

if (!$koneksi) {
    die("Koneksi database gagal");
}
