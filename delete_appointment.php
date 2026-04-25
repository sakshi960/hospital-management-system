<?php
include 'db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM appointments WHERE id='$id'");

header("Location: view_appointments.php");
exit;
?>