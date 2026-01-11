<?php
include 'db.php';

// Fetch all sub admins using PDO
$stmt = $conn->query("SELECT * FROM sub_admins");
$sub_admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>All Sub Admins</h3>
<table border="1" cellpadding="5">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Username</th>
    <th>Action</th>
  </tr>
  <?php foreach ($sub_admins as $row): ?>
    <tr>
      <td><?= htmlspecialchars($row['id']) ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['username']) ?></td>
      <td>
        <a href="delete_sub_admin.php?id=<?= htmlspecialchars($row['id']) ?>">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
