<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Briem+Hand:wght@100..900&display=swap" rel="stylesheet">
	<title>home</title>

	<style type="text/css">
	*{
		margin: 0px;
		padding: 0px;
		text-decoration: none;
		font-family: sans-serif;
	}
	.all{
		display:flex;
		padding:15px;
		margin-left: 0px;
		background-color: seagreen;
		width:fit-content;
		width: 100%;
	}
	.menu{
		display: flex;
	margin: 3px;
	color: darkcyan;
	text-align: center;
	padding: 10px;

	}
	body{
/*		background-image: url(4.jpg);*/
		   background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-color: white;

	}
	.menu a:hover{
		color: whitesmoke;
		background-color: black;
		border-radius: 5px;
		text-align: center;
	}

a{
	color: white;
	display: flex;
	padding:0px;
	margin-left: 50%;
}
.content{
	
	  margin: 20px;
    justify-content: center;
}
.heading{
	display: flex;
	justify-content: center;
	font-size: 60px;
	font-family: 'Briem+Hand'sans-serif;
	font-weight: 100px;
	color: white;

}
.images{
	display: flex;
	 justify-content: space-between;
    display: grid;
    grid-template-columns: repeat(3, 1fr); 
    grid-gap: 5px;
    box-shadow: 100%;

}
.img1{
	list-style-image: list;
	width: 300px;
	height: 200px;
	padding: 30px;
	
}
.img1 img{
	box-shadow: 5px 5px 15px;
}

.logo img{
	width: 50px;
	height: 50px;
}
li{
	background-color: green;
}
p{
	color: black;
	padding: 20px;
	font-size: 100%;
}

	</style>


</head>

<body>	
<div class="all">
<div class="logo">
<img src="img/logo.png">	
</div>
<h1>CAFE UTC</h1>
<div class="menu">	
<a href="index.php">HOME</a>
<a href="post_display.php">POST</a>
<a href="candidate_display.php">CANDIDATE</a>
<a href="report.php">REPORT</a>
<a href="logout.php">LOGOUT</a>		
</div>	
</div>

</body>
</html>