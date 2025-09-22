<?php
session_start();
include 'db.php'; // Ensure db.php connects to your fitzone database

// Handle form submission
$postSuccess = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['title'], $_POST['content'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($content)) {
        $stmt = $conn->prepare("INSERT INTO blog_posts (title, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $content);
        if ($stmt->execute()) {
            $postSuccess = true;
        }
        $stmt->close();
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM blog_posts WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    $stmt->close();
    header("Location: staff_post_blog.php");
    exit();
}

// Fetch all blog posts
$result = $conn->query("SELECT * FROM blog_posts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Post Blog - Fitzone Staff</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      background-image: url('../img/gym7.jpg');
      background-size: cover;
      background-position: center;
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: white;
    }

    .navbar {
      background-color: rgba(0, 0, 0, 0.9);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar .brand {
      color: #f1c40f;
      font-size: 20px;
      font-weight: bold;
      text-transform: uppercase;
      transition: color 0.3s ease;
    }

    .navbar a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      margin-left: 20px;
      padding: 6px 12px;
      border-radius: 5px;
      transition: 0.3s;
    }

    .navbar a:hover {
      background-color: grey;
      color: white;
    }

    .container {
      max-width: 1000px;
      margin: 40px auto;
      background-color: rgba(0, 0, 0, 0.85);
      padding: 30px;
      border-radius: 10px;
    }

    h2 {
      text-align: center;
      color:white;
      margin-bottom: 30px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
      margin-bottom: 40px;
    }

    input[type="text"], textarea {
      padding: 12px;
      font-size: 16px;
      border: none;
      border-radius: 5px;
      width: 100%;
    }

    textarea {
      resize: vertical;
      height: 120px;
    }

    button {
      background-color: yellow;
      color: black;
      border: none;
      padding: 10px 20px;
      font-size: 16px;
      font-weight: bold;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background-color: #f1c40f;
    }

    .notification {
      text-align: center;
      color: lime;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .blog-post {
      background-color: #1a1a1a;
      border: 1px solid #444;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 8px;
    }

    .blog-post h3 {
      color: yellow;
    }

    .blog-post .date {
      font-size: 14px;
      color: #ccc;
      margin-bottom: 10px;
    }

    .blog-post .actions a {
      color: red;
      text-decoration: none;
      font-size: 14px;
      font-weight: bold;
    }

    .blog-post .actions a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="navbar">
  <div class="brand">Fitzone Staff</div>
  <div>
    <a href="staff.php">Dashboard</a>
  </div>
</div>

<div class="container">
  <h2>Post a Blog</h2>

  <?php if ($postSuccess): ?>
    <div class="notification">Blog posted successfully!</div>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="title" placeholder="Enter blog title" required>
    <textarea name="content" placeholder="Write your blog content here..." required></textarea>
    <button type="submit">Post Blog</button>
  </form>

  <h2>Existing Blog Posts</h2>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="blog-post">
        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <div class="date">Posted on: <?php echo date("F j, Y, g:i a", strtotime($row['created_at'])); ?></div>
        <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
        <div class="actions">
          <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this blog?');">Delete</a>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No blog posts yet.</p>
  <?php endif; ?>
</div>

</body>
</html>