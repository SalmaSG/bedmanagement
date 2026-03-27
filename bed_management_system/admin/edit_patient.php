<?php
include("../include/conn.php");

$id = $_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM patients WHERE patient_id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
$name = $_POST['name'];
$age = $_POST['age'];
$disease = $_POST['disease'];

mysqli_query($conn,"UPDATE patients 
SET patient_name='$name', age='$age', disease='$disease'
WHERE patient_id='$id'");

header("location:admin_dashboard.php");
}
?>

<form method="POST">
<input type="text" name="name" value="<?php echo $row['patient_name']; ?>">
<input type="number" name="age" value="<?php echo $row['age']; ?>">
<input type="text" name="disease" value="<?php echo $row['disease']; ?>">

<button name="update">Update</button>
</form>