
<?php
session_start();
if(!isset($_SESSION['user'])){
header("location:login.php");
}
?>
<?php include "templates/header.php"; ?>
<h2>Welcome <?php echo $_SESSION['user']['name']; ?></h2>

<a href="book-hall.php">Book Hall</a><br>
<a href="my-bookings.php">My Bookings</a><br>
<a href="logout.php">Logout</a>

<?php include "templates/footer.php"; ?>
