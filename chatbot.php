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
  <title>Chatbot - MindCare</title>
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
    <li><a href="chatbot.php" class="active">Chatbot</a></li>
    <li><a href="mood.php">Mood Tracker</a></li>
    <li><a href="resources.php">Resources</a></li>
    <li><a href="support.php">Support</a></li>
    <li><a href="feedback.php">Feedback</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</nav>

<section class="page-container">
  <div class="page-title">
    <h1>MindCare Chatbot</h1>
    <p>You can share how you feel. MindCare will give simple supportive replies.</p>
  </div>

  <div class="chat-container">
    <div class="chat-header">
      <div>
        <h3>💬 MindCare Assistant</h3>
        <p>Online</p>
      </div>
    </div>

    <div class="chat-box" id="chatBox">
      <div class="bot-message">
        Hello! I’m MindCare. How are you feeling today?
      </div>
    </div>

    <div class="quick-replies">
      <button onclick="quickMessage('I feel sad')">I feel sad</button>
      <button onclick="quickMessage('I feel stressed')">I feel stressed</button>
      <button onclick="quickMessage('I feel anxious')">I feel anxious</button>
      <button onclick="quickMessage('I need motivation')">I need motivation</button>
    </div>

    <div class="chat-input">
      <input type="text" id="userInput" placeholder="Type your message...">
      <button onclick="sendMessage()">Send</button>
    </div>
  </div>

  <p class="note">
    MindCare provides basic support only. If you feel overwhelmed or unsafe,
    please talk to a trusted adult, school counselor, or mental health professional.
  </p>
</section>

<script src="js/chatbot.js"></script>
</body>
</html>