<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $route = trim($_POST['route']);
    $departure = $_POST['departure'];
    $return_time = $_POST['return_time'];
    $driver_id = $_POST['driver_id'];

    // Insert new bus using PDO
    $stmt = $conn->prepare("INSERT INTO buses (route, departure, return_time, driver_id)
                            VALUES (:route, :departure, :return_time, :driver_id)");
    $stmt->execute([
        'route' => $route,
        'departure' => $departure,
        'return_time' => $return_time,
        'driver_id' => $driver_id
    ]);

    echo "<p style='color:green;'>Bus added successfully.</p>";
}

// Fetch all drivers using PDO
$stmt = $conn->query("SELECT * FROM drivers");
$drivers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>Add New Bus</h3>
<form method="POST">
  <input type="text" name="route" placeholder="Route e.g. Padhrar → Khanna Pull" required><br>

  <label>Departure Time:</label>
  <input type="time" name="departure" required><br>

  <label>Return Time:</label>
  <input type="time" name="return_time" required><br>

  <label>Assign Driver:</label>
  <select name="driver_id" required>
    <option disabled selected>Choose Driver</option>
    <?php foreach ($drivers as $d): ?>
        <option value="<?= htmlspecialchars($d['id']) ?>"><?= htmlspecialchars($d['name']) ?></option>
    <?php endforeach; ?>
  </select><br>

  <button type="submit">Add Bus</button>
</form>
