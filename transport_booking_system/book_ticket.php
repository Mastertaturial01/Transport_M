<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bus_id = $_POST['bus_id'];
    $seat_number = $_POST['seat'];

    // Check if seat is available (simple check)
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE bus_id = :bus_id AND seat_number = :seat_number");
    $stmt->execute(['bus_id' => $bus_id, 'seat_number' => $seat_number]);
    if ($stmt->rowCount() > 0) {
        echo "❌ Seat already booked!";
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, bus_id, seat_number) VALUES (:user_id, :bus_id, :seat_number)");
        if ($stmt->execute(['user_id' => $user_id, 'bus_id' => $bus_id, 'seat_number' => $seat_number])) {
            echo "✅ Ticket booked successfully!";
        } else {
            echo "❌ Error: " . print_r($stmt->errorInfo(), true);
        }
    }
}

// List available buses
$stmt = $conn->prepare("SELECT buses.id, route, departure, return_time, drivers.name AS driver_name FROM buses LEFT JOIN drivers ON buses.driver_id = drivers.id");
$stmt->execute();
$buses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>Book Ticket</h3>
<form method="POST">
  <label>Select Bus:</label>
  <select name="bus_id" required>
    <option disabled selected>Choose Bus</option>
    <?php foreach ($buses as $bus): ?>
      <option value="<?= $bus['id'] ?>">Route: <?= $bus['route'] ?> | Dep: <?= $bus['departure'] ?> | Ret: <?= $bus['return_time'] ?> | Driver: <?= $bus['driver_name'] ?? 'Unassigned' ?></option>
    <?php endforeach; ?>
  </select><br>
  <label>Seat Number:</label>
  <input type="number" name="seat" min="1" max="50" required><br>  <!-- Assume 50 seats max; add real seat logic later -->
  <button type="submit">Book Ticket</button>
</form>