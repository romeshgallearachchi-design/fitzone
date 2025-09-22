<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM customer WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "Customer deleted successfully.";
} else {
    echo "Error deleting customer.";
}

$stmt->close();
$conn->close();
?>