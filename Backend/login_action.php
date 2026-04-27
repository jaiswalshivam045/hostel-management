<?php
session_start();

/* ✅ FIXED PATH */
include("../config.php");

$email = $_POST['email'];
$password = $_POST['password'];

/* CHECK USER */
$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");

if(mysqli_num_rows($query) > 0){
    
    $row = mysqli_fetch_assoc($query);

    $_SESSION['user_name'] = $row['user_name'];

    /* ✅ FIXED REDIRECT */
    header("Location: http://localhost/Hostel-management/Frontend/dashboard.php");
    exit();

} else {
    echo "Invalid email or password";
}
?>