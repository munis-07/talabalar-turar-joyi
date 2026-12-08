<?php

$host = "localhost";
$dbname = "smart_ttj";
$username = "root";
$password = "";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Bazaga ulanishda xatolik: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

?>