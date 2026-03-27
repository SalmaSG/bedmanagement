<?php
session_start();
include("../include/conn.php");

// Optional: check user login
if(!isset($_SESSION['user'])){
    header("location:login.php");
    exit();
}

// Fetch counts
$total_beds = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM beds"));
$available_beds = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM beds WHERE status='Available'"));
$occupied_beds = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM beds WHERE status='Occupied'"));

// Fetch recent patients
$sql = "SELECT * FROM patients ORDER BY admission_date DESC LIMIT 5";
$result = mysqli_query($conn,$sql);

// Fetch user requests
$user_id = $_SESSION['user'];
$requests = mysqli_query($conn, "SELECT * FROM requests WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<link rel="stylesheet" href="../css/dashboard.css">

<style>
.status-pending{color:orange;font-weight:bold;}
.status-approved{color:green;font-weight:bold;}
.status-rejected{color:red;font-weight:bold;}
.btn{
    background:#007bff;
    color:white;
    padding:8px 12px;
    border-radius:5px;
    text-decoration:none;
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
<h2>User Panel</h2>

<ul>
<li><a href="dashboard.php">Dashboard</a></li>
<li><a href="user_search.php">Search Beds</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>
</div>

<!-- Main -->
<div class="main">

<h1>Bed Availability Dashboard</h1>

<!-- Cards -->
<div class="cards">

<div class="card">
<h3>Total Beds</h3>
<p><?php echo $total_beds; ?></p>
</div>

<div class="card">
<h3>Available Beds</h3>
<p><?php echo $available_beds; ?></p>
</div>

<div class="card">
<h3>Occupied Beds</h3>
<p><?php echo $occupied_beds; ?></p>
</div>

</div>

<!-- 🔍 Button -->
<div style="margin:20px;">
<a href="user_search.php" class="btn">Search Beds</a>
</div>

<!-- 📋 Request Status -->
<h2>Your Requests</h2>

<table border="1" cellpadding="10">
<tr>
<th>Request ID</th>
<th>Bed ID</th>
<th>Status</th>
</tr>

<?php while($r = mysqli_fetch_assoc($requests)){ ?>
<tr>
<td><?php echo $r['id']; ?></td>
<td><?php echo $r['bed_id']; ?></td>
<td>
<?php
if($r['status']=="Pending"){
    echo "<span class='status-pending'>Pending</span>";
}
elseif($r['status']=="Approved"){
    echo "<span class='status-approved'>Approved</span>";
}
else{
    echo "<span class='status-rejected'>Rejected</span>";
}
?>
</td>
</tr>
<?php } ?>

</table>

<!-- 📋 Recent Patients -->
<h2>Recent Patients</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Disease</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['patient_id']; ?></td>
<td><?php echo $row['patient_name']; ?></td>
<td><?php echo $row['disease']; ?></td>
<td><?php echo $row['admission_date']; ?></td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>