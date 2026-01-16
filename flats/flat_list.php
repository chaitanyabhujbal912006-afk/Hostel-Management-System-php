<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:../login.php");
include("../config.php");

$result = mysqli_query($conn,"SELECT * FROM room");
?>

<!DOCTYPE html>
<html>
<head>
<title>Flat List</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body{background:linear-gradient(#0a0f3f,#1b1f55,#20245e);color:white;}
.card{
 background:rgba(0,0,0,0.75);
 padding:18px;
 border-radius:18px;
 margin-bottom:12px;
 color:white;
 transition:0.3s;
}
.card:hover{
 transform:scale(1.02);
 box-shadow:0 0 20px #6b8cff;
}
</style>

</head>
<body>

<?php include("../sidebar.php"); ?>

<div class="content p-4">
<h2>Flat List</h2>

<?php while($r=mysqli_fetch_assoc($result)){ ?>
<div class="card">
<h4><?php echo $r['room_no']; ?></h4>
<p>Type: <?php echo $r['room_type']; ?></p>
<p>Capacity: <?php echo $r['capacity']; ?> |
Occupied: <?php echo $r['occupied']; ?></p>
</div>
<?php } ?>

</div>
</body>
</html>
