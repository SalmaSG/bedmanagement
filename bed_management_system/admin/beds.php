<?php
include("../include/conn.php");

$query = "SELECT * FROM beds";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>

<title>Bed Availability</title>

<link rel="stylesheet" href="../css/beds.css">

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

<h1>Bed Availability</h1>

<table>

<tr>
<th>Bed ID</th>
<th>Ward</th>
<th>Status</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['bed_number']; ?></td>
<td><?php echo $row['ward']; ?></td>

<td class="<?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</td>

</tr>

<?php
}
?>

</table>

</div>

</div>

</body>
</html>