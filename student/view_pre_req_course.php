<?php
include "db_Class.php";
$obj = new db_class();
$obj1 = new db_class();
$obj->mysqli();
$obj1->mysqli();

	require_once('comon.php');
	session_start(); 
	$un=$_SESSION['username'];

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

   <h2>Pre-requisite Courses </h2>
				Name:<?php echo $name ; ?><br/>
                ID: <?php echo $id ; ?><br/>
                Program: <?php echo $prog ; ?><br />				
				Email: <?php echo $email ; ?><br/>
                Mobile: <?php echo $mobile ; ?><br/>                
               <hr />

<br/>

    <table width="95%" border="1" class="bottomBorder" align="center" cellpadding="0" cellspacing="0">
        <tr bordercolor="#999999" class="dark">
          <td><div align="center"><strong>SL</strong></div></td>
          <td><div align="center"><strong>Main Course Code</strong></div></td>
          <td><div align="center"><strong>Pre-requisite Course Code</strong></div></td>
		  <td><div align="center"><strong>Pre-requisite Course Name</strong></div></td>
        </tr>
        <?php
	
//	$SQL="select * from m07t_com_course a where a.id='$id' group by a.course_code";


	$SQL="select a.course_code as course_codea,a.pre_req_code,a.dept,b.course_code,b.course_name from tb_pre_req_course a left join coursetb b on b.course_code=a.pre_req_code 
		order by course_code ASC";    //table name
		
		
			//SELECT a.id,a.course_code,b.course_code ,b.course_name,b.credit_hrs
//FROM m07t_com_course a
//LEFT OUTER JOIN m07t_course b
//ON a.id='$id' AND b.course_code=a.course_code group by a.course_code
			
		
	$sl=1;
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
	
			?>
         <tr>
          <td align="center"><?php echo $sl ; ?></td>
          <td align="center"><?php echo $row['course_codea']; ?></td>
          <td><?php echo $row['pre_req_code']; ?></td> 
		  <td><?php  echo $row['course_name'] ; ?></td>
        </tr>
        <?php 
	
	$sl++;	
	}
	
	?>
    </table>
</body>
</html>
