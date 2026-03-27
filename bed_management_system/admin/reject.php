<?php
include("../include/conn.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // mysqli_query($conn, "UPDATE patients SET status='Rejected' WHERE patient_id='$id'");
    mysqli_query($conn, "UPDATE requests SET status='Rejected' WHERE bed_id='$id'");

    header("location:admin_dashboard.php");
}
?>