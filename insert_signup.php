<?php
include'connection.php';

	$Userid=$_POST['Userid'];
$Username=$_POST['Username'];
$Password=$_POST['Password'];
$insert="INSERT INTO `Users` VALUES('null','$Username','$Password')";
$sql=mysqli_query($conn,$insert);
if($sql){
	echo "<script>alert('already you have an account')</script>";
	echo"<script>window.location.href='login.php'</script>";
}
else{
	echo "<script>alert('null value')</script>";
}

?>