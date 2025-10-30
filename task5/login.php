<?php
require_once "includes/functions.php";
require_once "includes/db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    $query = $conn->prepare("SELECT * FROM users WHERE email=? AND verified=1");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            header("Location: dashboard.php");
            exit();
        } else echo "<script>alert('Invalid password');</script>";
    } else echo "<script>alert('User not found or not verified');</script>";
}
?>
<!DOCTYPE html>
<html>
<head><title>Login - JobQuest</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<h2>Login</h2>
<form method="POST">
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit">Login</button>
</form>
<p>New user? <a href="register.php">Register here</a></p>
</body>
</html>
