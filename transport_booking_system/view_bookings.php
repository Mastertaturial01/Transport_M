<?php
include 'db.php';
session_start();
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
  SELECT bookings.id, buses.route, buses.departure, buses.return_time, drivers.name AS driver, bookings.booking_time, bookings.seat_number
  FROM bookings 
  JOIN buses ON bookings.bus_id = buses.id
  JOIN drivers ON buses.driver_id = drivers.id
  WHERE bookings.user_id = :user_id
");
$stmt->execute(['user_id' => $user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>My Bookings</h3>
<table border="1">
  <tr><th>Booking ID</th><th>Route</th><th>Departure</th><th>Return</th><th>Driver</th><th>Seat</th><th>Booked At</th></tr>
  <?php foreach ($bookings as $row): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['route'] ?></td>
      <td><?= $row['departure'] ?></td>
      <td><?= $row['return_time'] ?></td>
      <td><?= $row['driver'] ?></td>
      <td><?= $row['seat_number'] ?></td>
      <td><?= $row['booking_time'] ?></td>
    </tr>
  <?php endforeach; ?>
</table>