

<!DOCTYPE html>
<html lang="en">
<head>
  <a href="index.html">Back to Home</a>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Available Courses</title>
  <link rel="stylesheet" href="styles.css">
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // تحقق من تسجيل الدخول
      if (!localStorage.getItem('isLoggedIn') || localStorage.getItem('userRole') !== 'student') {
        alert('Please log in as a student to access this page.');
        // window.location.href = 'courses.php';
      }

      document.getElementById('courseSelectionForm').addEventListener('submit', function(event) {
        event.preventDefault();
        const selectedCourses = Array.from(document.getElementById('selectedCourses').selectedOptions)
          .map(option => option.text).join(', ');
        alert('You have selected: ' + selectedCourses);

        // إعادة تعيين الاختيارات
        document.getElementById('selectedCourses').value = '';
      });

      document.getElementById('feedbackForm').addEventListener('submit', function(event) {
        event.preventDefault();
        const feedback = document.getElementById('feedback').value;
        alert('Thank you for your feedback: ' + feedback);

        // إعادة تعيين الحقل
        document.getElementById('feedback').value = '';
      });
    });
  </script>
</head>
<body>
  <header>
    <div class="container">
      <h1>Registered Courses</h1>
      <p>Select the courses you want to enroll in:</p>
    </div>
  </header>
  <main>
    <div class="form-container">
      <h2>Select Courses</h2>
      <form id="courseSelectionForm">
        <label for="selectedCourses">Choose Your Courses:</label>
        <select id="selectedCourses" name="selectedCourses[]" multiple required>
          <option value="web-development">Web Development</option>
          <option value="data-science">Data Science</option>
          <option value="ai">Artificial Intelligence</option>
          <option value="machine-learning">Machine Learning</option>
          <option value="cloud-computing">Cloud Computing</option>
          <option value="cybersecurity">Cybersecurity</option>
        </select>
        <button type="submit">Submit</button>
      </form>
    </div>
    <div class="form-container">
      <h2>Submit Your Feedback</h2>
      <form id="feedbackForm">
        <label for="feedback">Your Feedback:</label>
        <textarea id="feedback" name="feedback" rows="4" placeholder="Write your feedback here..." required></textarea>
        <button type="submit">Submit Feedback</button>
      </form>
    </div>
   
  </main>
  <footer>
    <p>&copy; 2024 Student Registration System. All rights reserved.</p>
  </footer>
</body>
</html>
