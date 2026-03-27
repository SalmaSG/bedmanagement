<?php
include("../include/conn.php");
session_start();

if(!isset($_SESSION['admin'])){
    header("location:../admin_login.php");
}


// Fetch patient data
$sql = "SELECT * FROM patients ORDER BY admission_date ASC";
$result = mysqli_query($conn,$sql);

// Fetch counts
$total_beds = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM beds"));
$available_beds = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM beds WHERE status='Available'"));
$occupied_beds = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM beds WHERE status='Occupied'"));
$total_patients = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM patients"));
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Hospital Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../css/dashboard_admin.css">

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">

<h2>Hospital Panel</h2>

<ul>
<li><a href="admin_dashboard.php"><i class="fa fa-home"></i> Dashboard</a></li>
<li><a href="beds.php"><i class="fa fa-bed"></i> Bed Availability</a></li>
<li><a href="view_requests.php">View Requests</a></li>
<li><a href="allocate_bed.php"><i class="fa fa-procedures"></i> Allocate Bed</a></li>
<li><a href="patients.php"><i class="fa fa-user-injured"></i> Patients</a></li>
<li><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
</ul>

</div>

<!-- Main -->
<div class="main">

<div class="header">
<h1>Live Bed Availability & Allocation Dashboard</h1>
</div>

<!-- Cards -->
<div class="cards">

<div class="card">
<i class="fa fa-hospital"></i>
<h3>Total Beds</h3>

<p><?php echo $total_beds; ?></p>
</div>

<div class="card">
<i class="fa fa-check-circle"></i>
<h3>Available Beds</h3>
<p><?php echo $available_beds; ?></p>
</div>

<div class="card">
<i class="fa fa-bed"></i>
<h3>Occupied Beds</h3>
<p><?php echo $occupied_beds; ?></p>
</div>

<div class="card">
<i class="fa fa-user"></i>
<h3>Total Patients</h3>
<p><?php echo $total_patients; ?></p>
</div>

</div>

<!-- Table -->
<h2>Recent Patients</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Disease</th>
<th>Date</th>
<th>Discharge</th>
<th>Action</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['patient_id']; ?></td>
<td><?php echo $row['patient_name']; ?></td>
<td><?php echo $row['age']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['disease']; ?></td>

<td><?php echo $row['admission_date']; ?></td>

<td>

<?php if($row['status'] == "Approved"){ ?>

<a href="discharge.php?id=<?php echo $row['patient_id']; ?>" 
onclick="return confirm('Discharge this patient?')" 
class="discharge">Discharge</a>

<?php } else { ?>

<span style="color:purple;">Not Allowed</span>

<?php } ?>

</td>

<td>

<?php if($row['status'] == "Pending"){ ?>

<a href="approve.php?id=<?php echo $row['patient_id']; ?>" class="approve">Approve</a>

<a href="reject.php?id=<?php echo $row['patient_id']; ?>" class="reject"
onclick="return confirm('Reject this request?')">Reject</a>

<?php } elseif($row['status'] == "Approved"){ ?>

<span style="color:blue;font-weight:bold;">Approved</span>

<?php } else { ?>

<span style="color:red;font-weight:bold;">Rejected</span>

<?php } ?>

</td>
<td>
<?php 
if($row['status']=="Approved"){
    echo "<span style='color:blue;font-weight:bold;'>Approved</span>";
}
elseif($row['status']=="Rejected"){
    echo "<span style='color:red;font-weight:bold;'>Rejected</span>";
}
else{
    echo "<span style='color:purple;font-weight:bold;'>Pending</span>";
}
?>
</td>

</tr>

<?php } ?>

</table>
</body>
</html>