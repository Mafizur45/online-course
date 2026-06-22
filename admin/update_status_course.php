
<?php
include "db_Class.php";
$obj = new db_class();
$obj1 = new db_class();
$obj->MySQLi();
$obj1->MySQLi();

	require_once('comon.php');
	session_start(); 
	$un1=$_SESSION['username1'];
	
		if($_SESSION['sid']!=NULL)
		{ $un=$_SESSION['sid']; }

	
	$SQL="select * from m07t_studentinfo where id_student='$un'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
		$id=$row['id_student'];
		$name=$row['name'];
		$stu_email=$row['email'];
		$prog=$row['program'];
		$section=$row['section'];
		$mobile=$row['cell'];
	}

	$SQL="select * from m07t_student_stat where id_student='$un'";
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
	$status=$row['status'];				
	}
	
	$ttl_credit_hr = 0;
	/*$SQL="select a.*,b.course_code ,b.course_name,b.credit_hrs from m07t_courseoffering a 
							JOIN m07t_course AS b ON a.course_code=b.course_code 						
							 WHERE a.id='$id' group by a.sl" ;*/
							 
	$SQL="select b.credit_hrs from m07t_courseoffering a JOIN m07t_course AS b ON a.course_code=b.course_code WHERE a.id_student='$id' AND a.val != '1' group by a.sl" ;
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{ $ttl_credit_hr = $ttl_credit_hr+$row['credit_hrs']; }


	$SQL="select email from m07t_admininfo where program='$prog'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{ $admin_email=$row['email'];
		$rule=$row['rule'];	 }
	
	
	//$SQL1="UPDATE m07t_student_stat SET  `status` =  '2' WHERE  id ='$id'";	
	//$obj->sql($SQL1); // Here I think no need to check the status is whether 1 or not.

	if($status==1)
	{
	$SQL1="UPDATE m07t_student_stat SET  `status` =  '2' WHERE  id_student ='$id'";	
	$obj->sql($SQL1);
	
	require("send_mail_admin.php");
	}
	
	
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Eastern University</title>
</head>

<body>


				Name: <?php echo $name ; ?><br/>
                ID: <?php echo $id ; ?><br/>
                Department: <?php echo $prog ; ?><br />
				Section : <?php echo $section ; ?> <br />
				Email: <?php echo $stu_email ; ?><br/>
                Mobile: <?php echo $mobile ; ?><br/>                
               <hr />
<h3>  Status Update Successfully.Please Close the tab.  </h3>



</body>
</html>