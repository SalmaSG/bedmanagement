<?php
include("../include/conn.php");
session_start();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "admin123"){
        $_SESSION['admin'] = $username;
        header("location:admin_dashboard.php");
    } else {
        echo "<script>alert('Invalid Admin Login')</script>";
    }
}
?>

<form method="POST">
<h2>Admin Login</h2>

<input type="text" name="username" placeholder="Username" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>

<button name="login">Login</button>
</form>