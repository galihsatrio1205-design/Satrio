<?php
session_start();
require 'config.php';

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

$nim   = $_POST['fnim'];
$nama  = $_POST['fnama'];
$email = $_POST['femail'];
$telepon = mysqli_real_escape_string($conn, $_POST['ftelepon']);
$pesan = $_POST['fpesan'];

$sql = "INSERT INTO mhs (NIM, Nama, Email, Telepon, Pesan)
        VALUES ('$nim', '$nama', '$email', '$telepon', '$pesan')";

if (mysqli_query($conn, $sql)) {
    header("Location: cetak.php");
    exit;
} else {
    echo "Gagal menyimpan data";
}
