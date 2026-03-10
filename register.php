
<?php
include "config/database.php";
if(isset($_POST['register'])){
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);
$conn->query("INSERT INTO users(name,email,phone,password) VALUES('$name','$email','$phone','$password')");
header("location:login.php");
}
?>
<?php include "templates/header.php"; ?>
<h2>User Registration</h2>
<form method="POST">
<input name="name" placeholder="Name"><br>
<input name="email" placeholder="Email"><br>
<input name="phone" placeholder="Phone"><br>
<input name="password" type="password" placeholder="Password"><br>
<button name="register">Register</button>
</form>
<?php include "templates/footer.php"; ?>
