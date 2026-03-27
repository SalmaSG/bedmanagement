<?php
include("../include/conn.php");

$id = $_GET['id'];

// Get bed_id
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM requests WHERE id='$id'"));
$bed_id = $data['bed_id'];

// Update request
mysqli_query($conn, "UPDATE requests SET status='Approved' WHERE id='$id'");

// Update bed
mysqli_query($conn, "UPDATE beds SET status='Occupied' WHERE bed_id='$bed_id'");

header("location:view_requests.php");
exit();
?>