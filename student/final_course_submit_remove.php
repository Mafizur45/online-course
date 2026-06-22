<?php
include "db_Class.php";
$obj = new db_class();
$obj1 = new db_class();
$obj->mysqli();
$obj1->mysqli();
	require_once('comon.php');
	session_start(); 
	$un=$_SESSION['username'];
	$id=$un;
	
	
	$SQL="select * from m07t_studentinfo where id_student='$un'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
		$id=$row['id_student'];
		$name=$row['name'];
		$email=$row['email'];
		$prog=$row['program'];
		$section=$row['section'];
		$mobile=$row['cell'];
	}
	

	$SQL="select * from m07t_student_stat where id_student='$un'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
	$status=$row['status'];
	}
	
	
	
	
		if($_GET['ID'])
{
	$sll=$_GET['ID'];
	$id_student=$_GET['ID2'];
	
	
	$SQLx="select * from m07t_courseoffering where sl='$sll' AND id_student='$id'";    //table name
	$resultsx = $obj->sql($SQLx);
	while($rowx = mysqli_fetch_array($resultsx))
	{	
		$id1=$rowx['id_student'];
		$course_code1=$rowx['course_code'];	
		$sem1=$rowx['sem'];
		$sec1=$rowx['sec'];
		$retake1=$rowx['retake'];
		$program1=$rowx['program'];
		$section1=$rowx['section'];
		$track_id1=$rowx['track_id'];
		$date1=$rowx['date'];
		$subject_status=$rowx['status'];
		
	}
	
	
	
	if($status='1' )
	{
	
	if($subject_status!='0')
	{
	
	$mdate= date("Y-m-d H:i:s") ;
$SQL1="INSERT INTO `m07t_courseoffering_del` (`sl`, id_student, `course_code`, `sem`, `sec`, `retake`, `program`, `section`, `track_id`, `date`, `del_id`,`status`) VALUES ('', '$id1', '$course_code1', '$sem1', '$sec1', '$retake1', '$program1', '$section1', '$track_id1', '$mdate', '$id1','1')";
$obj->sql($SQL1);
	
	
	$SQL="delete from m07t_courseoffering where sl='$sll' AND id_student='$id'";
	$obj->sql($SQL);	 
	$msg="Delete Successfull";	
	}
	else
	{
		$msg="You can not delete that course because you get D/F!!!";
	}
	}
	
	else
	{
		$msg="ERROR!!!";
	}
}
	
	
	?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body><h2>
<?php echo $msg ; ?>
</h2>
</body>
</html>
