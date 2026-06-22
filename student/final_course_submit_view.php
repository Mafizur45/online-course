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
	
	$SQL3="select status from m07t_student_stat where id_student='$un'";    //table name
	$results3 = $obj->sql($SQL3);
	while($row3 = mysqli_fetch_array($results3))
	{
	$status=$row3['status'];
	}
	
	
	

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<script type="text/javascript">
// Popup window code
function newPopup(url) {
	popupWindow = window.open(
		url,'popUpWindow','height=550,width=600,left=300,top=100,resizable=yes,scrollbars=yes,toolbar=yes,menubar=no,location=no,directories=no,status=yes')
}
</script>
</head>

<body>
<h2><?php echo $msg ; ?></h2>

				                Name: <?php echo $name ; ?><br/>
                ID: <?php echo $id ; ?><br/>
                Program: <?php echo $prog ; ?><br />
				Section : <?php echo $section ; ?> <br />

				Email: <?php echo $email ; ?><br/>
                Mobile: <?php echo $mobile ; ?><br/>   
                         
               <hr />
<style type="text/css">
table.bottomBorder { border-collapse:collapse; }
table.bottomBorder td, table.bottomBorder th { border-bottom:1px dotted black;padding:1px;
font-size:14px;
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

.loader {
	position: fixed;
	left: 0px;
	top: 0px;
	width: 100%;
	height: 100%;
	z-index: 999;
	background: url('images/image01.gif') 50% 50% no-repeat rgb(249,249,249);
}
  </style> 


<br/>

    <table width="90%" border="1" class="bottomBorder" align="center" cellpadding="0" cellspacing="0">
        <tr bordercolor="#999999" class="dark">
          <td><strong>SL</strong></td>
          <td><strong>Course Code</strong></td>
          <td><strong>Course Name</strong></td>
          <td><strong>Sec</strong></td>
		  <td><strong><font color="#FF0000">Remove</font></strong></td>
		  <td><strong><font color="#0033CC">Retake Remark</font></strong></td>
		  <td><strong>Retake Action</strong></td>
          <td><strong>Credit Hour
          </div>
          </strong></td>
        </tr>
        <?php
	
//	$SQL="select a.sl,a.id,a.course_code,a.sec,a.retake,a.section,b.course_code ,b.course_name,b.credit_hrs from m07t_courseoffering a ,m07t_course b 
//	where a.id='$id' AND b.course_code=a.course_code GROUP BY b.course_code";    //table name

$SQL="select a.*,b.course_code ,b.course_name,b.credit_hrs from m07t_courseoffering a 
							JOIN m07t_course AS b ON a.course_code=b.course_code 						
							 WHERE a.id_student='$id' AND a.val != '1'" ;
	
		
	//	$SQL="select a.sl,a.id,a.course_code,a.sec,a.retake,a.section from m07t_courseoffering a 
	//	where a.id='$id' " ;//	die($SQL) ;
		
	$sl=1;
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
	
			?>
         <tr>
          <td align="center"><?php echo $sl ; ?></td>
          <td align="center"><?php echo $row['course_code']; ?></td>
          <td><?php  echo  $row['course_name']; ?></td>
          <td><?php echo $row['section']; ?></td>
		  <td>
          
          <?php
		  if($status==1)
		  {
		  if($row['status']=='1' || $row['status']=='3') {
		  ?>
          
          
          <a href="final_course_submit_remove.php?ID=<?php echo $row['sl'] ?>&ID2=<?php echo $row['id'] ?>" title="Delete" onclick="return confirm('Do you really want to Delete...?')">Remove</a>
          
          <?php
		  }
		  }
          ?>
          
          </td>
		  <td>
          <?php $retake=$row['retake'];
		  if($retake==1)
		  {
			echo 'Yes';  
		  }
		  else
		  {
			echo 'No' ;  
		  }
		  
		  ?>
          
          
          </td>
		  <td> <?php
		  if($status==1)
		  {
		  ?>
          
          
          <a href="final_course_submit_retake.php?ID3=<?php echo $row['sl'] ?>&ID4=<?php echo '1' ; ?>" title="Retake Yes" onclick="return confirm('Do you really want to Update your Course retake Option...?')">Yes</a> <!-- | <a href="final_course_submit_retake.php?ID3=<?php // echo $row['sl'] ?>&ID4=<?php // echo '0' ; ?>" title="Retake No" onclick="return confirm('Do you really want to Update your Course retake Option...?')">No</a>-->
          
          <?php
		  }
          ?></td>
          <td><?php  echo $row['credit_hrs'];   $total_credit=$total_credit+$row['credit_hrs'] ;  ?></td>
        </tr>
        <?php 
	
	$sl++;	
	}
	
	?>
    </table>
    <table width="90%" align="center" border="1" class="bottomBorder" cellpadding="0" cellspacing="0">
    <tr>
    <td><div align="Right">Total Credit Hours = <?php echo $total_credit ; ?></div></td>
    </tr>
    </table>

</body>
</html>
