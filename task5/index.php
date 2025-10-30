<?php
require_once "includes/functions.php";
require_once "includes/db.php";
$result = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>JobQuest - Smart Job Portal</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>
<header>
  <h1>JobQuest</h1>
  <nav>
    <a href="index.php">Home</a>
    <?php if(isLoggedIn()): ?>
      <a href="dashboard.php">Dashboard</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="register.php">Register</a>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>
</header>

<main>
  <h2>Latest Job Openings</h2>
  <div class="jobs">
  <?php while($job = $result->fetch_assoc()): ?>
    <div class="job-card">
      <h3><?= htmlspecialchars($job['title']); ?></h3>
      <p><b>Company:</b> <?= htmlspecialchars($job['company']); ?></p>
      <p><b>Location:</b> <?= htmlspecialchars($job['location']); ?></p>
      <p><?= htmlspecialchars($job['description']); ?></p>
      <?php if(isLoggedIn()): ?>
        <a href="apply_job.php?id=<?= $job['id']; ?>" class="btn">Apply Now</a>
      <?php else: ?>
        <a href="login.php" class="btn">Login to Apply</a>
      <?php endif; ?>
    </div>
  <?php endwhile; ?>
  </div>
</main>
</body>
</html>
