<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'sub_admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Sub Admin Panel</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="dashboard">
    <div class="sidebar">
      <h3>Sub Admin</h3>
      <ul>
        <li><a href="add_user.php" target="content">Add User</a></li>
        <li><a href="view_users.php" target="content">View Users</a></li>
        <li><a href="add_driver.php" target="content">Add Driver</a></li>
        <li><a href="view_drivers.php" target="content">View Drivers</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </div>
    <div class="content">
      <iframe name="content" width="100%" height="100%" frameborder="0"></iframe>
    </div>
  </div>
</body>
</html>
