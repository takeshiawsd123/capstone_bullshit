<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "edu_game");

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // I-update ang status pabalik sa active
    $query = "UPDATE teachers SET status = 'active' WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        // I-redirect pabalik sa archive page na may success message
        header("Location: archived_teachers.php?restored=success");
    } else {
        echo "Error restoring record: " . mysqli_error($conn);
    }
} else {
    header("Location: archived_teachers.php");
}
?>