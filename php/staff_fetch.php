<?php
include 'db.php';

$sql = "SELECT * FROM customer";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['email']}</td>
                <td>{$row['username']}</td>
                <td>****</td>
                <td>
                    <button class='action-btn edit-btn' onclick='editCustomer({$row['id']})'>Edit</button>
                    <button class='action-btn delete-btn' onclick='deleteCustomer({$row['id']})'>Delete</button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No customers found</td></tr>";
}

$conn->close();
?>