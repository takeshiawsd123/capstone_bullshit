<?php
include "db.php";

$res = $conn->query("SELECT username, password FROM users WHERE username='admin'");
$row = $res->fetch_assoc();

echo "USERNAME: " . $row['username'] . "<br>";

if (password_verify("admin123", $row['password'])) {
    echo "PASSWORD MATCH ✔";
} else {
    echo "PASSWORD WRONG ❌";
}
?>