<?php
include "db.php";
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false]);
    exit();
}

$name = trim($_POST['name'] ?? "");
$code = trim($_POST['code'] ?? "");

if ($name === "" || $code === "") {
    echo json_encode(["success" => false, "error" => "Empty fields"]);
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

$row = $result->fetch_assoc();
$room_id = (int)$row['id'];

$stmt = $conn->prepare("INSERT INTO students (room_id, name) VALUES (?, ?)");
$stmt->bind_param("is", $room_id, $name);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "student_id" => $stmt->insert_id
    ]);
} else {
    echo json_encode(["success" => false, "error" => "Insert failed"]);
}
?>