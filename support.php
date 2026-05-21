<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['send_request'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $concern = $_POST['concern'];
    $preferred_date = $_POST['preferred_date'];

    $sql = "INSERT INTO appointments(fullname, email, concern, preferred_date)
            VALUES('$fullname', '$email', '$concern', '$preferred_date')";

    mysqli_query($conn, $sql);

    $message = "Your appointment request has been submitted successfully.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Support - MindCare</title>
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
    <li><a href="support.php" class="active">Support</a></li>
    <li><a href="feedback.php">Feedback</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</nav>

<section class="page-container">
  <div class="page-title">
    <h1>Need More Support?</h1>
    <p>You can request an appointment with the guidance counselor.</p>
  </div>

  <?php if($message != "") { ?>
    <p class="success"><?php echo $message; ?></p>
  <?php } ?>

  <div class="support-grid">
    <div class="support-card">
      <h3>School Guidance Counselor</h3>
      <p><strong>Name:</strong> Ms. Jane Dela Cruz</p>
      <p><strong>Email:</strong> guidance@school.edu.ph</p>
      <p><strong>Phone:</strong> 0912-345-6789</p>
      <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 4:00 PM</p>
    </div>

    <div class="support-card">
      <h3>Request an Appointment</h3>

      <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <textarea name="concern" placeholder="Briefly describe your concern" required></textarea>
        <input type="date" name="preferred_date" required>

        <button type="submit" name="send_request" class="btn full">Send Request</button>
      </form>
    </div>
  </div>

  <div class="warning">
    <strong>Reminder:</strong> MindCare is not a replacement for professional help.
    If you feel overwhelmed or unsafe, please talk to a trusted adult,
    school counselor, or mental health professional.
  </div>
</section>

</body>
</html>