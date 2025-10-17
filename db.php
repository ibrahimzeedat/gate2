<?php 
$servername = "localhost";
$username = "root";
$password = ""; // ضع كلمة المرور إذا كانت موجودة
$dbname = "university_db";  // اسم قاعدة البيانات المحدثة التي تم إنشاؤها

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
