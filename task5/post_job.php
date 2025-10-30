<?php
require_once "includes/auth.php";
require_once "includes/db.php";
require_once "includes/functions.php";

if ($_SESSION['user_role'] !== 'admin') {
    echo "<script>alert('Access denied: Admins only!');window.location='dashboard.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $company = sanitize($_POST['company']);
    $location = sanitize($_POST['location']);
    $description = sanitize($_POST['description']);
    $posted_by = $_SESSION['user_email'];

    if (!empty($title) && !empty($company) && !empty($location)) {
        $stmt = $conn->prepare("INSERT INTO jobs (title, company, location, description, posted_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $company, $location, $description, $posted_by);
        if ($stmt->execute()) {
            echo "<script>alert('Job posted successfully!');window.location='index.php';</script>";
        } else {
            echo "<script>alert('Database error. Try again.');</script>";
        }
    } else {
        echo "<script>alert('All fields are required');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Post Job - JobQuest</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>
<header>
  <h2>Post a New Job</h2>
  <nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="index.php">Home</a> |
    <a href="logout.php">Logout</a>
  </nav>
</header>

<main>
<form method="POST" class="form-card">
  <label>Job Title:</label>
  <input type="text" name="title" required>

  <label>Company:</label>
  <input type="text" name="company" required>

  <label>Location:</label>
  <input type="text" name="location" required>

  <label>Description:</label>
  <textarea name="description" rows="5" placeholder="Job details, requirements, etc." required></textarea>

  <button type="submit" class="btn">Post Job</button>
</form>
</main>
</body>
</html>
