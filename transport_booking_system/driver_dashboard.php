<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'driver') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Driver Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="dashboard">
    <div class="sidebar">
      <h3>Driver Panel</h3>
      <ul>
        <li><a href="assigned_buses.php" target="content">My Buses</a></li>
        <li><a href="view_driver_timing.php" target="content">Timing Details</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </div>
    <div class="content">
      <iframe name="content" width="100%" height="100%" frameborder="0"></iframe>
    </div>
  </div>
</body>
</html>
