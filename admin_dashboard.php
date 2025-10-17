<?php
include 'db.php';

// التحقق من تسجيل دخول المسؤول
session_start();
// هنا تحتاج لإضافة التحقق من تسجيل دخول المسؤول باستخدام الـ session

// إضافة كورس جديد
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['addCourse'])) {
    $course_name = $_POST['course_name'];
    $description = $_POST['description'];

    $sql = "INSERT INTO courses (course_name, description) VALUES ('$course_name', '$description')";
    if ($conn->query($sql) === TRUE) {
        echo "Course added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// حذف كورس
if (isset($_GET['delete_id'])) {
    $course_id = $_GET['delete_id'];

    $sql = "DELETE FROM courses WHERE course_id = $course_id";
    if ($conn->query($sql) === TRUE) {
        echo "Course deleted successfully!";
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
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <div class="container">
      <h1>Admin Dashboard</h1>
      <p>Manage courses here.</p>
    </div>
  </header>
  <main>
    <div class="form-container">
      <h2>Add a New Course</h2>
      <form method="POST">
        <label for="course_name">Course Name:</label>
        <input type="text" id="course_name" name="course_name" required>

        <label for="description">Description:</label>
        <textarea id="description" name="description" rows="4" required></textarea>

        <button type="submit" name="addCourse">Add Course</button>
      </form>
    </div>
    <div class="form-container">
      <h2>All Courses</h2>
      <table>
        <thead>
          <tr>
            <th>Course ID</th>
            <th>Course Name</th>
            <th>Description</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM courses";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  echo "<tr>
                          <td>{$row['course_id']}</td>
                          <td>{$row['course_name']}</td>
                          <td>{$row['description']}</td>
                          <td>
                              <a href='?delete_id={$row['course_id']}'>Delete</a>
                          </td>
                        </tr>";
              }
          } else {
              echo "<tr><td colspan='4'>No courses found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </main>
  <footer>
    <p>&copy; 2024 Student Registration System. All rights reserved.</p>
  </footer>
</body>
</html>
