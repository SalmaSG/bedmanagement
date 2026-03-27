<!DOCTYPE html>
<html>
<head>

<title>Reports</title>

<link rel="stylesheet" href="../css/reports.css">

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
<li><a href="reports.php"><i class="fa fa-chart-bar"></i> Reports</a></li>
<li><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
</ul>

</div>


<!-- Main Content -->

<div class="main">

<div class="report-box">

<h1>Hospital Reports</h1>

<table>

<tr>
<th>Report ID</th>
<th>Patient Name</th>
<th>Bed ID</th>
<th>Ward</th>
<th>Status</th>
<th>Date</th>
</tr>

<tr>
<td>R101</td>
<td>Rahul</td>
<td>B101</td>
<td>General</td>
<td class="occupied">Occupied</td>
<td>12-03-2026</td>
</tr>

<tr>
<td>R102</td>
<td>Priya</td>
<td>B102</td>
<td>ICU</td>
<td class="occupied">Occupied</td>
<td>12-03-2026</td>
</tr>

<tr>
<td>R103</td>
<td>Amit</td>
<td>B103</td>
<td>Private</td>
<td class="available">Available</td>
<td>12-03-2026</td>
</tr>

</table>

</div>

</div>

</body>
</html>