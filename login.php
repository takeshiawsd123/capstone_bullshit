<?php
session_start();
include "db.php";

header("Content-Type: text/plain");

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    exit("error");
}

$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    exit("error");
}

$user = $result->fetch_assoc();

/* PASSWORD CHECK */
if (!password_verify($password, $user['password'])) {
    exit("error");
}

/* SESSION */
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = strtolower(trim($user['role']));

echo "success:" . $_SESSION['role'];
?>