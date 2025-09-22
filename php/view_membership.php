<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../html/login.html");
    exit();
}

include 'db.php';

$username = $_SESSION['username'];
$sql = "SELECT * FROM membership WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$membership = null;
if ($result->num_rows > 0) {
    $membership = $result->fetch_assoc();
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Membership - Fitzone Gym</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    /* Background and Reset */
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('../img/register-bg.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
    }

    /* Navbar */
    .navbar {
      background-color: rgba(0, 0, 0, 0.85);
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 999;
    }

    .navbar .brand {
      font-size: 28px;
      font-weight: bold;
      color:#FFD700;
      text-transform: uppercase;
    }

    .navbar .nav-links a {
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 20px;
      background-color:rgb(39, 39, 39);
      border-radius: 5px;
      transition: 0.3s ease;
    }

    .navbar .nav-links a:hover {
      background-color:rgb(20, 20, 20);
      color: white;
    }

    /* Panel Layout */
    .membership-panel {
      max-width: 600px;
      background-color: rgba(0, 0, 0, 0.85);
      margin: 80px auto;
      padding: 35px 40px;
      border-radius: 12px;
      box-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
      text-align: center;
    }

    .membership-panel h2 {
      color: #FFD700;
      margin-bottom: 25px;
      font-size: 26px;
    }

    .membership-panel p {
      font-size: 18px;
      margin: 10px 0;
    }

    .membership-panel form {
      display: inline-block;
      margin-top: 20px;
    }

    .membership-panel select {
      padding: 8px 12px;
      border-radius: 5px;
      border: none;
      background-color: #333;
      color: #FFD700;
      font-weight: bold;
    }

    .membership-panel button {
      margin-top: 15px;
      padding: 10px 25px;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .cancel-btn {
      background-color:rgb(252, 70, 70);
      color: white;
      margin-right: 10px;
    }

    .cancel-btn:hover {
      background-color: #cc0000;
    }

    .edit-btn {
      background-color:rgb(50, 50, 50);
      color: white;
    }

    .edit-btn:hover {
      background-color:rgb(20, 20, 20);
    }

    .btn-link {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 20px;
      background-color: #FFD700;
      color: black;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }

    .btn-link:hover {
      background-color: #e6c200;
      color: black;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <div class="brand">Fitzone</div>
  <div class="nav-links">
    <a href="index.php">Home</a>
  </div>
</div>

<!-- Membership Panel -->
<div class="membership-panel">
  <?php if ($membership): ?>
    <h2>Your Current Membership</h2>
    <p><strong>Plan:</strong> <?php echo ucfirst($membership['plan_name']); ?></p>
    <p><strong>Status:</strong> <?php echo $membership['status']; ?></p>
    <p><strong>Joined On:</strong> <?php echo date('F j, Y', strtotime($membership['created_at'])); ?></p>

    <form action="cancel_membership.php" method="POST" onsubmit="return confirm('Are you sure you want to cancel your membership?');">
      <button type="submit" class="cancel-btn">Cancel Membership</button>
    </form>

    <form action="edit_membership.php" method="POST">
      <label for="new_plan"><strong>Change Plan:</strong></label><br>
      <select name="new_plan" required>
        <option value="" disabled selected>Select Plan</option>
        <option value="basic">FitBasic</option>
        <option value="pro">FitPro</option>
        <option value="elite">FitElite</option>
      </select><br>
      <button type="submit" class="edit-btn">Update Membership</button>
    </form>
  <?php else: ?>
    <h2>No Membership Found</h2>
    <p>You haven't purchased any membership yet.</p>
    <a href="index.php#memberships" class="btn-link">View Plans</a>
  <?php endif; ?>
</div>

</body>
</html>