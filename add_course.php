<?php
include 'db.php';
session_start();

// تحقق من تسجيل دخول المسؤول
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.php");
    exit();
}

// إضافة كورس جديد
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['addCourse'])) {
    $course_name = $_POST['course_name'];
    $description = $_POST['description'];

    $sql = "INSERT INTO courses (course_name, description) VALUES ('$course_name', '$description')";
    if ($conn->query($sql) === TRUE) {
        echo "Course added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Course</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <h1>Add Course</h1>
  </header>
  <main>
    <form method="POST">
      <label for="course_name">Course Name:</label>
      <input type="text" id="course_name" name="course_name" required>
      
      <label for="description">Description:</label>
      <textarea id="description" name="description" rows="4" required></textarea>
      
      <button type="submit" name="addCourse">Add Course</button>
    </form>
  </main>
  <footer>
    <p>&copy; 2024 Student Registration System. All rights reserved.</p>
  </footer>
</body>
</html>
