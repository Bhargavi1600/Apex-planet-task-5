<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ This version simulates OTP sending (no PHPMailer needed)
if (!isset($_SESSION['otp'])) {
    // Generate a random 6-digit OTP
    $_SESSION['otp'] = rand(100000, 999999);
}

// Get user info from session
$to = $_SESSION['email'] ?? 'user@example.com';
$otp = $_SESSION['otp'];
$subject = "Your JobQuest OTP Code";
$message = "Hello! Your OTP for JobQuest verification is: $otp\n\n(This is a demo — email not actually sent.)";

// ✅ Offline: show OTP directly on screen
echo "
<div style='
    margin: 80px auto;
    width: 420px;
    padding: 25px;
    border: 2px solid #4CAF50;
    border-radius: 10px;
    background: #f9fff9;
    font-family: Poppins, Arial, sans-serif;
    text-align: center;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
'>
    <h2 style='color:#2e7d32;'>✅ OTP Generated Successfully!</h2>
    <p style='font-size:18px;'><strong>Your OTP:</strong> <span style='color:#2e7d32;'>$otp</span></p>
    <p style='color:#555;'>This is an offline demo. Email not sent.</p>
    <a href='/task5/verify_otp.php' style='
        display: inline-block;
        margin-top: 15px;
        padding: 10px 18px;
        background: #4CAF50;
        color: white;
        text-decoration: none;
        font-weight: 600;
        border-radius: 6px;
    '>Go to Verify OTP</a>
</div>
";
?>
