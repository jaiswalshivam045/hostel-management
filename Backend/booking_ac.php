<?php
session_start();
include '../config.php';

$room_id = $_GET['room_id'];
$user_email = $_SESSION['user'];

// get user id
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE email='$user_email'");
$user = mysqli_fetch_assoc($user_query);
$user_id = $user['id'];

// insert booking
mysqli_query($conn, "INSERT INTO bookings (user_id, room_id) VALUES ($user_id, $room_id)");

// update room status
mysqli_query($conn, "UPDATE rooms SET status='booked' WHERE id=$room_id");

echo "Room booked successfully!";
?>