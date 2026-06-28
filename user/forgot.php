<?php
session_start();
include('../includes/db.php'); // your db connection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sub'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    // Check if user exists
    $stmt = $con->prepare("SELECT * FROM users WHERE name=? AND email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Generate reset token (simple hash with time)
        $token = bin2hex(random_bytes(32));

        // Save token in DB
        $update = $con->prepare("UPDATE users SET reset_token=? WHERE email=?");
        $update->bind_param("ss", $token, $email);
        $update->execute();

        // For now, show the reset link (in real life, send via email)
        $resetLink = "http://yourdomain.com/reset_password.php?token=$token";

        echo "<h3 style='color:green;'>✅ Reset link generated!</h3>";
        echo "<p>Send this link to the user or open it directly:</p>";
        echo "<a href='$resetLink'>$resetLink</a>";
    } else {
        header("Location: reset.php?error=❌ No user found with that username and email");
        exit();
    }
} else {
    header("Location: reset.php");
    exit();
}
?>
