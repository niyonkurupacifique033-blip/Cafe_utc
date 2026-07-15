
<?php
include'connection.php';    
@$postid=$_GET['postid'];
@$display="SELECT * FROM post WHERE postid='$postid'";
@$sql=mysqli_query($conn,$display);
$row=mysqli_fetch_array($sql);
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
			height:fit-content;

		}
		input{
			   padding: 10px;
			   width: 500px;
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
<center><form method="POST" action="candidate_insert.php">
<h1>Registor</h1>	
<input type="text"name="candidateid"required placeholder=" Enter CandidateId"><br><br>
	
<input type="text"name="fname"required placeholder=" Enter First Name"><br><br>
<input type="text"name="lname"required placeholder=" Enter Last Name"><br><br>
<input type="text"name="gender"required placeholder=" Enter Gender"><br><br>
<input type="date"name="dob"required placeholder=" Enter DATE"><br><br>
<input type="text"name="postid"required placeholder=" Enter PostId" value="<?php echo $row['postid'];?>" readonly><br><br>
<input type="date"name="exam_date"required placeholder=" Enter Exam DATE"><br><br>
<input type="text"name="phone"required placeholder=" Enter Phone"><br><br>
<input type="text"name="marks"required placeholder=" Enter Marks"><br><br>

	
<button type="submit">Registor</button><br><br>

</form></center>
</body>
</html>