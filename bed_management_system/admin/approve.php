<?php
session_start();
include("../include/conn.php");

// Show errors (for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['admin'])){
    header("location:../admin_login.php");
    exit();
}

// Check ID
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Update status
    // $query = "UPDATE patients SET status='Approved' WHERE patient_id='$id'";
    mysqli_query($conn, "UPDATE requests SET status='Approved' WHERE bed_id='$id'");
    $result = mysqli_query($conn, $query);

    if($result){
        // Redirect back
        header("location:admin_dashboard.php?msg=approved");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Invalid Request";
}
?>