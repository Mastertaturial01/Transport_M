<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>User Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="dashboard">
    <div class="sidebar">
      <h3>User Panel</h3>
      <ul>
        <li><a href="book_ticket.php" target="content">Book Ticket</a></li>
        <li><a href="view_bookings.php" target="content">My Bookings</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </div>
    <div class="content">
      <iframe name="content" width="100%" height="100%" frameborder="0"></iframe>
    </div>
  </div>
</body>
</html>
