<?php
$conn = mysqli_connect("localhost","root","","edu_game");

$assessment_id = $_POST['assessment_id'];
$q = $_POST['question'];
$a = $_POST['a'];
$b = $_POST['b'];
$c = $_POST['c'];
$d = $_POST['d'];
$correct = $_POST['correct'];

mysqli_query($conn, "
INSERT INTO assessment_questions 
(assessment_id, question, option_a, option_b, option_c, option_d, correct_answer)
VALUES 
('$assessment_id','$q','$a','$b','$c','$d','$correct')
");

echo json_encode(["success"=>true]);