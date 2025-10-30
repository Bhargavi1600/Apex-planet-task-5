<?php
include '../includes/db.php';

$result = $conn->query("SELECT * FROM jobs");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Jobs - JobQuest</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>Manage Jobs</h1>
    <a href="index.php">⬅ Back to Dashboard</a>
    <table border="1" cellpadding="10" style="margin-top:20px;">
        <tr>
            <th>ID</th><th>Title</th><th>Company</th><th>Location</th><th>Posted By</th><th>Posted On</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['title'] ?></td>
            <td><?= $row['company'] ?></td>
            <td><?= $row['location'] ?></td>
            <td><?= $row['posted_by'] ?></td>
            <td><?= $row['created_at'] ?? '' ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
