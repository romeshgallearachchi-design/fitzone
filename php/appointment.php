<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Please log in to book an appointment!'); window.location.href='../login.php';</script>";
    exit();
}

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_SESSION['username'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $service = $_POST['service'];

    $stmt = $conn->prepare("INSERT INTO appointment (username, date, time, service, status) VALUES (?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("ssss", $username, $date, $time, $service);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment booked successfully!'); window.location.href='appointment.php';</script>";
    } else {
        echo "<script>alert('Booking failed! Try again.'); window.history.back();</script>";
    }
    $stmt->close();
}

// Fetch user's appointments
$username = $_SESSION['username'];
$query = $conn->prepare("SELECT * FROM appointment WHERE username = ? ORDER BY created_at DESC");
$query->bind_param("s", $username);
$query->execute();
$result = $query->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Appointments - FitZone</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: url('../img/register-bg.jpg') center center / cover no-repeat fixed;
      color: #f3f3f3;
      min-height: 100vh;
      backdrop-filter: brightness(0.7);
    }

    /* Navbar */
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

    form {
      width: 90%;
      max-width: 600px;
      margin: 30px auto;
      padding: 30px;
      background: rgba(0, 0, 0, 0.85);
      border-radius: 12px;
    }
    form label {
      font-size: 16px;
      margin-bottom: 5px;
      display: block;
    }
    form select,
    form input,
    form button {
      width: 100%;
      padding: 12px;
      margin: 10px 0 20px 0;
      border: none;
      border-radius: 6px;
      font-size: 15px;
    }
    form input, form select {
      background: #fff;
      color: #000;
    }
    form button {
      background: #FFD700;
      color: #000;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }
    form button:hover {
      background: #e6c200;
    }

    table {
      width: 90%;
      margin: 40px auto;
      border-collapse: collapse;
      background: rgba(0, 0, 0, 0.85);
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 14px 18px;
      border: 1px solid #333;
      text-align: left;
    }
    th {
      background: #FFD700;
      color: #000;
      font-weight: bold;
    }
    tr:nth-child(even) { background: #1c1c1c; }
    tr:nth-child(odd) { background: #222; }
    a {
      color: #FFD700;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      nav ul {
        flex-direction: column;
        gap: 10px;
      }
      form, table {
        width: 95%;
      }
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

  <h2>Book Your Appointment</h2>
  <form method="POST" action="">
    <label>Choose Service:</label>
    <select name="service" required>
      <option value="Personal Training">Personal Training</option>
      <option value="Yoga Session">Yoga Session</option>
      <option value="Diet Consultation">Diet Consultation</option>
    </select>

    <label>Select Date:</label>
    <input type="date" name="date" required>

    <label>Select Time:</label>
    <input type="time" name="time" required>

    <button type="submit">Book Appointment</button>
  </form>

  <h2>Your Appointments</h2>
  <table>
    <tr>
      <th>Service</th>
      <th>Date</th>
      <th>Time</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['service']); ?></td>
        <td><?php echo htmlspecialchars($row['date']); ?></td>
        <td><?php echo htmlspecialchars($row['time']); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>
        <td>
          <a href="edit_appointment.php?id=<?php echo $row['id']; ?>">Edit</a> |
          <a href="delete_appointment.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this appointment?');">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="5" style="text-align:center;">No appointments yet!</td></tr>
    <?php endif; ?>
  </table>

</body>
</html>

<?php
$query->close();
$conn->close();
?>