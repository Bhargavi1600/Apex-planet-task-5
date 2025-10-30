<?php
require_once "includes/auth.php";
require_once "includes/db.php";

$user_id = $_SESSION['user_id'];
$job_id = intval($_GET['id']);

$check = $conn->query("SELECT * FROM applications WHERE user_id=$user_id AND job_id=$job_id");
if ($check->num_rows > 0) {
    echo "<script>alert('Already applied for this job');window.location='dashboard.php';</script>";
} else {
    $conn->query("INSERT INTO applications (user_id, job_id) VALUES ($user_id, $job_id)");
    echo "<script>alert('Job applied successfully!');window.location='dashboard.php';</script>";
}
?>
