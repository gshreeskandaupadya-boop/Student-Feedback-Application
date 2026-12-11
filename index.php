<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Feedback Form</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <main class="card">
    <h1>Student Feedback</h1>
    <p class="subtitle">We value your feedback. Please share your thoughts.</p>
    <form id="feedbackForm" action="thankyou.php" method="POST">
      <label for="student">Student Name</label>
      <input type="text" id="student" name="student" placeholder="Enter your name" required>

      <label for="subject">Subject / Course</label>
      <input type="text" id="subject" name="subject" placeholder="Enter subject name" required>

      <label for="rating">Overall Rating</label>
      <select id="rating" name="rating" required>
        <option value="">Choose a rating</option>
        <option>Excellent</option>
        <option>Very Good</option>
        <option>Good</option>
        <option>Average</option>
        <option>Needs Improvement</option>
      </select>

      <label for="comments">Your Feedback</label>
      <textarea id="comments" name="comments" rows="4" placeholder="Write your feedback..." required></textarea>

      <button type="submit">Submit Feedback</button>
    </form>
  </main>
  <script src="script.js"></script>
</body>
</html>
