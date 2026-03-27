<?php
session_start();
include("../include/conn.php");

if(!isset($_SESSION['user'])){
    header("location:login.php");
    exit();
}

$user_id = $_SESSION['user'];
$bed_id = $_GET['id'];

// Insert request
mysqli_query($conn, "INSERT INTO requests (user_id, bed_id, status) 
VALUES ('$user_id', '$bed_id', 'Pending')");

echo "<script>alert('Request Sent Successfully'); window.location='user_search.php';</script>";
?>