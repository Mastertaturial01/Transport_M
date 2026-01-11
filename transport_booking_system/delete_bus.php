<?php
include 'db.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM buses WHERE id = $id");
header("Location: view_buses.php");
?>
