<?php
include("../include/conn.php");

$sql = "SELECT * FROM patients ORDER BY patient_id ASC"; // ✅ FIXED
$result = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html>
<head>

<title>Patients</title>

<link rel="stylesheet" href="../css/patients.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<!-- Sidebar -->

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

<!-- Main Content -->

<div class="main">

<div class="box">

<h1>Patients List</h1>

<table>

<tr>
<th>ID</th>
<th>Patient Name</th>
<th>Age</th>
<th>Gender</th>
<th>Disease</th>
<th>Admission Date</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['patient_id']; ?></td>
<td><?php echo $row['patient_name']; ?></td>
<td><?php echo $row['age']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['disease']; ?></td>
<td><?php echo $row['admission_date']; ?></td>
</tr>

<?php
}
?>

</table>

</div>

</div>

</body>
</html>