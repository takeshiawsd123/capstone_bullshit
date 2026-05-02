<?php
include "db.php";
header("Content-Type: application/json");

$id = (int)($_POST['id'] ?? 0);
$score = (int)($_POST['score'] ?? 0);

if ($id <= 0) {
    echo json_encode(["success" => false]);
    exit();
}

$stmt = $conn->prepare("UPDATE students SET score = ? WHERE id = ?");
$stmt->bind_param("ii", $score, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
?>