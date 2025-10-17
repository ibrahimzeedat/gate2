<?php
include 'db.php';
session_start();

// التحقق من تسجيل دخول الإدمن
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استلام البيانات من النموذج
    $adminEmail = $_POST['adminEmail'];
    $adminPassword = $_POST['adminPassword'];

    // السماح بالدخول لأي بريد إلكتروني وكلمة مرور
    $_SESSION['admin_id'] = 1; // يمكنك وضع أي قيمة هنا
    header("Location: admin_dashboard.php");
    exit; // تأكد من إنهاء التنفيذ بعد التوجيه
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <div class="container">
      <h1>Admin Login</h1>
      <p>Enter your credentials to access the admin dashboard.</p>
    </div>
  </header>
  <main>
    <div class="form-container">
      <form method="POST">
        <label for="adminEmail">Email:</label>
        <input type="email" id="adminEmail" name="adminEmail" required>
        
        <label for="adminPassword">Password:</label>
        <input type="password" id="adminPassword" name="adminPassword" required>
        
        <button type="submit">Login</button>
      </form>
    </div>
  </main>
  <footer>
    <p>&copy; 2024 Student Registration System. All rights reserved.</p>
  </footer>
</body>
</html>
