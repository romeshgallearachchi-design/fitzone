<?php
include 'db.php';
$sql = "SELECT * FROM queries";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['customer_id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['subject']}</td>
        <td>{$row['message']}</td>
        <td>" . ($row['response_text'] ? $row['response_text'] : "No response yet") . "</td>
        <td><button onclick='respondToQuery({$row['id']})'>Respond</button></td>
    </tr>";
}
?>