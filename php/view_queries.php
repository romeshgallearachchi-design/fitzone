<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply'], $_POST['id'])) {
    $reply = trim($_POST['reply']);
    $id = intval($_POST['id']);

    $stmt = $conn->prepare("UPDATE query SET reply = ? WHERE id = ?");
    $stmt->bind_param("si", $reply, $id);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Response sent successfully!'); window.location.href='view_queries.php';</script>";
    exit();
}

$result = $conn->query("SELECT * FROM query ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Customer Queries - Fitzone</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('../img/gym7.jpg') no-repeat center center fixed;
      background-size: cover;
      color: white;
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
      color: white;
      margin-top: 30px;
      font-size: 20px;
      font-weight: bold;
      text-transform: uppercase;
      transition: color 0.3s ease;
      background-color: rgba(0, 0, 0, 0.8);
    }

    table {
      width: 95%;
      margin: 30px auto;
      border-collapse: collapse;
      background-color: rgba(0, 0, 0, 0.85);
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 14px;
      border: 1px solid #444;
      text-align: left;
      vertical-align: top;
    }

    th {
      background-color: yellow;
      color: black;
      font-weight: bold;
    }

    tr:nth-child(even) {
      background-color: rgba(255, 255, 255, 0.05);
    }

    tr:nth-child(odd) {
      background-color: rgba(255, 255, 255, 0.08);
    }

    textarea {
      width: 100%;
      height: 80px;
      padding: 8px;
      border-radius: 5px;
      resize: vertical;
      font-size: 14px;
    }

    button {
      margin-top: 8px;
      padding: 8px 14px;
      background-color: #fff;
      color: #FFD700;
      border: 2px solid #FFD700;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #FFD700;
      color: black;
    }

    form {
      display: flex;
      flex-direction: column;
    }
  </style>
</head>
<body>

<div class="navbar">
  <div class="logo">Fitzone Staff</div>
  <div class="nav-links">
    <a href="../php/staff.php">Dashboard</a>
    <a href="../php/manage_membership.php">View Memberships</a>
    <a href="../php/view_appointments.php">View Appointments</a>
  </div>
</div>

  <h2>Customer Queries</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Response</th>
        <th>Reply Now</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['username']); ?></td>
          <td><?php echo htmlspecialchars($row['subject']); ?></td>
          <td><?php echo htmlspecialchars($row['message']); ?></td>
          <td><?php echo $row['reply'] ? htmlspecialchars($row['reply']) : 'No reply yet'; ?></td>
          <td>
            <form method="POST">
              <textarea name="reply" placeholder="Type response..." required><?php echo htmlspecialchars($row['reply'] ?? ''); ?></textarea>
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <button type="submit">Reply</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>

<?php $conn->close(); ?>