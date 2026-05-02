<?php
session_start();
$conn = mysqli_connect("localhost","root","","edu_game");

$title = $_POST['title'];
$type = $_POST['type'];
$room = $_POST['room_code'];
$user = $_SESSION['user_id'];

mysqli_query($conn, "
INSERT INTO assessments (title, type, room_code, created_by)
VALUES ('$title','$type','$room','$user')
");

header("Location: choice.php");