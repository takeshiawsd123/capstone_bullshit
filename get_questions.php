<?php
include "db.php";
header("Content-Type: application/json");

$code = trim($_GET['code'] ?? "");

if ($code === "") {
    echo json_encode(["success" => false]);
    exit();
}

$stmt = $conn->prepare("SELECT id FROM rooms WHERE room_code = ?");
$stmt->bind_param("s", $code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["success" => false, "error" => "Room not found"]);
    exit();
}

$room = $result->fetch_assoc();
$room_id = (int)$room['id'];

$stmt = $conn->prepare("SELECT * FROM questions WHERE room_id = ?");
$stmt->bind_param("i", $room_id);
$stmt->execute();
$res = $stmt->get_result();

$questions = [];

while ($row = $res->fetch_assoc()) {
    $questions[] = $row;
}

echo json_encode([
    "success" => true,
    "questions" => $questions
]);
?>