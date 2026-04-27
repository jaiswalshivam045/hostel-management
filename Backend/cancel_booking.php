<?php
session_start();
include("../config.php");

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

/* ONLY OWNER CAN CANCEL (hidden security) */
mysqli_query($conn,
"UPDATE rooms 
 SET status='Available', booked_by=NULL 
 WHERE id='$id' AND booked_by='$user_id'");

header("Location: ../Frontend/booking.php");
exit();
?>