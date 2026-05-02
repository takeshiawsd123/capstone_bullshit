<?php
// Unified database configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "edu_game";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>