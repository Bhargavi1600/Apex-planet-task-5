<?php
require_once "includes/auth.php";
require_once "includes/db.php";
require_once "includes/functions.php";

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$apps = $conn->query("SELECT jobs.title, jobs.company, applications.applied_on 
                      FROM applications 
                      JOIN jobs ON jobs.id = applications.job_id 
                      WHERE applications.user_id = $user_id");
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard - JobQuest</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<header>
  <h2>Welcome, <?= htmlspecialchars($user_name); ?> 👋</h2>
  <nav><a href="index.php">Home</a> | <a href="logout.php">Logout</a></nav>
</header>

<main>
  <h3>Your Applications</h3>
  <table border="1" cellpadding="8">
    <tr><th>Job Title</th><th>Company</th><th>Applied On</th></tr>
    <?php while($row = $apps->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['title']); ?></td>
      <td><?= htmlspecialchars($row['company']); ?></td>
      <td><?= htmlspecialchars($row['applied_on']); ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</main>
</body>
</html>
