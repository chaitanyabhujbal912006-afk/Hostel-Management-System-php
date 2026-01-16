<?php
session_start();
require_once"config.php";

if(isset($_POST['login'])){
 $user=$_POST['username'];
 $pass=$_POST['password'];

 $q=mysqli_query($conn,"SELECT * FROM admin WHERE username='$user' AND password='$pass'");
 
 if(mysqli_num_rows($q)==1){
  $_SESSION['admin']=$user;
  header("location:index.php");
 }else{
  echo "<script>alert('Invalid Login');</script>";
 }
}
?>
<form method="post">
 <input name="username" placeholder="Username"><br>
 <input name="password" type="password" placeholder="Password"><br>
 <button name="login">Login</button>
</form>
