<?php
session_start();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "admin123"){
        $_SESSION['admin'] = $username;
        header("location:admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid Admin Login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<link rel="stylesheet" href="../css/admin_login.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="container">

<h2><i class="fa fa-user-shield"></i> Admin Login</h2>

<?php if(isset($error)){ ?>
    <div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<div class="input-box">
<i class="fa fa-user"></i>
<input type="text" name="username" placeholder="Admin Username" required>
</div>

<div class="input-box">
<i class="fa fa-lock"></i>
<input type="password" name="password" placeholder="Password" required>
</div>

<button type="submit" name="login">Login</button>

</form>

<!-- Optional -->
<div class="switch">
    <p>Not an admin? <a href="login.php">Login as User</a></p>
</div>

</div>

</body>
</html>