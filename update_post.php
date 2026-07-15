<?php
$conn=mysqli_connect ("localhost","root","","cammelia");
if (isset($_POST['update'])) {
$postid=$_GET['id'];
$postname=$_POST['postname'];
$updt="UPDATE post SET postname='$postname' WHERE postid='$postid'";
$sql=mysqli_query($conn,$updt);
if ($sql) {
	echo "<script>alert('data updated')</script>";
	echo "<script>window.location.href='post_display.php'</script>";
}
}
?>

<?php
include'connection.php';
$postid=$_GET['id'];
$disp="SELECT* FROM post WHERE postid='$postid'";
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
			width: fit-content;
			margin-top: 230px;
			border-radius: 5px;
			height: 250px;

		}
		input{
			   padding: 10px;
			   width: 250px;
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-bottom: 10px;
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
	
<input type="text"name="postid" value="<?php echo $row['postid'];?> " readonly><br><br>

<input type="text"name="postname" value="<?php echo $row['postname'];?>"><br><br>	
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