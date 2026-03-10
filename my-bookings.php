
<?php
session_start();
include "config/database.php";
$uid=$_SESSION['user']['id'];
$res=$conn->query("SELECT * FROM bookings WHERE user_id='$uid'");
?>
<?php include "templates/header.php"; ?>
<h2>My Bookings</h2>
<table border="1">
<tr><th>ID</th><th>Event</th><th>Date</th><th>Status</th></tr>
<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['event_name']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>
</table>
<?php include "templates/footer.php"; ?>
