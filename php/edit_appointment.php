<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if (!isset($_SESSION['username'])) {
    echo "<script>alert('Please log in to edit your appointments!'); window.location.href='../html/login.html';</script>";
    exit();
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service = $_POST['service'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $stmt = $conn->prepare("UPDATE appointment SET service = ?, date = ?, time = ? WHERE id = ? AND username = ?");
    $stmt->bind_param("sssis", $service, $date, $time, $id, $_SESSION['username']);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment updated!'); window.location.href='appointment.php';</script>";
    } else {
        echo "<script>alert('Update failed.'); window.history.back();</script>";
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM appointment WHERE id = ? AND username = ?");
$stmt->bind_param("is", $id, $_SESSION['username']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    echo "<script>alert('Invalid Appointment!'); window.location.href='appointment.php';</script>";
    exit();
}
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Appointment - Fitzone Gym</title>
<link rel="stylesheet" href="../css/style.css">
<style>
    /* Apply the background image */
    body {
        background-image: url('../img/register-bg.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        font-family: Arial, sans-serif;
        color: #fff;
    }

    /* Resetting default margin and padding */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Navigation Bar */
    .navigation-bar {
        position: absolute;
        top: 20px;
        left: 20px;
        z-index: 10;
    }
    .navigation-bar a {
        color: #fff;
        text-decoration: none;
        font-size: 20px;
        padding: 10px 15px;
        background-color: rgba(0, 0, 0, 0.6);
        border-radius: 5px;
        transition: background 0.3s ease;
    }
    .navigation-bar a:hover {
        background-color: #ffcc00;
    }

    /* Main container */
    .container {
        width: 100%;
        max-width: 900px;
        background: rgba(0, 0, 0, 0.7);
        border-radius: 10px;
        padding: 30px;
        margin: 100px auto;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    /* Header */
    header {
        text-align: center;
        padding: 10px;
        margin-bottom: 20px;
        font-size: 28px;
        color: #ffcc00;
    }

    /* Form styling */
    form {
        width: 100%;
    }

    form input, form select, form button {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 2px solid #555;
        border-radius: 5px;
        background-color: #222;
        color: #fff;
        font-size: 16px;
    }

    form input:focus, form select:focus {
        border-color: #ffcc00;
        outline: none;
    }

    form button {
        background-color: #ffcc00;
        color: #222;
        cursor: pointer;
        font-size: 18px;
        transition: background-color 0.3s ease;
    }

    form button:hover {
        background-color: #e5b700;
    }

    label {
        font-size: 16px;
        margin-bottom: 8px;
        display: block;
    }

    .error-message {
        color: #ffcc00;
        text-align: center;
        margin-top: 15px;
    }
</style>
</head>
<body>

<!-- Navigation Bar -->
<div class="navigation-bar">
<a href="../php/index.php">Home</a>
</div>

<!-- Main container for editing the appointment -->
<div class="container">
    <header>Edit Appointment</header>

    <!-- Appointment editing form -->
    <form method="POST">
        <label for="service">Choose Service:</label>
        <select name="service" id="service" required>
            <option value="Personal Training" <?php if ($row['service'] == 'Personal Training') echo 'selected'; ?>>Personal Training</option>
            <option value="Yoga Session" <?php if ($row['service'] == 'Yoga Session') echo 'selected'; ?>>Yoga Session</option>
            <option value="Diet Consultation" <?php if ($row['service'] == 'Diet Consultation') echo 'selected'; ?>>Diet Consultation</option>
        </select>

        <label for="date">Date:</label>
        <input type="date" name="date" value="<?php echo $row['date']; ?>" required>

        <label for="time">Time:</label>
        <input type="time" name="time" value="<?php echo $row['time']; ?>" required>

        <button type="submit">Update Appointment</button>
    </form>

    <!-- Error message section if any error occurs -->
    <div class="error-message">
        <?php if(isset($error_message)) echo $error_message; ?>
    </div>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>