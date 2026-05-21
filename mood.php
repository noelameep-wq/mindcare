<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if (isset($_POST['save_mood'])) {
    $mood = $_POST['mood'];
    $note = $_POST['note'];

    $sql = "INSERT INTO moods(user_id, mood, note)
            VALUES('$user_id', '$mood', '$note')";

    mysqli_query($conn, $sql);
    $message = "Mood saved successfully.";
}

$moodHistory = mysqli_query($conn, "SELECT * FROM moods WHERE user_id='$user_id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mood Tracker - MindCare</title>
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
    <li><a href="mood.php" class="active">Mood Tracker</a></li>
    <li><a href="resources.php">Resources</a></li>
    <li><a href="support.php">Support</a></li>
    <li><a href="feedback.php">Feedback</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</nav>

<section class="page-container">
  <div class="page-title">
    <h1>Mood Tracker</h1>
    <p>Select your mood and get suggested activities and places.</p>
  </div>

  <?php if($message != "") { ?>
    <p class="success"><?php echo $message; ?></p>
  <?php } ?>

  <form method="POST">
    <input type="hidden" name="mood" id="selectedMood" required>

    <div class="mood-options">
      <button type="button" onclick="selectMood('Happy')">
        <span>😊</span>Happy
      </button>

      <button type="button" onclick="selectMood('Okay')">
        <span>🙂</span>Okay
      </button>

      <button type="button" onclick="selectMood('Sad')">
        <span>😟</span>Sad
      </button>

      <button type="button" onclick="selectMood('Stressed')">
        <span>😣</span>Stressed
      </button>

      <button type="button" onclick="selectMood('Anxious')">
        <span>😰</span>Anxious
      </button>
    </div>

    <div id="suggestionBox" class="suggestion-box">
      <h2>Suggested Activities and Places</h2>
      <p>Please select a mood to see suggestions.</p>
    </div>

    <div class="note-box">
      <label>Write a short note:</label>
      <textarea name="note" placeholder="Example: I feel tired because of school work..."></textarea>
      <button type="submit" name="save_mood" class="btn">Save Mood</button>
    </div>
  </form>

  <div class="history-box">
    <h2>Your Mood History</h2>

    <?php while($row = mysqli_fetch_assoc($moodHistory)) { ?>
      <div class="history-item">
        <strong><?php echo $row['mood']; ?></strong><br>
        <small><?php echo $row['created_at']; ?></small>
        <p><?php echo $row['note']; ?></p>
      </div>
    <?php } ?>
  </div>
</section>

<p class="note">
  MindCare provides basic support only. If you feel overwhelmed or unsafe,
  please talk to a trusted adult, school counselor, or mental health professional.
</p>

<script src="js/mood.js"></script>
</body>
</html>