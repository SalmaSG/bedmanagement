<?php
session_start();
include("../include/conn.php");

$search = $_POST['search'] ?? '';
$bed_type = $_POST['bed_type'] ?? '';
$status = $_POST['status'] ?? '';

$where = "1";

if($search != ""){
    $where .= " AND bed_number LIKE '%$search%'";
}

if($bed_type != ""){
    $where .= " AND bed_type='$bed_type'";
}

if($status != ""){
    $where .= " AND status='$status'";
}

$query = "SELECT * FROM beds WHERE $where";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['bed_id']; ?></td>
<td><?php echo $row['bed_number']; ?></td>
<td><?php echo $row['ward']; ?></td>
<td><?php echo $row['bed_type']; ?></td>

<!-- Status -->
<td>
<?php 
if($row['status']=="Available"){
    echo "<span style='color:green;font-weight:bold;'>Available</span>";
} else {
    echo "<span style='color:red;font-weight:bold;'>Occupied</span>";
}
?>
</td>

<!-- Action -->
<td>
<?php
// Check if already requested
$check = mysqli_query($conn, 
"SELECT * FROM requests 
WHERE bed_id='".$row['bed_id']."' 
AND user_id='".$_SESSION['user']."'");

if($row['status'] != "Available"){
    echo "<span style='color:gray;'>Not Available</span>";
}
elseif(mysqli_num_rows($check) > 0){
    echo "<span style='color:orange;'>Requested</span>";
}
else{
?>
<a href="request_bed.php?id=<?php echo $row['bed_id']; ?>" class="request">Request</a>
<?php } ?>
</td>

</tr>

<?php } ?>