<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../include/conn.php");

if(isset($_POST['allocate']))
{

$patient_name = $_POST['patient_name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$phone = $_POST['phone'];
$disease = $_POST['disease'];
$admission_date = $_POST['admission_date'];
$bed_id = $_POST['bed_id'];
$ward = $_POST['ward'];

// Insert patient
$query = "INSERT INTO patients
(patient_name,age,gender,phone,disease,admission_date,bed_id,ward)
VALUES
('$patient_name','$age','$gender','$phone','$disease','$admission_date','$bed_id','$ward')";

if(mysqli_query($conn,$query)){

    // Update bed status
    mysqli_query($conn, "UPDATE beds SET status='Occupied' WHERE bed_id='$bed_id'");

    echo "<script>alert('Patient Added & Bed Allocated Successfully')</script>";

}else{
    echo "Error: " . mysqli_error($conn);
}

}
?>
<!DOCTYPE html>
<html>
<head>

<title>Allocate Bed</title>

<link rel="stylesheet" href="../css/allocate_bed.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Hospital Panel</h2>

<ul>
<li><a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a></li>
<li><a href="beds.php"><i class="fa fa-bed"></i> Bed Availability</a></li>
<li><a href="allocate_bed.php"><i class="fa fa-procedures"></i> Allocate Bed</a></li>
<li><a href="patients.php"><i class="fa fa-user"></i> Patients</a></li>
<li><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
</ul>

</div>

<div class="main">

<div class="form-box">

<h1>Allocate Bed</h1>

<form method="POST">

<div class="input-box">
<input type="text" name="patient_name" placeholder="Patient Name" required>
</div>

<div class="input-box">
<input type="number" name="age" placeholder="Age" required>
</div>

<div class="input-box">
<select name="gender" required>
<option value="">Select Gender</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
</select>
</div>

<div class="input-box">
<input type="text" name="phone" placeholder="Phone Number" required>
</div>

<div class="input-box">
<input type="text" name="disease" placeholder="Disease">
</div>

<div class="input-box">
<input type="date" name="admission_date" required>
</div>

<div class="input-box">
<input type="text" name="bed_id" placeholder="Bed ID (Example: B101)" required>
</div>

<div class="input-box">
<select name="ward" required>
<option value="">Select Ward</option>
<option value="General">General</option>
<option value="ICU">ICU</option>
<option value="Private">Private</option>
</select>
</div>

<button type="submit" name="allocate">Allocate Bed</button>

</form>

</div>

</div>

</body>
</html>