<?php
function safe($key) {
    return htmlspecialchars(trim($_POST[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['student'])) {
    header('Location: index.php');
    exit;
}
$student = safe('student');
$subject = safe('subject');
$rating = safe('rating');
$comments = safe('comments');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Feedback Submitted</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="card result">
    <div class="check">✓</div>
    <h1>Thank You!</h1>
    <p class="subtitle">Your feedback has been submitted successfully.</p>
    <h2>Feedback Summary</h2>
    <table>
      <tr><th>Student Name</th><td><?php echo $student; ?></td></tr>
      <tr><th>Subject</th><td><?php echo $subject; ?></td></tr>
      <tr><th>Rating</th><td><?php echo $rating; ?></td></tr>
      <tr><th>Feedback</th><td><?php echo nl2br($comments); ?></td></tr>
    </table>
    <a class="button" href="index.php">Submit Another Feedback</a>
  </main>
</body>
</html>
