<?php
session_start();
include 'db.php';

$username = $_SESSION['username'];
$new_plan = $_POST['new_plan'];

$sql = "UPDATE membership SET plan_name = ? WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $new_plan, $username);

if ($stmt->execute()) {
    echo "<script>alert('Membership updated to " . ucfirst($new_plan) . "'); window.location.href='view_membership.php';</script>";
} else {
    echo "<script>alert('Error updating membership.'); window.location.href='view_membership.php';</script>";
}

$stmt->close();
$conn->close();
?>