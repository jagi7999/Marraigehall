
<?php
session_start();
include "../config/database.php";

if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];

$res=$conn->query("SELECT * FROM users WHERE email='$email' AND role='admin'");
$admin=$res->fetch_assoc();

if($admin && password_verify($password,$admin['password'])){
$_SESSION['admin']=$admin;
header("location:dashboard.php");
}
}
?>
<h2>Admin Login</h2>
<form method="POST">
<input name="email"><br>
<input type="password" name="password"><br>
<button name="login">Login</button>
</form>
