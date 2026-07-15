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
    <th colspan="2">ACTION</th> 
 </tr>
 <?php
include'connection.php';
@$fname=$_POST['fname'];
@$lname=$_POST['lname'];
@$gender=$_POST['gender'];
@$fname=$_POST['fname'];
if(marks>=70) {
   echo "<script>alert('pass')</script>";
}
$disp="SELECT * FROM candidate_result where `fname` LIKE '%".$fname."%'";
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
 <td><a href="update_post.php?id=<?php echo $row['postid'];?>">Update</a></td>
<td><a class="buuton2"  href="post_delete.php?id=<?php echo $row['postid'];?>">Delete</a></td>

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
   <p>&copy Developed by Niyonkuru</p>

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
   background-color: black;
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
   background-color: forestgreen;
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