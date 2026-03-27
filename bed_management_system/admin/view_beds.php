<?php
include("../include/conn.php");

$result = mysqli_query($conn, "SELECT * FROM beds");
?>

<h2>All Beds</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Ward</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['bed_id']; ?></td>
<td><?php echo $row['ward']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>
<a href="delete_bed.php?id=<?php echo $row['bed_id']; ?>">Delete</a>
</td>

</tr>

<?php } ?>

</table>