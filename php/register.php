<?php
session_start();

$conn = new mysqli("localhost", "root", "", "fitzone");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = trim($_POST['email']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$confirm = $_POST['confirm'];

if ($password !== $confirm) {
    echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
    exit();
}

$stmt = $conn->prepare("SELECT * FROM customer WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Username or Email already exists!'); window.history.back();</script>";
    exit();
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO customer (email, username, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $email, $username, $hashedPassword);

if ($stmt->execute()) {
    $_SESSION['username'] = $username;
    echo "<script>
        alert('Registration successful! Welcome $username');
        window.location.href = '../php/index.php';
    </script>";
} else {
    echo "<script>alert('Error during registration!'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>