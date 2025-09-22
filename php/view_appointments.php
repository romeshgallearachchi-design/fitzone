<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if (!isset($_SESSION['username']) || $_SESSION['username'] !== "staff") {
    echo "<script>alert('Staff access only!'); window.location.href='../html/login.html';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $id = $_POST['appointment_id'];
    $new_status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE appointment SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment status updated!'); window.location.href='view_appointments.php';</script>";
    }
    $stmt->close();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM appointment WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment deleted!'); window.location.href='view_appointments.php';</script>";
    }
    $stmt->close();
}

$result = $conn->query("SELECT * FROM appointment ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Appointments - Fitzone Gym Staff</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      background: url('../img/gym7.jpg') no-repeat center center fixed;
      background-size: cover;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      color: #fff;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: rgba(0, 0, 0, 0.9);
      padding: 12px 24px;
    }

    .navbar a {
      color: white;
      text-decoration: none;
      padding: 10px 20px;
      font-weight: bold;
      background-color: transparent;
      transition: all 0.3s ease;
      border-radius: 5px;
    }

    .navbar a:hover {
      background-color: yellow;
      color: black;
    }

    .navbar .logo {
      color: #f1c40f;
      font-size: 20px;
      font-weight: bold;
      text-transform: uppercase;
      transition: color 0.3s ease;
    }

    h2 {
      text-align: center;
      margin: 20px 0;
      color: white;
      font-size: 28px;
      font-weight: bold;
      text-transform: uppercase;
      transition: color 0.3s ease;
      background-color: rgba(0, 0, 0, 0.8);
    }

    table {
      width: 95%;
      margin: 0 auto 40px auto;
      border-collapse: collapse;
      background-color: rgba(0, 0, 0, 0.8);
      box-shadow: 0 0 20px #f1c40f;
    }

    th, td {
      padding: 14px;
      text-align: center;
      border: 1px solid #444;
      color: #fff;
    }

    th {
      background-color: yellow;
      color: black;
    }

    tr:nth-child(even) {
      background-color: rgba(255, 255, 255, 0.05);
    }

    tr:nth-child(odd) {
      background-color: rgba(255, 255, 255, 0.1);
    }

    select, button {
      padding: 6px 10px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
    }

    select {
      background-color: #444;
      color: white;
    }

    button {
      background-color: yellow;
      color: black;
      cursor: pointer;
      margin-top: 5px;
    }

    button:hover {
      background-color: #fff200;
    }

    .delete-btn {
  background-color: red;
  color: white;
  padding: 6px 12px;
  border: none;
  border-radius: 5px;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s ease;
}

.delete-btn:hover {
  background-color: darkred;
}
  </style>
</head>
<body>

<div class="navbar">
  <div class="logo">Fitzone Staff</div>
  <div class="nav-links">
    <a href="../php/staff.php">Dashboard</a>
    <a href="../php/manage_membership.php">View Memberships</a>
    <a href="../php/view_queries.php">View Queries</a>
  </div>
</div>

<h2>Manage Appointments</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Service</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo htmlspecialchars($row['service']); ?></td>
        <td><?php echo htmlspecialchars($row['date']); ?></td>
        <td><?php echo htmlspecialchars($row['time']); ?></td>
        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
                <select name="status">
                    <option <?php if($row['status']=="Pending") echo 'selected'; ?>>Pending</option>
                    <option <?php if($row['status']=="Confirmed") echo 'selected'; ?>>Confirmed</option>
                    <option <?php if($row['status']=="Completed") echo 'selected'; ?>>Completed</option>
                </select><br>
                <button type="submit" name="update_status">Update</button>
            </form>
        </td>
        <td>
    <form method="GET" onsubmit="return confirm('Are you sure to delete this appointment?');" style="display:inline;">
        <input type="hidden" name="delete" value="<?php echo $row['id']; ?>">
        <button type="submit" class="delete-btn">Delete</button>
    </form>
</td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="7">No appointments found!</td></tr>
<?php endif; ?>

</table>

</body>
</html>

<?php $conn->close(); ?>