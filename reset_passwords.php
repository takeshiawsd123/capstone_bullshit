<?php
$conn = mysqli_connect("localhost", "root", "", "edu_game");

/* RESET teacher password */
$teacher = password_hash("teacher", PASSWORD_DEFAULT);
mysqli_query($conn, "UPDATE users SET password='$teacher' WHERE username='teacher'");

/* RESET admin password */
$admin = password_hash("admin123", PASSWORD_DEFAULT);
mysqli_query($conn, "UPDATE users SET password='$admin' WHERE username='admin'");

echo "Passwords fixed successfully";
?>