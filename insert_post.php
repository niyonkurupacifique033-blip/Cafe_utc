<?php


include'connection.php';
if(isset($_POST['ADD'])){
$postid=$_POST['postid'];
$postname=$_POST['postname'];
$insert="INSERT INTO `post`(postid,postname) VALUES('$postid','$postname')";
$sql=mysqli_query($conn,$insert);
if($sql){
	echo "<script>alert('post added')</script>";
	echo"<script>window.location.href='post_display.php'</script>";
}
else{
	echo "<script>alert('null value')</script>";
}
}
?>
