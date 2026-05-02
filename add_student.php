<?php
$conn = mysqli_connect("localhost", "root", "", "edu_game");

$first_name = $_POST['first_name'];
$middle_initial = $_POST['middle_initial'];
$last_name = $_POST['last_name'];
$score = $_POST['score'];
$assessment = $_POST['assessment_type'];
$grade = $_POST['grade_level'];
$section = $_POST['section'];

mysqli_query($conn, "INSERT INTO students 
(first_name, middle_initial, last_name, score, assessment_type, grade_level, section, status)
VALUES ('$first_name','$middle_initial','$last_name','$score','$assessment','$grade','$section','active')");

header("Location: choice.php");
exit();
?>