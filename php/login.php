<?php
session_start();

$conn = new mysqli("localhost", "root", "", "fitzone");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = trim($_POST['username']);
$password = $_POST['password'];

if ($username === "staff" && $password === "staff1234") {
    $_SESSION['username'] = "staff";
    echo "<script>
        alert('Welcome, Staff!');
        window.location.href = '../php/staff.php';
    </script>";
    exit();
}

$stmt = $conn->prepare("SELECT * FROM customer WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['username'] = $username;
        echo "<script>
            alert('Login successful! Welcome $username');
            window.location.href = '../php/index.php';
        </script>";
    } else {
        echo "<script>alert('Incorrect password!'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('User not found!'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>