<?php
$servername = "127.0.0.1:3306";
$username = "root";  // Default XAMPP
$password = "";      // Default kosong
$dbname = "kbs_vario";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
