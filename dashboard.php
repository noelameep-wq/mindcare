<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - MindCare</title>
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
    <li><a href="dashboard.php" class="active">Dashboard</a></li>
    <li><a href="chatbot.php">Chatbot</a></li>
    <li><a href="mood.php">Mood Tracker</a></li>
    <li><a href="resources.php">Resources</a></li>
    <li><a href="support.php">Support</a></li>
    <li><a href="feedback.php">Feedback</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</nav>

<section class="dashboard-page">
  <h1>Welcome, <?php echo $_SESSION['fullname']; ?> 💜</h1>
  <p>How are you feeling today? Choose a feature below.</p>

  <div class="dashboard-grid">
    <a href="chatbot.php" class="dash-card">
      <div class="dash-icon">💬</div>
      <h3>Chatbot</h3>
      <p>Talk with MindCare chatbot.</p>
    </a>

    <a href="mood.php" class="dash-card">
      <div class="dash-icon">🙂</div>
      <h3>Mood Tracker</h3>
      <p>Track your emotions and get suggestions.</p>
    </a>

    <a href="resources.php" class="dash-card">
      <div class="dash-icon">📘</div>
      <h3>Resources</h3>
      <p>Read self-care and wellness tips.</p>
    </a>

    <a href="support.php" class="dash-card">
      <div class="dash-icon">💗</div>
      <h3>Support</h3>
      <p>Request help from a counselor.</p>
    </a>
  </div>
</section>

</body>
</html>