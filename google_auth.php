<?php
session_start();
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$token = $data['token'];

// ⚠️ In real apps, verify token using Google API
// For thesis demo, we simulate login

$email = "google_user@gmail.com";
$username = "Google User";

// Check if exists
$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $password = password_hash("google_login", PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);
    $stmt->execute();
}

$_SESSION['user'] = $username;
?>