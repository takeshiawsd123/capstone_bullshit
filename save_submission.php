<?php
session_start();
header('Content-Type: application/json');

$conn = mysqli_connect("localhost", "root", "", "edu_game");

if (!$conn) {
    die(json_encode(["success" => false, "error" => "DB connection failed"]));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Get Student ID from Session
    $student_id = $_SESSION['user_id'] ?? null;

    if (!$student_id) {
        echo json_encode(["success" => false, "error" => "No student session found"]);
        exit();
    }

    // 2. Get Data from POST (Sent via URLSearchParams in take_assessment.php)
    $assessment_id = $_POST['assessment_id'] ?? null;
    $score = $_POST['score'] ?? 0;

    // 3. Validation
    if (!$assessment_id) {
        echo json_encode(["success" => false, "error" => "Missing assessment ID"]);
        exit();
    }

    $assessment_id = intval($assessment_id);
    $score = intval($score);
    $student_id = intval($student_id);

    // 4. Insert into the 'submissions' table (matching your SQL dump exactly)
    // Table columns: id, student_id, assessment_id, score, submitted_at, status
    $insert = "INSERT INTO submissions (student_id, assessment_id, score, submitted_at, status)
               VALUES ($student_id, $assessment_id, $score, NOW(), 'submitted')";

    if (mysqli_query($conn, $insert)) {
        echo json_encode([
            "success" => true,
            "submission_id" => mysqli_insert_id($conn)
        ]);
    } else {
        echo json_encode([
            "success" => false, 
            "error" => "Insert failed: " . mysqli_error($conn)
        ]);
    }
}
?>