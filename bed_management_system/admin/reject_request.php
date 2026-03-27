<?php
include("../include/conn.php");

$id = $_GET['id'];

mysqli_query($conn, "UPDATE requests SET status='Rejected' WHERE id='$id'");

header("location:view_requests.php");
exit();
?>