<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../html/login.html");
    exit();
}

include 'db.php';

$username = $_SESSION['username'];
$plan = isset($_GET['plan']) ? $_GET['plan'] : '';

if (empty($plan)) {
    echo "<script>alert('Invalid membership plan.'); window.location.href='../php/index.php';</script>";
    exit();
}

// Check if the user already has a membership
$sql_check = "SELECT * FROM membership WHERE username = ?";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('You already have a membership! Please remove it before selecting a new one.'); window.location.href='../php/index.php';</script>";
} else {
    // Insert the new membership
    $sql_insert = "INSERT INTO membership (username, plan_name) VALUES (?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ss", $username, $plan);

    if ($stmt_insert->execute()) {
        echo "<script>alert('Membership confirmed: " . ucfirst($plan) . "'); window.location.href='../php/index.php';</script>";
    } else {
        echo "<script>alert('Error confirming membership. Please try again.'); window.location.href='../php/index.php';</script>";
    }
}

$stmt->close();
$conn->close();
?>