<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>أهلاً بك، <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>!</h2>
        <p>لقد قمت بتسجيل الدخول بنجاح.</p>
        <p>هذه هي لوحة التحكم الخاصة بك.</p>
        <p>
            <a href="logout.php" class="btn" style="text-decoration: none; display: block; background: #e74c3c;">تسجيل الخروج</a>
        </p>
    </div>
</body>
</html>
