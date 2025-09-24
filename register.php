<?php
// Include the database connection file
require_once 'db_connection.php';
$message = '';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize user inputs to prevent XSS
    $username = htmlspecialchars(trim($_POST['username']));
    $phone_number = htmlspecialchars(trim($_POST['phone_number']));
    $student_name_en = htmlspecialchars(trim($_POST['student_name_en']));
    $coach_name_en = htmlspecialchars(trim($_POST['coach_name_en']));
    $coach_number = htmlspecialchars(trim($_POST['coach_number']));
    $password = $_POST['password']; // Get password without sanitizing for hashing

    // Validate inputs
    if (empty($username) || empty($phone_number) || empty($student_name_en) || empty($coach_name_en) || empty($coach_number) || empty($password)) {
        $message = '<div class="message error">الرجاء ملء جميع الحقول.</div>';
    } else {
        // Check if username already exists
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt_check->bind_param("s", $username);
        $stmt_check->execute();
        $stmt_check->store_result();
        
        if ($stmt_check->num_rows > 0) {
            $message = '<div class="message error">اسم المستخدم هذا موجود بالفعل.</div>';
        } else {
            // Hash the password for secure storage
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            
            // WARNING: Storing plain text passwords is a major security risk.
            // This is implemented ONLY because it was requested.
            // In a real-world application, you should NEVER store the plain password.
            $password_plain = $password; 

            // Prepare an SQL statement to prevent SQL injection
            $stmt = $conn->prepare("INSERT INTO users (username, phone_number, student_name_en, coach_name_en, coach_number, password_hash, password_plain) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $username, $phone_number, $student_name_en, $coach_name_en, $coach_number, $password_hash, $password_plain);
            
            // Execute the statement and check for success
            if ($stmt->execute()) {
                $message = '<div class="message success">تم التسجيل بنجاح! يمكنك الآن تسجيل الدخول.</div>';
                // Redirect to login page after a short delay
                header("refresh:3;url=login.php");
            } else {
                $message = '<div class="message error">حدث خطأ. الرجاء المحاولة مرة أخرى.</div>';
            }
            
            // Close statement
            $stmt->close();
        }
        $stmt_check->close();
    }
}
// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>إنشاء حساب جديد</h2>
        
        <?php echo $message; ?>

        <form action="register.php" method="post">
            <div class="input-group">
                <input type="text" name="username" placeholder="اسم المستخدم" required>
            </div>
            <div class="input-group">
                <input type="text" name="phone_number" placeholder="رقم الهاتف" required>
            </div>
            <div class="input-group">
                <input type="text" name="student_name_en" placeholder="اسم الطالب (انجليزي)" required>
            </div>
            <div class="input-group">
                <input type="text" name="coach_name_en" placeholder="اسم المدرب (انجليزي)" required>
            </div>
            <div class="input-group">
                <input type="text" name="coach_number" placeholder="رقم المدرب" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="كلمة المرور" required>
            </div>
            <button type="submit" class="btn">إنشاء حساب</button>
        </form>
        <div class="link">
            لديك حساب بالفعل؟ <a href="login.php">سجل الدخول</a>
        </div>
    </div>
</body>
</html>
