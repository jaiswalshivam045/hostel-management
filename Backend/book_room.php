<?php
session_start();
include("../config.php");

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

mysqli_query($conn,
"UPDATE rooms 
 SET status='Booked', booked_by='$user_id' 
 WHERE id='$id'");

header("Location: ../Frontend/rooms.php");
exit();
?>