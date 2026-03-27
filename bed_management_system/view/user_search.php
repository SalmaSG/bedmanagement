<?php
session_start();
include("../include/conn.php");

// Optional: check user login
if(!isset($_SESSION['user'])){
    header("location:login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Search Bed Availability</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
}

/* Search Box */
.search-box{
    margin:20px;
    display:flex;
    gap:10px;
}

.search-box input, .search-box select{
    padding:8px;
    border:1px solid #ccc;
    border-radius:5px;
}

.search-box button{
    background:#007bff;
    color:white;
    border:none;
    padding:8px 15px;
    border-radius:5px;
}

/* Table */
table{
    width:95%;
    margin:20px;
    border-collapse:collapse;
    background:white;
}

th, td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

th{
    background:#007bff;
    color:white;
}

/* Button */
.request{
    background:green;
    color:white;
    padding:5px 10px;
    border-radius:5px;
    text-decoration:none;
}
</style>

</head>

<body>

<h2 style="margin-left:20px;">Search Bed Availability</h2>

<!-- 🔍 Search + Filter -->
<div class="search-box">
    <input type="text" id="search" placeholder="Search bed number...">

    <select id="bed_type">
        <option value="">All Types</option>
        <option value="ICU Bed">ICU</option>
        <option value="Normal">General</option>
        <option value="Private">Private</option>
        <option value="Maternity">Maternity</option>
    </select>

    <select id="status">
        <option value="">All Status</option>
        <option value="Available">Available</option>
        <option value="Occupied">Occupied</option>
    </select>
</div>

<!-- 📋 Table -->
<table>
<thead>
<tr>
<th>ID</th>
<th>Bed Number</th>
<th>Ward</th>
<th>Type</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody id="table-data">
</tbody>

</table>

<!-- ⚡ AJAX SCRIPT -->
<script>
function loadBeds(){
    let search = document.getElementById("search").value;
    let bed_type = document.getElementById("bed_type").value;
    let status = document.getElementById("status").value;

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "search_beds_user.php", true);
    xhr.setRequestHeader("Content-type","application/x-www-form-urlencoded");

    xhr.onload = function(){
        document.getElementById("table-data").innerHTML = this.responseText;
    };

    xhr.send("search="+search+"&bed_type="+bed_type+"&status="+status);
}

// Events
document.getElementById("search").addEventListener("keyup", loadBeds);
document.getElementById("bed_type").addEventListener("change", loadBeds);
document.getElementById("status").addEventListener("change", loadBeds);

// Load on start
window.onload = loadBeds;
</script>

</body>
</html>