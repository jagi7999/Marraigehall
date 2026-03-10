
<?php
session_start();
include "config/database.php";

if(isset($_POST['book'])){
$uid=$_SESSION['user']['id'];
$event=$_POST['event'];
$date=$_POST['date'];
$guests=$_POST['guests'];

$conn->query("INSERT INTO bookings(user_id,event_name,event_date,guests)
VALUES('$uid','$event','$date','$guests')");

$msg="Booking submitted";
}
?>
<?php include "templates/header.php"; ?>
<h2>Book Community Hall</h2>

<?php if(isset($msg)) echo $msg; ?>

<form method="POST">
Event Name<br>
<input name="event"><br>

Event Date<br>
<input type="date" name="date"><br>

Guests<br>
<input type="number" name="guests"><br>

<h3>Facilities</h3>

<label><input type="checkbox">Dinner Hall</label><br>
<label><input type="checkbox">Guest Rooms</label><br>
<label><input type="checkbox">Kitchen</label><br>
<label><input type="checkbox">Generator</label><br>
<label><input type="checkbox">Parking</label><br>

<button name="book">Submit Booking</button>
</form>

<?php include "templates/footer.php"; ?>
