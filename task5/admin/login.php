<?php
include 'includes/db.php';
session_start();

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $query = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row["password"])) {

            // Save user details in session
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["role"] = $row["role"];
            $_SESSION["name"] = $row["name"];

            // Redirect based on role
            if ($row["role"] == "admin") {
                header("Location: admin/index.php");
                exit;
            } else {
                header("Location: dashboard.php");
                exit;
            }

        } else {
            $msg = "❌ Invalid Password!";
        }
    } else {
        $msg = "❌ No user found with that email!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - JobQuest</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <?php if ($msg != ""): ?>
            <p style="color:red;"><?= $msg ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <label>Email:</label><br>
            <input type="email" name="email" required><br><br>

            <label>Password:</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register</a></p>
    </div>
</body>
</html>
