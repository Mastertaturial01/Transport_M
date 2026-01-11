<?php
include 'db.php';
session_start();

if (!isset($_SESSION['driver_id'])) {
    die("Access denied. Please log in as a driver.");
}

$driver_id = $_SESSION['driver_id'];

// Prepare the statement
$stmt = $conn->prepare("SELECT * FROM buses WHERE driver_id = ? ORDER BY departure ASC");
$stmt->bind_param("i", $driver_id); // "i" = integer
$stmt->execute();
$result = $stmt->get_result();

$buses = [];
while ($row = $result->fetch_assoc()) {
    $buses[] = $row;
}
?>

<h3>My Assigned Buses</h3>

<?php if (empty($buses)): ?>
    <p>No buses assigned to you.</p>
<?php else: ?>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Route</th>
            <th>Departure</th>
            <th>Return</th>
        </tr>
        <?php foreach ($buses as $bus): ?>
        <tr>
            <td><?= htmlspecialchars($bus['id']) ?></td>
            <td><?= htmlspecialchars($bus['route']) ?></td>
            <td><?= htmlspecialchars($bus['departure']) ?></td>
            <td><?= htmlspecialchars($bus['return_time']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
