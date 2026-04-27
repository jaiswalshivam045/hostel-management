<?php
session_start();
include("../config.php");

/* GET ALL BOOKED ROOMS */
$result = mysqli_query($conn, "SELECT * FROM rooms WHERE status='Booked'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booked Rooms</title>

    <style>
        body {
            font-family: Arial;
            margin:0;
            background:#ffcc00;
        }

        .topbar {
            background:#003580;
            color:white;
            padding:15px;
            display:flex;
            justify-content:space-between;
        }

        .blocks {
            display:flex;
            gap:20px;
            padding:30px;
        }

        .block {
            background:white;
            padding:20px;
            border-radius:10px;
            width:30%;
        }

        .room-grid {
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:15px;
        }

        .room {
            border:1px solid #ccc;
            padding:15px;
            text-align:center;
            border-radius:10px;
        }

        .booked {
            color:red;
            font-weight:bold;
        }

        .btn {
            background:red;
            color:white;
            padding:5px 10px;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }
    </style>
</head>

<body>

<div class="topbar">
    <div>HostelBooking</div>
    <div>
        <?php echo $_SESSION['user_name']; ?>
        <a href="../Backend/logout.php" style="color:white;">Logout</a>
    </div>
</div>

<h2 style="text-align:center;">Booked Rooms</h2>

<div class="blocks">

<!-- BLOCK A -->
<div class="block">
<h3>Block A</h3>
<div class="room-grid">

<?php
mysqli_data_seek($result, 0);
while($row = mysqli_fetch_assoc($result)){
    if($row['room_no'] >= 101 && $row['room_no'] <= 110){
?>
    <div class="room">
        <h4><?php echo $row['room_no']; ?></h4>
        <div class="booked">Booked</div>

        <a href="../Backend/cancel_booking.php?id=<?php echo $row['id']; ?>">
            <button class="btn">Cancel</button>
        </a>
    </div>
<?php } } ?>

</div>
</div>

<!-- BLOCK B -->
<div class="block">
<h3>Block B</h3>
<div class="room-grid">

<?php
mysqli_data_seek($result, 0);
while($row = mysqli_fetch_assoc($result)){
    if($row['room_no'] >= 111 && $row['room_no'] <= 120){
?>
    <div class="room">
        <h4><?php echo $row['room_no']; ?></h4>
        <div class="booked">Booked</div>

        <a href="../Backend/cancel_booking.php?id=<?php echo $row['id']; ?>">
            <button class="btn">Cancel</button>
        </a>
    </div>
<?php } } ?>

</div>
</div>

<!-- BLOCK C -->
<div class="block">
<h3>Block C</h3>
<div class="room-grid">

<?php
mysqli_data_seek($result, 0);
while($row = mysqli_fetch_assoc($result)){
    if($row['room_no'] >= 121 && $row['room_no'] <= 130){
?>
    <div class="room">
        <h4><?php echo $row['room_no']; ?></h4>
        <div class="booked">Booked</div>

        <a href="../Backend/cancel_booking.php?id=<?php echo $row['id']; ?>">
            <button class="btn">Cancel</button>
        </a>
    </div>
<?php } } ?>

</div>
</div>

</div>

</body>
</html>