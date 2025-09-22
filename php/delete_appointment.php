<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if (!isset($_SESSION['username'])) {
    echo "<script>alert('Please log in to delete your appointments!'); window.location.href='../html/login.html';</script>";
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM appointment WHERE id = ? AND username = ?");
$stmt->bind_param("is", $id, $_SESSION['username']);

if ($stmt->execute()) {
    echo "<script>alert('Appointment deleted!'); window.location.href='appointment.php';</script>";
} else {
    echo "<script>alert('Delete failed!'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>