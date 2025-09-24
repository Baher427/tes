<?php
// Start the session
session_start();

// If user is already logged in, redirect to dashboard
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: dashboard.php");
    exit;
}

// Include the database connection file
require_once 'db_connection.php';
$message = '';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = '<div class="message error">الرجاء إدخال اسم المستخدم وكلمة المرور.</div>';
    } else {
        // Prepare a select statement
        $sql = "SELECT id, username, password_hash FROM users WHERE username = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $param_username);
            $param_username = $username;
            
            if ($stmt->execute()) {
                $stmt->store_result();
                
                // Check if username exists
                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($id, $username, $hashed_password);
                    if ($stmt->fetch()) {
                        // Verify password
                        if (password_verify($password, $hashed_password)) {
                            // Password is correct, so start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;                            
                            
                            // Redirect user to dashboard page
                            header("location: dashboard.php");
                        } else {
                            // Display an error message if password is not valid
                            $message = '<div class="message error">كلمة المرور التي أدخلتها غير صحيحة.</div>';
                        }
                    }
                } else {
                    // Display an error message if username doesn't exist
                    $message = '<div class="message error">لم يتم العثور على حساب بهذا الاسم.</div>';
                }
            } else {
                echo "حدث خطأ ما. الرجاء المحاولة مرة أخرى في وقت لاحق.";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>مرحباً بعودتك!</h2>
        
        <?php echo $message; ?>
        
        <form action="login.php" method="post">
            <div class="input-group">
                <input type="text" name="username" placeholder="اسم المستخدم" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="كلمة المرور" required>
            </div>
            <button type="submit" class="btn">تسجيل الدخول</button>
        </form>
        <div class="link">
            ليس لديك حساب؟ <a href="register.php">أنشئ حساباً جديداً</a>
        </div>
    </div>
</body>
</html>
