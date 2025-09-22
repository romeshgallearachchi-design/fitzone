<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../html/login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_SESSION['username'];
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (empty($subject) || empty($message)) {
        echo "<script>alert('Subject and Message cannot be empty.'); window.location.href='../php/index.php';</script>";
        exit();
    }

    $conn = new mysqli("localhost", "root", "", "fitzone");

    if ($conn->connect_error) {
        die("Database Connection Failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO query (username, subject, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $subject, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Query sent successfully!'); window.location.href='../php/index.php';</script>";
    } else {
        echo "<script>alert('Error sending query. Try again.'); window.location.href='../php/index.php';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../php/index.php");
}
?>