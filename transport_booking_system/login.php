 <?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    function safeLogin($conn, $table, $username, $password) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    // Admin
    if ($data = safeLogin($conn, "admins", $username, $password)) {
        $_SESSION['role'] = 'admin';
        $_SESSION['username'] = $username;
        header("Location: admin_panel.php");
        exit();
    }

    // Sub Admin
    if ($data = safeLogin($conn, "sub_admins", $username, $password)) {
        $_SESSION['role'] = 'sub_admin';
        $_SESSION['sub_admin_id'] = $data['id'];
        $_SESSION['username'] = $username;
        header("Location: sub_admin_panel.php");
        exit();
    }

    // Driver
    if ($data = safeLogin($conn, "drivers", $username, $password)) {
        $_SESSION['role'] = 'driver';
        $_SESSION['driver_id'] = $data['id'];
        $_SESSION['username'] = $username;
        header("Location: driver_dashboard.php");
        exit();
    }

    // User
    if ($data = safeLogin($conn, "users", $username, $password)) {
        $_SESSION['role'] = 'user';
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['username'] = $username;
        header("Location: user_panel.php");
        exit();
    }

    $error = "Invalid username or password.";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>  <!-- Removed invalid background attribute; use CSS -->

  <div class="login-container">
    <h2>Login</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit">Login</button><br>
      <div style="margin-top:10px;">
        <a href="register.php">New User? Register</a> |
        <a href="forgot_password.php">Forgot Password?</a>
      </div>
    </form>
    <p style="color:red;"><?= $error ?></p>
  </div>
</body>
</html>