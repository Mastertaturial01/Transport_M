<?php
include 'db.php';

// Fetch all drivers using PDO
$stmt = $conn->query("SELECT * FROM drivers");
$drivers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>All Registered Drivers</h3>
<table border="1" cellpadding="5">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Username</th>
    <th>Action</th>
  </tr>
  <?php foreach ($drivers as $row): ?>
    <tr>
      <td><?= htmlspecialchars($row['id']) ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['username']) ?></td>
      <td><a href="delete_driver.php?id=<?= htmlspecialchars($row['id']) ?>">Delete</a></td>
    </tr>
  <?php endforeach; ?>
</table>
