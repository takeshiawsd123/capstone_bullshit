<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "edu_game");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_name = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $grade_level = mysqli_real_escape_string($conn, $_POST['grade_level']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);

    $query = "INSERT INTO teachers (first_name, middle_name, last_name, subject, grade_level, section) 
              VALUES ('$first_name', '$middle_name', '$last_name', '$subject', '$grade_level', '$section')";

    if (mysqli_query($conn, $query)) {
        header("Location: admin.php?msg=Teacher added successfully");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>