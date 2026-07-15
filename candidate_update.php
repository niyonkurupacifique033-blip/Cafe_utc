<?php
$conn=mysqli_connect ("localhost","root","","cammelia");
if (isset($_POST['update'])) {
$candidateid=$_GET['id'];
$fname=$_POST['fname'];
$lname=$_POST['lname'];
$gender=$_POST['gender'];
$dob=$_POST['dob'];
$postid=$_POST['postid'];
$exam_date=$_POST['exam_date'];
$phone=$_POST['phone'];
$marks=$_POST['marks'];
$updt="UPDATE candidate_result SET fname='$fname',lname='$lname',gender='$gender',dob='$dob',postid='$postid',exam_date='$exam_date',phone='$phone',marks='$marks' WHERE candidateid='$candidateid'";
$sql=mysqli_query($conn,$updt);
if ($sql) {
	echo "<script>alert('data updated')</script>";
	echo "<script>window.location.href='candidate_display.php'</script>";
}
}
?>

<?php
include'connection.php';
$candidateid=$_GET['id'];
$disp="SELECT* FROM candidate_result WHERE candidateid='$candidateid'";
$sql=mysqli_query($conn,$disp);
while ($row=mysqli_fetch_array($sql)) {?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>form</title>
	<style>
		*{
/*			background-color: black;*/
		}
		body{
			background-color: grey;
		}
		form{
			padding: 70px;
			background-color:white;
			width: 32rem;
			margin-top: 230px;
			border-radius: 5px;
			height: 42rem;

		}
		input{
			   padding: 10px;
			   width: 26rem;
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-bottom:0px;
    text-align: center;
    color: black;
    padding: 10px;
    margin-top: 10px;
    border: none;
    outline: none;
    border-bottom: 1px solid black;
    font-family: sans-serif;
    font-size: 16px;
}


h1{
	color: black;
	margin-top: -30px;
	padding: 10px;
}
 a{
	
	text-decoration: none;

}


button{
	background-color: green;
	color: white;
	text-align: center;
	width: 130px;
	height: 50px;
	margin-left: 15px;
	border-radius: 10px;
}
button:hover{
	color: white;
	background-color: skyblue;
	}
	</style>

</head>

<body>
<center><form method="POST">
<h1>Update</h1>	
	
<input type="text"name="candidateid" value="<?php echo $row['candidateid'];?> " readonly><br><br>

<input type="text"name="fname" value="<?php echo $row['fname'];?>"><br><br>
<input type="text"name="lname" value="<?php echo $row['lname'];?>"><br><br>
<input type="text"name="gender" value="<?php echo $row['gender'];?>"><br><br>
<input type="text"name="dob" value="<?php echo $row['dob'];?>"><br><br>
<input type="text"name="postid" value="<?php echo $row['postid'];?>"><br><br>
<input type="text"name="exam_date" value="<?php echo $row['exam_date'];?>"><br><br>
<input type="text"name="phone" value="<?php echo $row['phone'];?>"><br><br>
<input type="text"name="marks" value="<?php echo $row['marks'];?>"><br><br>	
<button type="submit" name="update" value="Update">Update</button><br><br>

</form></center>
</body>
</html>
<?php
}
?>
</div>
</form>
</body>
</html>