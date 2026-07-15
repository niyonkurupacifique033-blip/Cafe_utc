<?php
include'connection.php';
@$candidateid=$_POST['candidateid'];
@$fname=$_POST['fname'];
@$lname=$_POST['lname'];
@$gender=$_POST['gender'];
@$dob=$_POST['dob'];
@$postid=$_POST['postid'];
@$exam_date=$_POST['exam_date'];
@$phone=$_POST['phone'];
@$marks=$_POST['marks'];
$insert="INSERT INTO `candidate_result` values('$candidateid','$fname','$lname','$gender','$dob','$postid','$exam_date','$phone','$marks')";
$sql=mysqli_query($conn,$insert);
if($sql){
	echo "<script>alert('Candidate Are Inserted!!!')</script>";
	echo"<script>window.location.href='candidate_display.php'</script>";
}
else{
	echo "<script>alert('null value')</script>";
}

?>