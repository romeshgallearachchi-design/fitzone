<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: ../html/login.html");
    exit();
}

$username = $_SESSION['username'];

$sql = "DELETE FROM membership WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);

if ($stmt->execute()) {
    echo "<script>alert('Membership cancelled successfully.'); window.location.href='view_membership.php';</script>";
} else {
    echo "<script>alert('Error cancelling membership.'); window.location.href='view_membership.php';</script>";
}

$stmt->close();
$conn->close();
?>