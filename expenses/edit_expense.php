<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:../login.php");
include("../config.php");

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM expenses WHERE expense_id=$id"));

if(isset($_POST['update'])){
  $type = $_POST['type'];
  $amount = $_POST['amount'];
  $date = $_POST['date'];
  $mode = $_POST['mode'];
  $rec = $_POST['recurrence'];
  $comment = $_POST['comment'];

  mysqli_query($conn,"UPDATE expenses 
  SET expense_type='$type',
      amount='$amount',
      date='$date',
      recurrence='$rec',
      payment_mode='$mode',
      comments='$comment'
  WHERE expense_id=$id");

  echo "<script>alert('Expense Updated Successfully');window.location='expenses_list.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Expense</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body{background:linear-gradient(#0a0f3f,#1b1f55,#20245e);color:white;}
.card{background:rgba(0,0,0,0.75);padding:20px;border-radius:18px;}
</style>
</head>

<body>

<?php include("../sidebar.php"); ?>

<div class="content p-4">
<h2>Edit Expense</h2>

<div class="card">
<form method="post">

<input class="form-control mb-2" name="type" value="<?php echo $data['expense_type']; ?>" required>

<input class="form-control mb-2" name="amount" value="<?php echo $data['amount']; ?>" required>

<label>Date</label>
<input type="date" class="form-control mb-2" name="date" value="<?php echo $data['date']; ?>" required>

<select class="form-control mb-2" name="mode">
 <option <?php if($data['payment_mode']=="Cash") echo "selected"; ?>>Cash</option>
 <option <?php if($data['payment_mode']=="Online") echo "selected"; ?>>Online</option>
 <option <?php if($data['payment_mode']=="Bank") echo "selected"; ?>>Bank</option>
</select>

<select class="form-control mb-2" name="recurrence">
 <option <?php if($data['recurrence']=="One Time") echo "selected"; ?>>One Time</option>
 <option <?php if($data['recurrence']=="Monthly") echo "selected"; ?>>Monthly</option>
</select>

<textarea class="form-control mb-2" name="comment"><?php echo $data['comments']; ?></textarea>

<button class="btn btn-primary" name="update">Update Expense</button>

</form>
</div>

</div>
</body>
</html>
