<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:../login.php");
include("../config.php");

// Allocate Room
if(isset($_POST['allocate'])){
    $student = $_POST['student'];
    $room = $_POST['room'];

    mysqli_query($conn,"INSERT INTO allocation(student_id,room_id) VALUES('$student','$room')");
    mysqli_query($conn,"UPDATE room SET occupied = occupied + 1 WHERE room_id='$room'");

    echo "<script>alert('Room Allocated Successfully');</script>";
}

// Fetch Data
$students = mysqli_query($conn,"SELECT * FROM student WHERE status='Active'");
$rooms = mysqli_query($conn,"SELECT * FROM room WHERE capacity > occupied");
?>

<!DOCTYPE html>
<html>
<head>
<title>Room Allocation</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body{background:linear-gradient(#0a0f3f,#1b1f55,#20245e);color:white;}
.card{background:rgba(169, 215, 255, 0.75);padding:20px;border-radius:18px;}
.room-box{
 background:rgba(169, 169, 169, 0.7);
 padding:15px;
 border-radius:15px;
 margin-bottom:8px;
 border:1px solid rgba(255,255,255,0.2);
}
.room-box:hover{
 transform:scale(1.02);
 box-shadow:0 0 15px #6b8cff;
}
</style>
</head>

<body>

<?php include("../sidebar.php"); ?>

<div class="content p-4">

<h2>Room Allocation</h2>

<div class="card">

<form method="post">

<label>Select Student</label>
<select class="form-control mb-2" name="student" required>
 <option value="">Select</option>
 <?php while($s=mysqli_fetch_assoc($students)){ ?>
  <option value="<?php echo $s['student_id']; ?>">
   <?php echo $s['first_name']." ".$s['last_name']; ?>
  </option>
 <?php } ?>
</select>

<label>Select Room</label>
<select class="form-control mb-3" name="room" required>
 <option value="">Select</option>
 <?php 
 $r = mysqli_query($conn,"SELECT * FROM room");
 while($room=mysqli_fetch_assoc($r)){ ?>
  <option value="<?php echo $room['room_id']; ?>">
   <?php echo $room['room_no']; ?>
   (Capacity: <?php echo $room['capacity']; ?> -
   Occupied: <?php echo $room['occupied']; ?>)
  </option>
 <?php } ?>
</select>

<button class="btn btn-primary" name="allocate">Allocate Room</button>

</form>
</div>

<br>

<h3>Room Status</h3>

<?php
$list = mysqli_query($conn,"SELECT * FROM room");
while($r=mysqli_fetch_assoc($list)){
?>

<div class="room-box">
<h4><?php echo $r['room_no']; ?></h4>
<p>Type: <?php echo $r['room_type']; ?></p>
<p>Capacity: <?php echo $r['capacity']; ?> |
Occupied: <?php echo $r['occupied']; ?></p>
</div>

<?php } ?>

</div>

</body>
</html>
