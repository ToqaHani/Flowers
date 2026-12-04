<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "ward_store_db";
$port     = 3307;

$conn = mysqli_connect($host, $username, $password, $database, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$conn->set_charset("utf8mb4");
?>