<?php
include 'db.php';

// Fetch all buses with driver name using PDO
$query = "SELECT buses.*, drivers.name AS driver_name 
          FROM buses 
          LEFT JOIN drivers ON buses.driver_id = drivers.id";

$stmt = $conn->query($query);
$buses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>All Registered Buses</h3>

<table border="1" cellpadding="5">
  <tr>
    <th>ID</th>
    <th>Route</th>
    <th>Departure</th>
    <th>Return</th>
    <th>Driver</th>
    <th>Action</th>
  </tr>

<?php foreach ($buses as $row): ?>
  <tr>
    <td><?= htmlspecialchars($row['id']) ?></td>
    <td><?= htmlspecialchars($row['route']) ?></td>
    <td><?= htmlspecialchars($row['departure']) ?></td>
    <td><?= htmlspecialchars($row['return_time']) ?></td>
    <td><?= htmlspecialchars($row['driver_name']) ?></td>
    <td><a href="delete_bus.php?id=<?= htmlspecialchars($row['id']) ?>">Delete</a></td>
  </tr>
<?php endforeach; ?>
</table>
