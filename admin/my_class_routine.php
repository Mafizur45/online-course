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
		$email=$row['email'];
		$prog=$row['program'];
		$section=$row['section'];
		$mobile=$row['cell'];
	}



?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Eastern University</title>
<style type="text/css">
table.bottomBorder { border-collapse:collapse; }
table.bottomBorder td, table.bottomBorder th { border-bottom:1px dotted black;padding:1px;
font-size:13px;
font-family:"Trebuchet MS", Arial, Helvetica, sans-serif;

}

table.bottomBorder tr, table.bottomBorder tr { border:1px dotted black;padding:1px;


}
.bottomBorder {
	color: #CCF;
}
  .bottomBorder {
	color: #000;
}
  </style> 
</head>

<body>


<h1><?php echo $msg ; ?></h1>

  <h2>Online Course Enrolment: <?php echo $class_semester ; ?> </h2>
				                Name:<?php echo $name ; ?><br/>
                ID: <?php echo $id ; ?><br/>
                Department: <?php echo $prog ; ?><br />
				
				Email: <?php echo $email ; ?><br/>
                Mobile: <?php echo $mobile ; ?><br/>                
               <hr />

<br/>

<br/>

    <table width="90%" border="1" class="bottomBorder" align="center" cellpadding="0" cellspacing="0">
        <tr bordercolor="#999999" class="dark">
          <td><div align="center"><strong>SL</strong></div></td>
          <td><div align="center"><strong>Course Code</strong></div></td>
          <td><strong>Section</strong></td>
          <td><strong>Day</strong></td>
          <td><strong>Time</strong></td>
          <td><strong>Room</strong></td>
	    </tr>
        <?php
	
	$SQL="select a.id_student,a.sec,a.course_code as aa, b.course,b.section,b.room,b.sl,b.time,b.day,b.sec from m07t_courseoffering a, tb_class_routine b where a.id_student='$id' and a.val != '1' and b.course=a.course_code AND b.section=a.section AND b.sec=a.sec order by b.sl ASC";    //table name
	$sl=1;
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
	
			?>
         <tr>
          <td align="center"><?php echo $sl ; ?></td>
          <td align="center"><?php echo $row['aa']; ?></td>
          <td><?php echo $row['section']; ?></td>
          <td><?php echo $row['day']; ?></td>
          <td><?php echo $row['time']; ?></td>
          <td><?php echo $row['room']; ?></td>
	    </tr>
        <?php 
	
	$sl++;	
	}
	
	?>
    </table>
</body>
</html>