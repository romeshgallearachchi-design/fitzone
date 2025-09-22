<?php
include 'db.php';

if (isset($_GET['username'])) {
    $username = $_GET['username'];

    $stmt = $conn->prepare("DELETE FROM membership WHERE username = ?");
    $stmt->bind_param("s", $username);

    if ($stmt->execute()) {
        echo "<script>alert('Membership deleted successfully.'); window.location.href='manage_membership.php';</script>";
    } else {
        echo "<script>alert('Failed to delete membership.'); window.location.href='manage_membership.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='manage_membership.php';</script>";
}

$conn->close();
?>