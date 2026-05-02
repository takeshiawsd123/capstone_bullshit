<?php
$conn = mysqli_connect("localhost", "root", "", "edu_game");

if (!isset($_GET['id'])) {
    header("Location: archived_students.php");
    exit();
}

$id = (int) $_GET['id'];

$sql = "UPDATE students SET status='active' WHERE id=$id";
mysqli_query($conn, $sql);

header("Location: archived_students.php");
exit();
?>