<?php
include'connection.php';
$postid=$_GET['id'];
$sql="DELETE FROM post where postid='$postid'";
$result=mysqli_query($conn,$sql);
if($result){
    echo "<script>alert('are you sure you want to delete data'); window.location='post_display.php'</script>";
}
else{
    echo "not deleted";
}
?>