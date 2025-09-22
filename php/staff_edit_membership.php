<?php
include 'db.php';

if (isset($_GET['username'])) {
    $username = $_GET['username'];

    // Get current plan
    $stmt = $conn->prepare("SELECT plan_name FROM membership WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($current_plan);
    $stmt->fetch();
    $stmt->close();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_plan = $_POST['plan'];
        $update_stmt = $conn->prepare("UPDATE membership SET plan_name = ? WHERE username = ?");
        $update_stmt->bind_param("ss", $new_plan, $username);

        if ($update_stmt->execute()) {
            echo "<script>alert('Membership updated successfully.'); window.location.href='manage_membership.php';</script>";
        } else {
            echo "<script>alert('Failed to update membership.'); window.location.href='manage_membership.php';</script>";
        }

        $update_stmt->close();
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='manage_membership.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Membership - Fitzone</title>
  <style>
    body {
      background-image: url('../img/register-bg.jpg');
      background-size: cover;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #fff;
      margin: 0;
      padding: 0;
    }

    .form-container {
      max-width: 500px;
      margin: 100px auto;
      background-color: rgba(0, 0, 0, 0.8);
      padding: 30px;
      border-radius: 10px;
    }

    h2 {
      color: yellow;
      text-align: center;
      margin-bottom: 20px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    select, button {
      padding: 10px;
      font-size: 16px;
      border-radius: 5px;
      border: none;
    }

    button {
      background-color: yellow;
      color: black;
      cursor: pointer;
      font-weight: bold;
    }

    a.back {
      display: inline-block;
      text-align: center;
      margin-top: 20px;
      color: yellow;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Edit Membership for <span style="color:white"><?php echo htmlspecialchars($username); ?></span></h2>
    <form method="POST">
      <label for="plan">Select New Plan:</label>
      <select name="plan" id="plan" required>
        <option value="basic" <?php if ($current_plan === 'basic') echo 'selected'; ?>>FitBasic</option>
        <option value="pro" <?php if ($current_plan === 'pro') echo 'selected'; ?>>FitPro</option>
        <option value="elite" <?php if ($current_plan === 'elite') echo 'selected'; ?>>FitElite</option>
      </select>
      <button type="submit">Update Plan</button>
    </form>
    <a class="back" href="manage_membership.php">Back to Memberships</a>
  </div>
</body>
</html>