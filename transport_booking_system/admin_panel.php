<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Panel</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="dashboard">
    <div class="sidebar">
      <h3>Admin Panel</h3>
      <ul>
        <li><a href="add_user.php" target="content">Add User</a></li>
        <li><a href="view_users.php" target="content">View Users</a></li>
        <li><a href="add_driver.php" target="content">Add Driver</a></li>
        <li><a href="view_drivers.php" target="content">View Drivers</a></li>
        <li><a href="add_sub_admin.php" target="content">Add Sub Admin</a></li>
        <li><a href="view_sub_admins.php" target="content">View Sub Admins</a></li>
        <li><a href="add_bus.php" target="content">Add Bus</a></li>
        <li><a href="view_buses.php" target="content">View Buses</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </div>
    <div class="content">
      <iframe name="content" width="100%" height="100%" frameborder="0"></iframe>
    </div>
  </div>
</body>
</html>
