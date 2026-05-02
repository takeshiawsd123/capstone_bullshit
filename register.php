<?php
include "db.php";

header("Content-Type: application/json");

$username = trim($_POST['username'] ?? "");
$password = $_POST['password'] ?? "";
$role = $_POST['role'] ?? "student";

if ($username === "" || $password === "") {
    echo json_encode(["success" => false]);
    exit();
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    echo json_encode(["success" => false, "error" => "Exists"]);
    exit();
}

$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $hash, $role);

echo json_encode([
    "success" => $stmt->execute()
]);
?>