<?php
session_start();
include('../includes/db.php');

$admin_email="kakarul@gmail.com";
$admin_pass="kaki_rulkaka";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if($email === $admin_email && $password === $admin_pass){
        header("Location: ../admin/admin.html");
    }
    else if ($res->num_rows === 1) {
        $row = $res->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['name'];
            header("Location: ../index.php"); // go to home
            exit();
        } else {
            // Redirect back with error
            header("Location: login.php?error=❌ Invalid password");
            exit();
        }
    } else {
        header("Location: login.php?error=❌ Email not found");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}

?>
