<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if (!isset($_SESSION['username']) || $_SESSION['username'] !== "staff") {
    echo "<script>alert('Staff access only!'); window.location.href='../html/login.html';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fitzone Staff Dashboard</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #f0f0f0;
      background: url('../img/gym4.jpg') no-repeat center center fixed;
      background-size: cover;
    }

    nav {
      background: rgba(0, 0, 0, 0.8);
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.7);
    }

    nav .branding {
      color: #f1c40f;
      font-size: 20px;
      font-weight: bold;
      text-transform: uppercase;
      transition: color 0.3s ease;
    }

    nav .branding:hover {
      color: yellow;
      cursor: default;
    }

    nav .links a {
      color: #ffffff;
      text-decoration: none;
      margin: 0 15px;
      font-weight: 600;
      transition: 0.3s;
    }

    nav .links a:hover {
      color: yellow;
    }

    nav .search-box input {
      padding: 10px;
      border: none;
      border-radius: 8px;
      outline: none;
      width: 180px;
      background: #2a2a2a;
      color: #f0f0f0;
    }

    nav .search-box button {
      padding: 10px 16px;
      margin-left: 10px;
      border: none;
      border-radius: 8px;
      background: white;
      color: black;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    nav .search-box button:hover {
      background: yellow;
    }

    .container {
      width: 90%;
      margin: 30px auto;
      background: rgba(0, 0, 0, 0.8);
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 0 20px #f1c40f;
    }

    h1 {
      text-align: center;
      color:rgb(255, 255, 255);
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      overflow: hidden;
      border-radius: 10px;
    }

    table thead {
      background: #f1c40f;
    }

    table thead th {
      padding: 15px;
      color:black;
      font-weight: bold;
    }

    table tbody tr {
      background: #262626;
      transition: 0.3s;
    }

    table tbody tr:hover {
      background: #333;
    }

    table td {
      padding: 14px;
      text-align: center;
      border-bottom: 1px solid #333;
    }

    .action-btn {
      padding: 8px 14px;
      margin: 0 4px;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .edit-btn {
      background: #000000;
      color: white;
    }

    .edit-btn:hover {
      background:rgb(31, 31, 31);
    }

    .delete-btn {
      background: #ff3b3b;
      color: white;
    }

    .delete-btn:hover {
      background: #ff5555;
    }

    .nav-container {
      display: flex;
      align-items: center;
    }
  </style>
</head>
<body>

<nav>
  <div class="nav-container">
    <div class="branding">Fitzone Staff</div>
    <div class="links">
      <a href="../php/view_queries.php">View Queries</a>
      <a href="../php/manage_membership.php">View Memberships</a>
      <a href="#" onclick="navigate('appointments')">View Appointments</a>
      <a href="../php/staff_post_blog.php">Post Blogs</a>
      <a href="../php/logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to log out?');">Logout</a>
    </div>
  </div>
  <div class="search-box">
    <input type="text" id="searchInput" placeholder="Search by ID">
    <button onclick="searchCustomer()">Search</button>
  </div>
</nav>

<div class="container">
  <h1>Customer Management</h1>
  <table id="customerTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Email</th>
        <th>Username</th>
        <th>Password</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td colspan="5">Loading data...</td>
      </tr>
    </tbody>
  </table>
</div>

<script>
window.onload = function() {
    fetchCustomers();
};

function fetchCustomers() {
    fetch("../php/staff_fetch.php")
        .then(response => response.text())
        .then(data => {
            document.querySelector("#customerTable tbody").innerHTML = data;
        })
        .catch(error => console.error('Error:', error));
}

function deleteCustomer(id) {
    if (confirm("Are you sure you want to delete this customer?")) {
        fetch("../php/delete_customer.php?id=" + id)
            .then(response => response.text())
            .then(data => {
                alert(data);
                fetchCustomers();
            })
            .catch(error => console.error('Error:', error));
    }
}

function editCustomer(id) {
    var newUsername = prompt("Enter new username:");
    if (newUsername) {
        fetch("../php/edit_customer.php?id=" + id + "&username=" + encodeURIComponent(newUsername))
            .then(response => response.text())
            .then(data => {
                alert(data);
                fetchCustomers();
            })
            .catch(error => console.error('Error:', error));
    }
}

function searchCustomer() {
    var input = document.getElementById('searchInput').value.toLowerCase();
    var rows = document.querySelectorAll("#customerTable tbody tr");
    rows.forEach(function(row) {
        var idCell = row.querySelector("td").textContent.toLowerCase();
        row.style.display = idCell.includes(input) ? "" : "none";
    });
}

function navigate(section) {
    switch(section) {
        case 'queries':
            window.location.href = "../php/view_queries.php";
            break;
        case 'appointments':
            window.location.href = "../php/view_appointments.php";
            break;
        case 'memberships':
            window.location.href = "../php/view_memberships.php";
            break;
        case 'blogs':
            window.location.href = "../php/post_blogs.php";
            break;
        case 'dashboard':
            window.location.href = "staff.php";
            break;
    }
}
</script>

</body>
</html>