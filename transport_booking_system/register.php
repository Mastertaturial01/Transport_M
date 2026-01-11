 <?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if username exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    if ($stmt->rowCount() > 0) {
        $error = "Username already taken!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, username, phone, password) VALUES (:name, :username, :phone, :password)");
        if ($stmt->execute(['name' => $name, 'username' => $username, 'phone' => $phone, 'password' => $password])) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Error creating account!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register - Transport System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="login-container">
    <h2>User Registration</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
      <input type="text" name="name" placeholder="Full Name" required><br>
      <input type="text" name="username" placeholder="Username" required><br>
      <input type="text" name="phone" placeholder="Phone Number" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit">Register</button>
    </form>
    <p><a href="login.php">Already have an account? Login</a></p>
  </div>
</body>
</html>