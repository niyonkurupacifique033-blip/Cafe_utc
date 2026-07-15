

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
   <div class="search">
      
<form action="post_search.php" method="POST">
   <input type="search" name="postname" placeholder="search"><button>search</button>
</form>



   </div>
   <div class="add">
      <a href="form_post.php">ADD+</a>
      
   </div>
   <button><a href="form_post.php">add post</a></button>
<table border="1px" cellpadding="0px" cellspacing="0">
 <tr>
    <th>POST ID</th>
    <th>POSTNAME</th>
    <th colspan="3">ACTION</th> 
 </tr>
 <?php
include'connection.php';
$disp="SELECT* FROM post";
$sql=mysqli_query($conn,$disp);
while ($row=mysqli_fetch_array($sql)) {?>
<tr>
 <td><?php echo $row['postid'];?></td>
 <td><?php echo $row['postname'];?></td>
 <td><a href="update_post.php?id=<?php echo $row['postid'];?>">Update</a></td>
<td><a class="buuton2"  href="post_delete.php?id=<?php echo $row['postid'];?>">Delete</a></td>
<td><a class="buuton3"  href="candidate_registor.php?postid=<?php echo $row['postid'];?>">Registor</a></td>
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
.add{
   background-color: skyblue;
   width: 100px;
  height: 30px;
  margin-left: 105rem;
  padding: 10px;

}
.add a :hover{
   background-color: dimgray;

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
.search input{
   width: 300px;
   border-radius: 3px;
   text-align: center;
   color: black;
   font-size: 20px;
   padding: 12px;
   margin-top: 13px;
   margin: 9px;
   height: 3px;

}
button{
    background-color:blue;
   color: white;
   text-align: center;
   width: 120px;
    height: 27px;
 
   border-radius: 3px;
margin-top: 12px;


}


</style>