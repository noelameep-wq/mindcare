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
  <title>Resources - MindCare</title>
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
    <li><a href="resources.php" class="active">Resources</a></li>
    <li><a href="support.php">Support</a></li>
    <li><a href="feedback.php">Feedback</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</nav>

<section class="page-container">
  <div class="page-title">
    <h1>Mental Health Resources</h1>
    <p>Simple self-care tips and helpful reminders for students.</p>
  </div>

  <div class="resource-grid">
    <div class="resource-card">
      <div class="resource-icon">🌿</div>
      <h3>Stress Management</h3>
      <p>Take short breaks, organize your tasks, and do breathing exercises when you feel stressed.</p>
    </div>

    <div class="resource-card">
      <div class="resource-icon">😴</div>
      <h3>Healthy Sleep</h3>
      <p>Try to sleep on time, avoid using your phone too much before bed, and keep a relaxing routine.</p>
    </div>

    <div class="resource-card">
      <div class="resource-icon">📘</div>
      <h3>Study Balance</h3>
      <p>Use a schedule, avoid cramming, and divide big tasks into smaller steps.</p>
    </div>

    <div class="resource-card">
      <div class="resource-icon">💬</div>
      <h3>Talk to Someone</h3>
      <p>If you feel overwhelmed, talk to a trusted friend, family member, teacher, or guidance counselor.</p>
    </div>

    <div class="resource-card">
      <div class="resource-icon">🧘</div>
      <h3>Relaxation</h3>
      <p>Try stretching, journaling, listening to calm music, or spending time in a quiet place.</p>
    </div>

    <div class="resource-card">
      <div class="resource-icon">💗</div>
      <h3>Self-Care</h3>
      <p>Drink water, eat properly, rest, and give yourself time to recharge.</p>
    </div>
  </div>

  <div class="warning">
    <strong>Reminder:</strong> These resources are for basic support only.
    If you feel overwhelmed or unsafe, please seek help from a trusted adult,
    school counselor, or mental health professional.
  </div>
</section>

</body>
</html>