<?php
$conn = mysqli_connect("localhost", "root", "", "edu_game");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];

    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_initial = mysqli_real_escape_string($conn, $_POST['middle_initial']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);

    $score = $_POST['score'];
    $assessment = mysqli_real_escape_string($conn, $_POST['assessment_type']);
    $grade = mysqli_real_escape_string($conn, $_POST['grade_level']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);

    $sql = "UPDATE students SET 
                first_name='$first_name',
                middle_initial='$middle_initial',
                last_name='$last_name',
                score='$score',
                assessment_type='$assessment',
                grade_level='$grade',
                section='$section'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: choice.php");
    exit();
}
?>