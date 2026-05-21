<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['submit_feedback'])) {
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $sql = "INSERT INTO feedbacks(rating, comment)
            VALUES('$rating', '$comment')";

    mysqli_query($conn, $sql);

    $message = "Thank you! Your feedback has been submitted.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Feedback - MindCare</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="top-nav">
  <div class="logo">
    <div class="logo-icon">🧠</div>
    <div>
      <h2>MindCare</h2>
      <p>Your Mind Matters</p>
    </div>
  </div>

  <ul>
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="chatbot.php">Chatbot</a></li>
    <li><a href="mood.php">Mood Tracker</a></li>
    <li><a href="resources.php">Resources</a></li>
    <li><a href="support.php">Support</a></li>
    <li><a href="feedback.php" class="active">Feedback</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</nav>

<section class="page-container">
  <div class="page-title">
    <h1>Feedback</h1>
    <p>Help us improve MindCare by sharing your experience.</p>
  </div>

  <?php if($message != "") { ?>
    <p class="success"><?php echo $message; ?></p>
  <?php } ?>

  <div class="feedback-card">
    <form method="POST">
      <label>How would you rate your experience?</label>

      <select name="rating" required>
        <option value="">Select rating</option>
        <option value="Excellent">Excellent</option>
        <option value="Very Good">Very Good</option>
        <option value="Good">Good</option>
        <option value="Fair">Fair</option>
        <option value="Poor">Poor</option>
      </select>

      <label>Comments or Suggestions</label>
      <textarea name="comment" placeholder="Write your feedback here..." required></textarea>

      <button type="submit" name="submit_feedback" class="btn full">Submit Feedback</button>
    </form>
  </div>
</section>

</body>
</html>