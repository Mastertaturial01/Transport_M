<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Check if username already exists
    $stmt = $conn->prepare("SELECT * FROM sub_admins WHERE username = :username");
    $stmt->execute(['username' => $username]);

    if ($stmt->rowCount() > 0) {
        echo "<p style='color:red;'>Username already exists!</p>";
    } else {
        // Insert new sub-admin with hashed password
        $stmt = $conn->prepare("INSERT INTO sub_admins (name, username, password) 
                                VALUES (:name, :username, :password)");
        $stmt->execute([
            'name' => $name,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT) // hash password
        ]);

        echo "<p style='color:green;'>Sub Admin added successfully!</p>";
    }
}
?>

<h3>Add Sub Admin</h3>
<form method="POST">
  <input type="text" name="name" placeholder="Name" required><br>
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Add Sub Admin</button>
</form>
