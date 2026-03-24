<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $action = $_POST['action'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // REGISTER
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    
    $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $firstname, $lastname, $email, $hashed);
    
    // LOGIN
    if ($action == "login") {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user['username'];
                header("Location: index.php");
            } else {
                echo "<script>alert('Wrong password'); window.location='index.php';</script>";
            }
        } else {
            echo "<script>alert('User not found'); window.location='index.php';</script>";
        }
    }
}
?>