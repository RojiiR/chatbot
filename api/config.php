<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "bot_roji";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal");
}

?>