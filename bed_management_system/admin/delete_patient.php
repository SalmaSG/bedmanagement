<?php
include("../include/conn.php");

$id = $_GET['patient_id'];

mysqli_query($conn,"DELETE FROM patients WHERE patient_id='$id'");

header("location:dashboard.php");
?>