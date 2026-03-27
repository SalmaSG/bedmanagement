<?php
session_start();
include("../include/conn.php");

if(!isset($_SESSION['admin'])){
    header("location:../admin_login.php");
    exit();
}

$query = "
SELECT r.*, b.bed_number 
FROM requests r
JOIN beds b ON r.bed_id = b.bed_id
ORDER BY r.id DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Bed Requests</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
    font-family: Arial;
    margin:0;
    background:#f4f6f9;
}

/* Sidebar */
.sidebar{
    width:220px;
    height:100vh;
    background:#1e3c72;
    color:white;
    position:fixed;
}

.sidebar h2{
    text-align:center;
    padding:20px;
}

.sidebar ul{
    list-style:none;
    padding:0;
}

.sidebar ul li{
    padding:15px;
}

.sidebar ul li a{
    color:white;
    text-decoration:none;
}

.sidebar ul li:hover{
    background:#2a5298;
}

/* Main */
.main{
    margin-left:220px;
    padding:20px;
}

/* Header */
.header{
    font-size:24px;
    margin-bottom:20px;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

th, td{
    padding:12px;
    text-align:center;
}

th{
    background:#1e3c72;
    color:white;
}

tr:nth-child(even){
    background:#f2f2f2;
}

tr:hover{
    background:#e6f0ff;
}

/* Status */
.pending{
    color:orange;
    font-weight:bold;
}

.approved{
    color:green;
    font-weight:bold;
}

.rejected{
    color:red;
    font-weight:bold;
}

/* Buttons */
.btn{
    padding:6px 12px;
    border-radius:5px;
    text-decoration:none;
    color:white;
    font-size:14px;
}

.approve{
    background:#28a745;
}

.reject{
    background:#dc3545;
}

.btn:hover{
    opacity:0.8;
}

</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
<h2>Admin Panel</h2>

<ul>
<li><a href="admin_dashboard.php"><i class="fa fa-home"></i> Dashboard</a></li>
<li><a href="view_requests.php"><i class="fa fa-list"></i> Requests</a></li>
<li><a href="../view/beds.php"><i class="fa fa-bed"></i> Beds</a></li>
<li><a href="../view/logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
</ul>
</div>

<!-- Main -->
<div class="main">

<div class="header">
📋 Bed Requests Management
</div>

<table>
<tr>
<th>ID</th>
<th>Bed Number</th>
<th>User ID</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['bed_number']; ?></td>
<td><?php echo $row['user_id']; ?></td>

<td>
<?php
if($row['status']=="Pending"){
    echo "<span class='pending'>Pending</span>";
}
elseif($row['status']=="Approved"){
    echo "<span class='approved'>Approved</span>";
}
else{
    echo "<span class='rejected'>Rejected</span>";
}
?>
</td>

<td>
<?php if($row['status']=="Pending"){ ?>
<a href="approve_request.php?id=<?php echo $row['id']; ?>" class="btn approve">Approve</a>
<a href="reject_request.php?id=<?php echo $row['id']; ?>" class="btn reject"
onclick="return confirm('Reject this request?')">Reject</a>
<?php } else { echo "✔ Done"; } ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>