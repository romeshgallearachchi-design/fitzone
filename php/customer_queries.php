<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Please log in to view your queries!'); window.location.href='../html/login.html';</script>";
    exit();
}

$username = $_SESSION['username'];

// Handle deletion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $del_stmt = $conn->prepare("DELETE FROM query WHERE id = ? AND username = ?");
    $del_stmt->bind_param("is", $delete_id, $username);
    $del_stmt->execute();
    $del_stmt->close();
    echo "<script>alert('Query deleted successfully!'); window.location.href='customer_queries.php';</script>";
    exit();
}

// Handle update
if (isset($_POST['update_query'])) {
    $update_id = intval($_POST['query_id']);
    $new_subject = $_POST['subject'];
    $new_message = $_POST['message'];

    $upd_stmt = $conn->prepare("UPDATE query SET subject = ?, message = ? WHERE id = ? AND username = ?");
    $upd_stmt->bind_param("ssis", $new_subject, $new_message, $update_id, $username);
    $upd_stmt->execute();
    $upd_stmt->close();
    echo "<script>alert('Query updated successfully!'); window.location.href='customer_queries.php';</script>";
    exit();
}

// Fetch queries
$stmt = $conn->prepare("SELECT id, subject, message, reply, created_at FROM query WHERE username = ? ORDER BY created_at DESC");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Queries - Fitzone Gym</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: url('../img/gym5.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
    }
    header {
      background: rgba(0, 0, 0, 0.85);
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logo {
      font-size: 26px;
      font-weight: bold;
      color: #FFD700;
      font-family: 'Trebuchet MS', sans-serif;

    }
    nav ul {
      list-style: none;
      display: flex;
    }
    nav ul li a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      position: relative;
      padding: 10px 20px;
    }
    nav ul li a::after {
      content: '';
      height: 2px;
      width: 0;
      background: #FFD700;
      position: absolute;
      left: 0;
      bottom: -5px;
      transition: 0.3s;
    }
    nav ul li a:hover::after {
      width: 100%;
    }

    h2 {
      text-align: center;
      color:white;
      margin-top: 30px;
      font-weight: bold;
      text-transform: uppercase;
      transition: color 0.3s ease;
      background-color: rgba(0, 0, 0, 0.8);
    }

    table {
      width: 90%;
      margin: 20px auto;
      border-collapse: collapse;
      background-color: rgba(0, 0, 0, 0.8);
    }

    th, td {
      padding: 12px;
      border: 1px solid #444;
      text-align: left;
      color: #fff;
    }

    th {
      background: #ffcc00;
      color: black;
    }

    tr:nth-child(even) {
      background: rgba(255, 255, 255, 0.05);
    }

    .action-btn {
      color: black;
      background: #ffcc00;
      border: none;
      padding: 5px 10px;
      margin: 2px;
      cursor: pointer;
      text-decoration: none;
      font-weight: bold;
    }

    .action-btn:hover {
      background: #e6b800;
    }

    .edit-form {
      background: rgba(0, 0, 0, 0.85);
      padding: 20px;
      border: 1px solid #666;
      margin: 20px auto;
      width: 60%;
      border-radius: 10px;
    }

    .edit-form input,
    .edit-form textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: none;
      border-radius: 5px;
    }

    .edit-form button {
      background: #ffcc00;
      color: black;
      font-weight: bold;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
    }

    .edit-form button:hover {
      background: #e6b800;
    }
  </style>
</head>
<body>

<header>
    <div class="logo">FitZone</div>
    <nav>
      <ul>
        <li><a href="../php/index.php">Home</a></li>
      </ul>
    </nav>
  </header>

<h2>Your Queries & Staff Responses</h2>

<?php if (isset($_GET['edit'])): 
    $edit_id = intval($_GET['edit']);
    $edit_stmt = $conn->prepare("SELECT subject, message FROM query WHERE id = ? AND username = ?");
    $edit_stmt->bind_param("is", $edit_id, $username);
    $edit_stmt->execute();
    $edit_result = $edit_stmt->get_result()->fetch_assoc();
?>
<div class="edit-form">
  <form method="POST" action="customer_queries.php">
    <input type="hidden" name="query_id" value="<?php echo $edit_id; ?>">
    <label>Subject:</label>
    <input type="text" name="subject" value="<?php echo htmlspecialchars($edit_result['subject']); ?>" required>
    <label>Message:</label>
    <textarea name="message" rows="4" required><?php echo htmlspecialchars($edit_result['message']); ?></textarea>
    <button type="submit" name="update_query">Update Query</button>
  </form>
</div>
<?php 
$edit_stmt->close();
endif; 
?>

<table>
  <thead>
    <tr>
      <th>Subject</th>
      <th>Your Message</th>
      <th>Staff Reply</th>
      <th>Sent At</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['subject']); ?></td>
          <td><?php echo htmlspecialchars($row['message']); ?></td>
          <td><?php echo $row['reply'] ? htmlspecialchars($row['reply']) : 'Pending...'; ?></td>
          <td><?php echo $row['created_at']; ?></td>
          <td>
            <a class="action-btn" href="customer_queries.php?edit=<?php echo $row['id']; ?>">Edit</a>
            <a class="action-btn" href="customer_queries.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this query?');">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="5" style="text-align:center;">No queries submitted yet!</td></tr>
    <?php endif; ?>
  </tbody>
</table>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>