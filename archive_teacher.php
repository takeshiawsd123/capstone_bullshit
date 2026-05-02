<?php
session_start();

/**
 * ARCHIVE TEACHER
 * This script performs a "soft delete" by updating the teacher's status
 * to 'archived' instead of permanently deleting the record.
 */

// 1. Security Check: Ensure only logged-in admins can access this file
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit();
}

// 2. Database Connection
$conn = mysqli_connect("localhost", "root", "", "edu_game");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// 3. Process Archive Request
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Use a prepared statement to prevent SQL injection
    $stmt = $conn->prepare("UPDATE teachers SET status = 'archived' WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Success: Redirect back to admin dashboard with a success message
        header("Location: admin.php?msg=archived");
    } else {
        // Error handling
        echo "Error archiving record: " . $conn->error;
    }

    $stmt->close();
} else {
    // If no valid ID is provided, just send them back
    header("Location: admin.php");
}

mysqli_close($conn);
?>