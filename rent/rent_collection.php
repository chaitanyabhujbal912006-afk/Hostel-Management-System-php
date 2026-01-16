<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:../login.php");
include("../config.php");

// Add rent record
if(isset($_POST['save'])){
    $room = $_POST['room'];
    $month = $_POST['month'];

    mysqli_query($conn,"INSERT INTO rent(room_id,month,status)
    VALUES('$room','$month','Unpaid')");
    
    echo "<script>alert('Rent Record Added');</script>";
}

// Update Status
if(isset($_GET['paid'])){
    $id = $_GET['paid'];
    mysqli_query($conn,"UPDATE rent SET status='Paid' WHERE rent_id=$id");
    echo "<script>alert('Rent Marked Paid');</script>";
}

if(isset($_GET['unpaid'])){
    $id = $_GET['unpaid'];
    mysqli_query($conn,"UPDATE rent SET status='Unpaid' WHERE rent_id=$id");
    echo "<script>alert('Rent Marked Unpaid');</script>";
}

// fetch rooms
$rooms = mysqli_query($conn,"SELECT * FROM room");

// fetch rent list
$list = mysqli_query($conn,"
SELECT rent.*, room.room_no 
FROM rent 
JOIN room ON rent.room_id = room.room_id 
ORDER BY rent.rent_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Rent Collection</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body{
 background:linear-gradient(#0a0f3f,#1b1f55,#20245e);
 color:white;
}

.card{
 background:rgba(142, 219, 217, 0.75);
 padding:18px;
 border-radius:18px;
 margin-bottom:12px;
}

.card:hover{
 transform:scale(1.02);
 box-shadow:0 0 20px #6b8cff;
}

.badge-paid{
 background:#28a745;
 padding:6px 10px;
 border-radius:10px;
}

.badge-unpaid{
 background:#ff4d4d;
 padding:6px 10px;
 border-radius:10px;
}

.tab-btn{
 background:#5861ff;
 border:none;
 padding:8px 15px;
 border-radius:10px;
 margin-right:5px;
 color:white;
}
.tab-btn.active{
 background:#00c3ff;
}
</style>

</head>

<body>

<?php include("../sidebar.php"); ?>

<div class="content p-4">

<h2>Rent Collection</h2>

<!-- Tabs -->
<button class="tab-btn active" onclick="showTab('add')">Add Rent</button>
<button class="tab-btn" onclick="showTab('list')">Rent Status</button>

<br><br>

<!-- ADD RENT -->
<div id="addTab">
<div class="card">

<form method="post">

<label>Select Room</label>
<select class="form-control mb-2" name="room" required>
<option>Select</option>
<?php while($r=mysqli_fetch_assoc($rooms)){ ?>
<option value="<?php echo $r['room_id']; ?>"><?php echo $r['room_no']; ?></option>
<?php } ?>
</select>

<label>Month</label>
<input class="form-control mb-2" name="month" placeholder="Jan 2025" required>

<button class="btn btn-primary" name="save">Save</button>

</form>

</div>
</div>

<!-- LIST TAB -->
<div id="listTab" style="display:none;">

<?php while($r=mysqli_fetch_assoc($list)){ ?>
<div class="card">

<h4>Room: <?php echo $r['room_no']; ?></h4>
<p>Month: <?php echo $r['month']; ?></p>

<?php if($r['status']=="Paid"){ ?>
<span class="badge-paid">Paid</span>
<a class="btn btn-warning btn-sm" href="?unpaid=<?php echo $r['rent_id']; ?>">Mark Unpaid</a>

<?php } else { ?>
<span class="badge-unpaid">Unpaid</span>
<a class="btn btn-success btn-sm" href="?paid=<?php echo $r['rent_id']; ?>">Mark Paid</a>

<?php } ?>

</div>
<?php } ?>

</div>

</div>

<script>
function showTab(tab){
 document.getElementById("addTab").style.display = tab=="add" ? "block" : "none";
 document.getElementById("listTab").style.display = tab=="list" ? "block" : "none";

 let buttons = document.getElementsByClassName("tab-btn");
 for(let b of buttons){ b.classList.remove("active"); }

 if(tab=="add") buttons[0].classList.add("active");
 else buttons[1].classList.add("active");
}
</script>

</body>
</html>
