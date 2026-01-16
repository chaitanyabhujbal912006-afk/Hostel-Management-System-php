<?php
session_start();
if(!isset($_SESSION['admin'])) header("location=../login.php");
include("../config.php");

// ADD EXPENSE
if(isset($_POST['save'])){
  $type = $_POST['type'];
  $amount = $_POST['amount'];
  $date = $_POST['date'];
  $mode = $_POST['mode'];
  $rec = $_POST['recurrence'];
  $comment = $_POST['comment'];

  mysqli_query($conn,"INSERT INTO expenses(expense_type,amount,date,recurrence,payment_mode,comments)
  VALUES('$type','$amount','$date','$rec','$mode','$comment')");

  echo "<script>alert('Expense Added Successfully');</script>";
}

// FETCH DATA
$result = mysqli_query($conn,"SELECT * FROM expenses ORDER BY date DESC");
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(amount) as t FROM expenses"))['t'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Expenses</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>

body{
 background:linear-gradient(#0a0f3f,#1b1f55,#20245e);
 color:white;
}

.card{
 background:rgba(0,0,0,0.75);
 padding:18px;
 border-radius:18px;
 margin-bottom:12px;
 transition:0.3s;
}

.card:hover{
 transform:scale(1.02);
 box-shadow:0 0 20px #6b8cff;
}

.summary{
 background:#5861ff;
 padding:10px;
 border-radius:10px;
 margin-bottom:10px;
}

/* TAB BUTTONS */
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

<h2>Expenses</h2>

<!-- TABS -->
<button class="tab-btn active" onclick="showTab('add')">Add Expense</button>
<button class="tab-btn" onclick="showTab('list')">Expense List</button>

<br><br>

<!-- ADD EXPENSE TAB -->
<div id="addTab">
<div class="card">

<form method="post">

<input class="form-control mb-2" name="type" placeholder="Expense Type (Electricity, Maintenance...)" required>

<input class="form-control mb-2" name="amount" placeholder="Amount" required>

<label>Date</label>
<input type="date" class="form-control mb-2" name="date" required>

<select class="form-control mb-2" name="mode">
 <option>Cash</option>
 <option>Online</option>
 <option>Bank</option>
</select>

<select class="form-control mb-2" name="recurrence">
 <option>One Time</option>
 <option>Monthly</option>
</select>

<textarea class="form-control mb-2" name="comment" placeholder="Comments"></textarea>

<button class="btn btn-primary" name="save">Save</button>

</form>

</div>
</div>

<!-- EXPENSE LIST TAB -->
<div id="listTab" style="display:none;">

<div class="summary">
<h4>Total Expense: ₹<?php echo $total ?? 0; ?></h4>
</div>

<?php while($e=mysqli_fetch_assoc($result)){ ?>

<div class="card">
<h4><?php echo $e['expense_type']; ?></h4>

<p>Amount: ₹<?php echo $e['amount']; ?></p>
<p>Date: <?php echo $e['date']; ?></p>
<p>Mode: <?php echo $e['payment_mode']; ?></p>
<p>Type: <?php echo $e['recurrence']; ?></p>
<p><?php echo $e['comments']; ?></p>

<a href="edit_expense.php?id=<?php echo $e['expense_id']; ?>" 
class="btn btn-info">Edit</a>

</div>

<?php } ?>

</div>

</div>

<script>
// TAB FUNCTION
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
