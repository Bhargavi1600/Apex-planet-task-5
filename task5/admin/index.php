<?php
include '../includes/db.php';
session_start();

// Fetch total users
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];

// Fetch total jobs
$totalJobs = $conn->query("SELECT COUNT(*) AS total FROM jobs")->fetch_assoc()['total'];

// Fetch total applications
$totalApps = $conn->query("SELECT COUNT(*) AS total FROM applications")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - JobQuest</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h1>Admin Dashboard</h1>
    <p><a href="manage_users.php">Manage Users</a> | <a href="manage_jobs.php">Manage Jobs</a></p>

    <div class="chart-container" style="width:60%; margin:auto;">
        <canvas id="myChart"></canvas>
    </div>

    <script>
    const ctx = document.getElementById('myChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Users', 'Jobs', 'Applications'],
            datasets: [{
                label: 'JobQuest Statistics',
                data: [<?= $totalUsers ?>, <?= $totalJobs ?>, <?= $totalApps ?>],
                backgroundColor: ['#007bff', '#28a745', '#ffc107']
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
    </script>
</body>
</html>
