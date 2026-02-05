<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "areemal_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
