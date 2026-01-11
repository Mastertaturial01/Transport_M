<?php
include 'db.php';

// Fetch all users using PDO
$stmt = $conn->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>All Registered Users</h3>
<table border="1" cellpadding="5">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Username</th>
    <th>Phone</th>
    <th>Action</th>
  </tr>
  <?php foreach ($users as $row): ?>
    <tr>
      <td><?= htmlspecialchars($row['id']) ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['username']) ?></td>
      <td><?= htmlspecialchars($row['phone']) ?></td>
      <td>
        <a href="delete_user.php?id=<?= htmlspecialchars($row['id']) ?>">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
