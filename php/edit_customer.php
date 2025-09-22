<?php
include 'db.php';

$id = $_GET['id'];
$username = $_GET['username'];

$sql = "UPDATE customer SET username = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $username, $id);

if ($stmt->execute()) {
    echo "Username updated successfully.";
} else {
    echo "Error updating username.";
}

$stmt->close();
$conn->close();
?>