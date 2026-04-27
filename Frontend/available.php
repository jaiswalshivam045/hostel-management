<?php
session_start();
include("../config.php");

/* GET ONLY AVAILABLE ROOMS */
$result = mysqli_query($conn, "SELECT * FROM rooms WHERE status='Available'");

/* STORE DATA */
$rooms = [];
while($row = mysqli_fetch_assoc($result)) {
    $rooms[] = $row;
}

/* SPLIT INTO BLOCKS */
$blockA = [];
$blockB = [];
$blockC = [];

foreach($rooms as $row){
    $room = (int)$row['room_no'];

    if($room >= 101 && $room <= 110){
        $blockA[] = $row;
    }
    elseif($room >= 111 && $room <= 120){
        $blockB[] = $row;
    }
    elseif($room >= 121 && $room <= 130){
        $blockC[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Available Rooms</title>

<style>
body{
    font-family: Arial;
    margin:0;
    background:#f4f4f4;
}

.topbar{
    background:#003580;
    color:white;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
}

.blocks{
    display:flex;
    gap:30px;
    padding:30px;
    justify-content:center;
}

.block{
    background:#fff;
    padding:20px;
    border-radius:10px;
    width:350px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.room-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

.room{
    border:1px solid #ddd;
    padding:15px;
    border-radius:8px;
    text-align:center;
}

.available{
    color:green;
    font-weight:bold;
}

.btn{
    background:green;
    color:white;
    padding:6px 12px;
    border:none;
    border-radius:5px;
}
</style>

</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
    <div>HostelBooking</div>
    <div>
        <?php echo $_SESSION['user_name']; ?>
        <a href="../Frontend/logout.php" style="color:white;margin-left:10px;">Logout</a>
    </div>
</div>

<h2 style="text-align:center;">Available Rooms</h2>

<div class="blocks">

<!-- BLOCK A -->
<div class="block">
<h3>Block A</h3>
<div class="room-grid">

<?php foreach($blockA as $row){ ?>
<div class="room">
    <h4><?php echo $row['room_no']; ?></h4>
    <p class="available">Available</p>

    <a href="../Backend/book_room.php?id=<?php echo $row['id']; ?>">
        <button class="btn">Book</button>
    </a>
</div>
<?php } ?>

</div>
</div>

<!-- BLOCK B -->
<div class="block">
<h3>Block B</h3>
<div class="room-grid">

<?php foreach($blockB as $row){ ?>
<div class="room">
    <h4><?php echo $row['room_no']; ?></h4>
    <p class="available">Available</p>

    <a href="../Backend/book_room.php?id=<?php echo $row['id']; ?>">
        <button class="btn">Book</button>
    </a>
</div>
<?php } ?>

</div>
</div>

<!-- BLOCK C -->
<div class="block">
<h3>Block C</h3>
<div class="room-grid">

<?php foreach($blockC as $row){ ?>
<div class="room">
    <h4><?php echo $row['room_no']; ?></h4>
    <p class="available">Available</p>

    <a href="../Backend/book_room.php?id=<?php echo $row['id']; ?>">
        <button class="btn">Book</button>
    </a>
</div>
<?php } ?>

</div>
</div>

</div>

</body>
</html>