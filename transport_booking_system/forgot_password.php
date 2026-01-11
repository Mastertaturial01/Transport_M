<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $phone = $_POST["phone"];

    $query = "SELECT * FROM users WHERE username='$username' AND phone='$phone'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $password = $user["password"];
        $message = "Your password is: <strong>$password</strong>";
    } else {
        $error = "No user found with provided details.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Forgot Password - Transport System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="login-container">
    <h2>Forgot Password</h2>
    <?php
      if (isset($error)) echo "<p style='color:red;'>$error</p>";
      if (isset($message)) echo "<p style='color:green;'>$message</p>";
    ?>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required><br>
      <input type="text" name="phone" placeholder="Phone Number" required><br>
      <button type="submit">Recover Password</button>
    </form>
    <p><a href="login.php">Back to Login</a></p>
  </div>
</body>
</html>
