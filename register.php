<?php
include 'config/db.php';

$message = "";

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $message = "Email already registered.";
    } else {
        $sql = "INSERT INTO users(fullname, email, password)
                VALUES('$fullname', '$email', '$password')";
        mysqli_query($conn, $sql);
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register - MindCare</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="auth-container">
  <div class="auth-box">
    <h2>Create Account</h2>
    <p>Join MindCare and start your wellness journey.</p>

    <?php if($message != "") { ?>
      <p class="error"><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST">
      <input type="text" name="fullname" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>

      <div class="password-box">
        <input type="password" name="password" id="registerPassword" placeholder="Password" required>
        <button type="button" class="eye-btn" onclick="showHidePassword('registerPassword', this)">👁</button>
      </div>

      <button type="submit" name="register" class="btn full">Register</button>
    </form>

    <p class="auth-link">Already have an account? <a href="login.php">Login</a></p>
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