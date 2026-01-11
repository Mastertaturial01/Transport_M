<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    // Check if username already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);

    if ($stmt->rowCount() > 0) {
        echo "<p style='color:red;'>Username already exists!</p>";
    } else {
        // Insert new user with hashed password
        $stmt = $conn->prepare("INSERT INTO users (name, username, phone, password) 
                                VALUES (:name, :username, :phone, :password)");
        $stmt->execute([
            'name' => $name,
            'username' => $username,
            'phone' => $phone,
            'password' => password_hash($password, PASSWORD_DEFAULT) // hash password
        ]);

        echo "<p style='color:green;'>User added successfully!</p>";
    }
}
?>

<h3>Add New User</h3>
<form method="POST">
  <input type="text" name="name" placeholder="Full Name" required><br>
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="text" name="phone" placeholder="Phone Number" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Add User</button>
</form>
