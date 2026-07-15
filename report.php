

<?php

include'header.php';

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>displaypost</title>
</head>
<body>

  <h2>LIST OF ALL POST</h2>
<table border="1px" cellpadding="0px" cellspacing="0">
 <tr>
    <th>POST ID</th>
    <th>POSTNAME</th>
     
 </tr>
 <?php
include'connection.php';
$disp="SELECT* FROM post";
$sql=mysqli_query($conn,$disp);
while ($row=mysqli_fetch_array($sql)) {?>
<tr>
 <td><?php echo $row['postid'];?></td>
 <td><?php echo $row['postname'];?></td>
</tr>
<?php    
}
 ?> 
 
</table>
</body>
</html>

<style type="text/css">
   

p{

background: seagreen;
width: 100%;
height: 30px;
color: white;
margin-top: 200px;


}

</style>
<style type="text/css">
   *{
      text-align: center;
   }
   

table{
   text-align: center;
   padding: 50px;
   margin-top: 15px;
   width: 80%;
      margin-left: 86px;
}
td{
   padding: 3px;
   text-align: center;

}
th{
   background-color: black;
   color: white;
   font-size: 16px;
   padding: 20px;

}
td a{
   background-color: green;
   color: white;
   text-align: center;
   width: 120px;
   height: 40px;
   margin-left: 10px;
   border-radius: 5px;
   padding: 3px;
   margin: 5px;
}
td a:hover{
   color: white;
   background-color: skyblue;
   }
   a{
      text-align: center;
   }
h2{

   
   color: skyblue;
   text-align: center;
  font-size: 17px;

}
td{
   padding: 2px;
   text-align: center;
}

a .add{
   text-align: center;
}
tr:nth-child(even){
   background-color: dimgray;
}
.buuton2{
   background-color: red;
   text-align: center;
}
.buuton3{
   background-color: blue;
   text-align: center;
}


</style>




<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>displaypost</title>
</head>
<body>
   <h2>LIST OF ALL CANDIDATE RESULT</h2>
   
<table border="1px" cellpadding="0px" cellspacing="0">
 <tr>
    <th>CANDIDATE ID</th>
    <th>FIRST NAME</th>
       <th>LAST NAME</th>
       <th>GENDER</th>
       <th>DATE OF BR</th>
       <th>POST ID</th>
       <th>EXAM DATE</th>
       <th>PHONE</th>
       <th>MARKS</th>
   
 </tr>
 <?php
include'connection.php';
$disp="SELECT* FROM candidate_result";
$sql=mysqli_query($conn,$disp);
while ($row=mysqli_fetch_array($sql)) {?>
<tr>
 <td><?php echo $row['candidateid'];?></td>
 <td><?php echo $row['fname'];?></td>
 <td><?php echo $row['lname'];?></td>
 <td><?php echo $row['gender'];?></td>
 <td><?php echo $row['dob'];?></td>
 <td><?php echo $row['postid'];?></td>
 <td><?php echo $row['exam_date'];?></td>
 <td><?php echo $row['phone'];?></td>
 <td><?php echo $row['marks'];?></td>

 
</tr>
<?php    
}
 ?> 
 
</table>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>footer</title>
</head>
<body>
   <p>&copy Developed by Niyonkuru pacifique</p>

</body>
</html>

<style type="text/css">
   

p{

background: seagreen;
width: 100%;
height: 30px;
color: white;
margin-top: 200px;


}

</style>
<style type="text/css">
   *{
      text-align: center;
   }
   

table{
   text-align: center;
   padding: 50px;
   margin-top: 15px;
   width: 80%;
      margin-left: 86px;
}
tr{
   padding: 10px;
}
td{
   padding: 9px;
   text-align: center;

}
th{
   background-color: seagreen;
   color: white;
   font-size: 16px;
   padding: 20px;
   padding: 10px;
   margin: 20px;

}
td a{
   background-color: green;
   color: white;
   text-align: center;
   width: 120px;
   height: 40px;
   margin-left: 10px;
   border-radius: 5px;
   padding: 3px;
   margin: 5px;
}
td a:hover{
   color: white;
   background-color: skyblue;
   }
   a{
      text-align: center;
   }

td{
   padding: 2px;
   text-align: center;
}

a .add{
   text-align: center;
}
tr:nth-child(even){
   background-color: black;
   color: white;
}
.buuton2{
   background-color: red;
   text-align: center;
}
.buuton3{
   background-color: blue;
   text-align: center;
}


</style>