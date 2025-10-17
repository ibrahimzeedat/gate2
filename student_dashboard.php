<?php
session_start();
include 'db.php';

// Check if the student is logged in
if (!isset($_SESSION['student_id'])) {
    echo "Error: You are not logged in.";
    exit;
}

$student_id = $_SESSION['student_id']; // Retrieve student ID from the session
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <div class="container">
      <h1>Student Dashboard</h1>
      <p>Register for courses and view your enrolled courses.</p>
    </div>
  </header>

  <main>
    <div class="form-container">
      <h2>Available Courses</h2>
      <form method="POST">
        <label for="course_id">Choose a Course:</label>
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
    </div>
    <?php


// التحقق من تسجيل دخول الطالب
echo $_SESSION['student_id'];
// تسجيل الطالب في كورس
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enroll'])) {
    $student_id = $_SESSION['student_id']; // استخدم جلسة تسجيل الدخول
    $course_id = $_POST['course_id'];

    $sql = "INSERT INTO student_courses (student_id, course_id) VALUES ('$student_id', '$course_id')";
    if ($conn->query($sql) === TRUE) {
        echo "Enrolled successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// إضافة ملاحظات الفيدباك
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_feedback'])) {
    $student_id = $_SESSION['student_id'];
    $feedback_text = $_POST['feedback_text'];

    $sql = "INSERT INTO feedbacks (student_id, feedback_text) VALUES ('$student_id', '$feedback_text')";
    if ($conn->query($sql) === TRUE) {
        echo "Feedback submitted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

    <div class="form-container">
      <h2>My Courses</h2>
      <table>
        <thead>
          <tr>
            <th>Course ID</th>
            <th>Course Name</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $student_id = $_SESSION['student_id'];

          $sql = "SELECT c.course_id, c.course_name FROM student_courses sc 
                  JOIN courses c ON sc.course_id = c.course_id 
                  WHERE sc.student_id = '$student_id'";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  echo "<tr>
                          <td>{$row['course_id']}</td>
                          <td>{$row['course_name']}</td>
                        </tr>";
              }
          } else {
              echo "<tr><td colspan='2'>You are not enrolled in any courses.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>

    <!-- نموذج ملاحظات الفيدباك -->
    <div class="form-container">
      <h2>Submit Feedback</h2>
      <form method="POST">
        <textarea name="feedback_text" rows="4" cols="50" required placeholder="Enter your feedback here..."></textarea><br>
        <button type="submit" name="submit_feedback">Submit Feedback</button>
      </form>
    </div>
  </main>

  <footer>
    <p>&copy; 2024 Student Registration System. All rights reserved.</p>
  </footer>
</body>
</html>
