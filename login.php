<?php
include 'connection.php';   
if (isset($_POST['LOGIN'])) {
    $username=$_POST['username'];
$password=$_POST['password'];
$insert="SELECT*FROM Users WHERE username='$username'AND password='$password'";
$sql=mysqli_query($conn,$insert);
if(mysqli_num_rows($sql)){
    $_SESSION['username']=$username;
    $_SESSION['password']=$password;
	echo "<script>alert('login successfull')</script>";
	echo"<script>window.location.href='index.php'</script>";
}
else {
    echo "<script>alert('login fail')</script>";
}
}
?>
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
<h1>LOGIN</h1>	
	
<input type="text"name="username"required placeholder=" Enter Username"><br><br>

<input type="password"name="password"required placeholder="Enter Password"><br><br>	
<button type="submit" name="LOGIN" value="login">Login</button><br><br>
 Create New Accout<a href="signup.php">Here</a>	<br>
</form></center>
</body>
</html>