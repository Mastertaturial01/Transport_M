<?php
include 'db.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM sub_admins WHERE id = $id");
header("Location: view_sub_admins.php");
?>
