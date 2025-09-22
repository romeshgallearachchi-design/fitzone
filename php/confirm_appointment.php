<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['username'])) {
    echo "<script>alert('Please log in to book an appointment!'); window.location.href='../html/login.html';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_SESSION['username'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $service = $_POST['service'];

    $stmt = $conn->prepare("INSERT INTO appointment (username, date, time, service) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $date, $time, $service);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment confirmed!'); window.location.href='../php/index.php';</script>";
    } else {
        echo "<script>alert('Error booking appointment. Please try again.'); window.history.back();</script>";
    }

    $stmt->close();
}

$conn->close();
?>