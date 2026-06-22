<?php
include "db_Class.php";
$obj = new db_class();
$obj1 = new db_class();
$obj->MySQLi();
$obj1->MySQLi();

	require_once('comon.php');
	session_start(); 
	$un1=$_SESSION['username1'];
	$id=$un1;
	
	if($_SESSION['sid']!=NULL)
	{ $un=$_SESSION['sid']; }
	
	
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
	
	if($_GET['ID4'])
{
	$sll=$_GET['ID3'];
	$retake_update=$_GET['ID4'];
		
//	if($retake_update==0)
//	{
//	$SQL1="UPDATE `m07t_courseoffering` SET  `retake` =  '0' WHERE  `m07t_courseoffering`.`sl` ='$sll'";	
//	}
	
	if($status==1) {
	if($retake_update==1)
	{
		$SQL1="UPDATE `m07t_courseoffering` SET  `retake` =  '1' WHERE  `m07t_courseoffering`.`sl` ='$sll'";
	}
	//die($SQL1);
	$obj->sql($SQL1);	 
	
	$msg="Update Successfull";	
	}
	
	else
	
	{
	$msg="ERROR!!!";		
	}
	
}
	
	
	?>


<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Eastern University</title>
</head>

<body>

<h2>
Course <?php echo $msg ; ?>
</h2>
</body>
</html>