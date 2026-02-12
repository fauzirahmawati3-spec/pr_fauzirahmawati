<?php
$koneksi = mysqli_connect("localhost", "root", "", "pr_fauzirahmawati");

if (!$koneksi) {
    die("Koneksi database gagal");
}
