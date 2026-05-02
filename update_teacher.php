<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "edu_game");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $first = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $last = mysqli_real_escape_string($conn, $_POST['last_name']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $grade = mysqli_real_escape_string($conn, $_POST['grade_level']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);

    $query = "UPDATE teachers SET first_name='$first', middle_name='$middle', last_name='$last', 
              subject='$subject', grade_level='$grade', section='$section' WHERE id=$id";

    if (mysqli_query($conn, $query)) {
        header("Location: admin.php?msg=Updated");
    }
}
?>