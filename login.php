<?php
session_start();
include 'config/db.php';

$message = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];

            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login - MindCare</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="auth-container">
  <div class="auth-box">
    <h2>Welcome Back</h2>
    <p>Login to continue using MindCare.</p>

    <?php if($message != "") { ?>
      <p class="error"><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST">
      <input type="email" name="email" placeholder="Email Address" required>

      <div class="password-box">
        <input type="password" name="password" id="loginPassword" placeholder="Password" required>
        <button type="button" class="eye-btn" onclick="showHidePassword('loginPassword', this)">👁</button>
      </div>

      <button type="submit" name="login" class="btn full">Login</button>
    </form>

    <p class="auth-link">No account yet? <a href="register.php">Register</a></p>
  </div>
</div>

<script>
function showHidePassword(inputId, button) {
  var input = document.getElementById(inputId);

  if (input.type === "password") {
    input.type = "text";
    button.innerHTML = "🙈";
  } else {
    input.type = "password";
    button.innerHTML = "👁";
  }
}
</script>

</body>
</html>