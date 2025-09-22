<?php
session_start();
include 'db.php';

// Fetch all memberships
$sql = "SELECT * FROM membership";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Memberships - Fitzone</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-image: url('../img/gym7.jpg');
      background-size: cover;
      background-position: center;
      color: #fff;
    }

    .navbar {
  background-color: rgba(0, 0, 0, 0.9);
  padding: 8px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #333;
}

.navbar .brand {
  color: #f1c40f;
      font-size: 20px;
      font-weight: bold;
      text-transform: uppercase;
      transition: color 0.3s ease;
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 20px;
}

.dashboard-btn {
  background-color: black;
  color:white;
  padding: 6px 14px;
  font-weight: bold;
  text-decoration: none;
  border-radius: 5px;
  transition: background-color 0.3s ease;
}

.dashboard-btn:hover {
  background-color:rgb(50, 50, 50);
}

/* Search Bar */
.search-bar {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-left: 10px;
}

.search-bar select,
.search-bar input[type="submit"] {
  background-color: #222;
  color: white;
  padding: 6px 12px;
  border: none;
  border-radius: 5px;
  font-size: 14px;
}

.search-bar input[type="submit"] {
  background-color: yellow;
  color: black;
  font-weight: bold;
  cursor: pointer;
}

.search-bar input[type="submit"]:hover {
  background-color: #e6c300;
}

    .content {
      max-width: 1000px;
      margin: 40px auto;
      background-color: rgba(0, 0, 0, 0.85);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(255, 255, 0, 0.3);
    }

    h2 {
      text-align: center;
      color:rgb(255, 255, 255);
      margin-bottom: 25px;
      font-size: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #111;
      color: #fff;
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 14px;
      text-align: center;
      border-bottom: 1px solid #333;
    }

    th {
      background-color: black;
      color: yellow;
      font-size: 16px;
    }

    tr:hover {
      background-color: #1a1a1a;
    }

    td a {
      padding: 6px 12px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      font-size: 13px;
    }

    td a.edit {
      background-color:#1a1a1a;
      color: white;
    }

    td a.delete {
      background-color: red;
      color: white;
    }

    @media (max-width: 768px) {
      .search-bar {
        flex-direction: column;
        align-items: flex-start;
      }

      .navbar {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
</head>
<body>

<div class="navbar">
  <div class="brand">Fitzone staff</div>
  <div class="nav-links">
    <a href="../php/staff.php" class="dashboard-btn">Dashboard</a>

    <form action="" method="GET" class="search-bar">
      <select name="filter">
        <option value="">All Plans</option>
        <option value="basic">FitBasic</option>
        <option value="pro">FitPro</option>
        <option value="elite">FitElite</option>
      </select>
      <input type="submit" value="Search">
    </form>
  </div>
</div>

<div class="content">
  <h2>Manage Memberships</h2>
  <table>
    <tr>
      <th>Username</th>
      <th>Plan</th>
      <th>Actions</th>
    </tr>
    <?php
    $filter = isset($_GET['filter']) ? $_GET['filter'] : '';
    if (!empty($filter)) {
        $stmt = $conn->prepare("SELECT * FROM membership WHERE plan_name = ?");
        $stmt->bind_param("s", $filter);
        $stmt->execute();
        $result = $stmt->get_result();
    }

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['username']}</td>
                    <td>" . ucfirst($row['plan_name']) . "</td>
                    <td>
                      <a class='delete' href='delete_membership.php?username={$row['username']}' onclick=\"return confirm('Are you sure to delete this membership?')\">Delete</a>
                      <a class='edit' href='staff_edit_membership.php?username={$row['username']}'>Edit</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No memberships found.</td></tr>";
    }
    $conn->close();
    ?>
  </table>
</div>

</body>
</html>