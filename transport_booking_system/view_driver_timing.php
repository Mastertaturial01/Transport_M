<?php
include 'db.php';
session_start();
$driver_id = $_SESSION['driver_id'];

$result = mysqli_query($conn, "
  SELECT route, departure, return_time 
  FROM buses 
  WHERE driver_id = $driver_id
");
?>

<h3>Timing Details</h3>
<table border="1">
  <tr><th>Route</th><th>Departure</th><th>Return</th></tr>
  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['route'] ?></td>
      <td><?= $row['departure'] ?></td>
      <td><?= $row['return_time'] ?></td>
    </tr>
  <?php } ?>
</table>
