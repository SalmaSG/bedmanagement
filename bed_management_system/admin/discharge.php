<?php
include("../include/conn.php");

// Get patient id
$id = $_GET['patient_id'];

// Get bed_id of that patient
$result = mysqli_query($conn, "SELECT bed_id FROM patients WHERE patient_id='$id'");
$row = mysqli_fetch_assoc($result);

$bed_id = $row['bed_id'];

// 1️⃣ Delete patient
mysqli_query($conn, "DELETE FROM patients WHERE patient_id='$id'");

// 2️⃣ Update bed status → Available
mysqli_query($conn, "UPDATE beds SET status='Available' WHERE bed_id='$bed_id'");

// Redirect back
header("location:admin_dashboard.php");
?>