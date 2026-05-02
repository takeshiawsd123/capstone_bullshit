<?php
$conn = mysqli_connect("localhost", "root", "", "edu_game");

if (!isset($_GET['id'])) {
    header("Location: choice.php");
    exit();
}

$id = (int) $_GET['id'];

$sql = "UPDATE students SET status='archived' WHERE id=$id";
mysqli_query($conn, $sql);

header("Location: choice.php");
exit();
?>