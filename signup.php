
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
			height: 260px;

		}
		input{
			   padding: 10px;
			   width: 250px;
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-bottom: 8px;
    text-align: center;
    color: black;
    padding: 8px;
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
<center><form method="POST" action="insert_signup.php">
<h1>Sign Up</h1>	
<input type="text"name="Userid"required placeholder=" Enter UserId"><br><br>
	
<input type="text"name="Username"required placeholder=" Enter Username"><br><br>

<input type="Password"name="Password"required placeholder="Enter Password"><br><br>	
<button type="submit">Sign Up</button><br><br>

</form></center>
</body>
</html>