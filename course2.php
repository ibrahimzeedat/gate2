<?php
include 'db.php';
session_start();

// تحقق من تسجيل دخول الطالب
if (!isset($_SESSION['student_id'])) {
    header("Location: student-registration.php");
    exit();
}

// تسجيل الطالب في كورس
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enroll'])) {
    $student_id = $_SESSION['student_id'];
    $course_id = $_POST['course_id'];

    $sql = "INSERT INTO student_courses (student_id, course_id) VALUES ('$student_id', '$course_id')";
    if ($conn->query($sql) === TRUE) {
        echo "Enrolled successfully!";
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
  <title>Register for Courses</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
    
  <header>
    <h1>Register for Courses</h1>
  </header>
  <main>
    <form method="POST">
      <label for="course_id">Select a Course:</label>
      <select id="course_id" name="course_id" required>
        <?php
        $sql = "SELECT * FROM courses";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<option value='{$row['course_id']}'>{$row['course_name']}</option>";
            }
        } else {
            echo "<option value=''>No courses available</option>";
        }
        ?>
      </select>
      <button type="submit" name="enroll">Enroll</button>
    </form>
  </main>
  <footer>
    <p>&copy; 2024 Student Registration System. All rights reserved.</p>
  </footer>
</body>
</html>