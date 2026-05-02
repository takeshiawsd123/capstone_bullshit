<?php
include "db.php";
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "error" => "Invalid request"]);
    exit();
}

$name = trim($_POST['name'] ?? "");

if ($name === "") {
    echo json_encode(["success" => false, "error" => "Teacher name required"]);
    exit();
}

function generateCode($length = 5) {
    return substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, $length);
}

do {
    $code = generateCode();

    $stmt = $conn->prepare("SELECT id FROM rooms WHERE room_code = ?");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $result = $stmt->get_result();

} while ($result->num_rows > 0);

$stmt = $conn->prepare("INSERT INTO rooms (room_code, teacher_name) VALUES (?, ?)");
$stmt->bind_param("ss", $code, $name);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "room_code" => $code
    ]);
} else {
    echo json_encode(["success" => false, "error" => "DB insert failed"]);
}
?>