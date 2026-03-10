
<?php
session_start();
include "config/database.php";

if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];

$res=$conn->query("SELECT * FROM users WHERE email='$email'");
$user=$res->fetch_assoc();

if($user && password_verify($password,$user['password'])){
$_SESSION['user']=$user;
header("location:dashboard.php");
}
}
?>
<?php include "templates/header.php"; ?>
<h2>User Login</h2>
<form method="POST">
<input name="email"><br>
<input type="password" name="password"><br>
<button name="login">Login</button>
</form>
<?php include "templates/footer.php"; ?>
