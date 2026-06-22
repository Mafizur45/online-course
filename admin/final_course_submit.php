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
	
	include("common_login_check.php"); 
	



	$SQL3="select a.status,b.status as ofstatus from m07t_student_stat a,m07t_result b where  a.id_student='$un' and b.id_student='$un'";    //table name
	$results3 = $obj->sql($SQL3);
	while($row3 = mysqli_fetch_array($results3))
	{
	$status=$row3['status'];
	$offer_status=$row3['ofstatus'];
	}


	
/*	$SQL4="select status from m07t_result where id='$id'";    //table name
	$results4 = $obj->sql($SQL4);
	while($row4 = mysqli_fetch_array($results4))
	{
	$offer_status=$row4['status'];
	}
*/	
	
	
	if($offer_status=='')
	{
		$offer_status='Good' ;
	}
	
	
		
$SQL5="select status_result,remark,limit_credit,only_d_f from tb_course_offer_credit_limit where dept='$prog' AND status_result='$offer_status'";    //table name


//die($SQL5) ;
	$results5 = $obj->sql($SQL5);
	while($row5 = mysqli_fetch_array($results5))
	{
	$total_can_take=$row5['limit_credit'];
	$only_d_f=$row5['only_d_f'];
	$offer_status_msg=$row5['remark'];
	}
	
/*	
	if($offer_status=='Probation')
	{
	$offer_status_msg="You can not take more then 10.5 Credit (Take Only D and F grade course)" ;
	$total_can_take='10.5' ;
	}
	if($offer_status=='Dismiss')
	{
	$offer_status_msg="You can not take more then 8.5 Credit (Take Only D and F grade course)" ;
	$total_can_take='8.5' ;
	}
	if($offer_status=='Suspension')
	{
	$offer_status_msg="You can not take more then 8.5 Credit (Take Only D and F grade course)" ;
	$total_can_take='8.5' ;
	}
	if($offer_status=='Good')
	{
	$offer_status_msg="You can not take more then 17 Credit" ;
	$total_can_take='17' ;
	}
	if($offer_status==NULL)
	{
	$offer_status_msg="You can not take more then 10.5 Credit" ;
	$total_can_take='10.5' ;
	}
	if($offer_status=="Excellent")
	{
	$offer_status_msg="You can not take more then 17 Credit" ;
	$total_can_take='17' ;
	}
	*/
//die($total_can_take);



$taken_credit_hrs=0;

/*$SQL6="select b.credit_hrs from m07t_courseoffering a ,m07t_course b 
		where a.id='$id' AND a.val != '1' AND b.course_code=a.course_code group by b.course_code";*/

/*$SQL6="select b.credit_hrs from m07t_courseoffering a ,m07t_course b 
		where a.id='$id' AND a.val != '1' AND b.course_code=a.course_code group by b.course_code";*/


/*$SQL6 = "select b.credit_hrs from m07t_courseoffering a
 LEFT JOIN (SELECT course_code, credit_hrs FROM m07t_course GROUP BY course_code) b ON b.course_code=a.course_code where a.id='$id' AND a.val != '1'";*/
	
	$SQL6 = "select b.credit_hrs,b.program from m07t_courseoffering a
	 LEFT JOIN m07t_course b ON b.course_code=a.course_code where a.id_student='$id' AND a.val != '1' AND b.program='$prog'";

$results6 = $obj->sql($SQL6);
while($row6 = mysqli_fetch_array($results6))
{
$taken_credit_hrs=trim($taken_credit_hrs)+$row6['credit_hrs'];
}
if (isset($_POST['Submit']))
 {
//error_reporting(0);	
$course_id=$_POST['course_id'];
$course_id=mysqli_real_escape_string($course_id);


// group course list
//	$SQL3="select a.course_group from m07t_student_stat a,m07t_result b where  a.id='$un' and b.id='$un'";  
//	$results3 = $obj->sql($SQL3);
//	while($row3 = mysqli_fetch_array($results3))
//	{
//	$status=$row3['status'];
//	$offer_status=$row3['ofstatus'];
//	}
//


$SQL3="select id_student from m07t_courseoffering_del where id_student='$id' and course_code='$course_id'  and del_id='$un1'";    //table name
    $result=$obj->sql($SQL3);
    $count=mysqli_num_rows($result);
    


$SQL3="select credit_hrs from m07t_course where course_code='$course_id'";    //table name
$results3 = $obj->sql($SQL3);
while($row3 = mysqli_fetch_array($results3))
	{
	$new_credit_hrs=$row3['credit_hrs'];			
	}
	
	
		
	$final_credit_hour=$taken_credit_hrs+$new_credit_hrs ;
	$section=$_POST['section'];
    $section=mysqli_real_escape_string($section);
	
	$shift=$_POST['shift'];
    $shift=mysqli_real_escape_string($shift);
	
	$program=$_POST['program'];
    $program=mysqli_real_escape_string($program);
	echo 'total can take-' ;
	echo $total_can_take ;
	
	echo '</br>' ;
	echo 'final credit=';
	echo $final_credit_hour ;
	$retake=$_POST['retake'];
    $conflect=mysqli_real_escape_string($conflect);		
	if($final_credit_hour > $total_can_take)
	{
		die($offer_status_msg) ;
	}
	else
	{
		
if($count==0)		
		{
$mdate= date("d-m-Y") ;
$SQL="INSERT INTO `m07t_courseoffering` (`sl`, `id_student`, `course_code`, `sem`, `sec`, `retake`, `program`, `section`,`track_id`, `date`) VALUES ('', '$id', '$course_id', '$class_semester', '$shift', '$retake', '$program', '$section','$un1', '$mdate')";
$obj->sql($SQL);
$msg="Data saved Successfully.Please close this tab and offer new course." ;
		}
		else
		{
			$msg="You Can not add that course because you already delete it.Please Contact With Admin." ;
		}
	}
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
                Department: <?php echo $prog ; ?><br />
				Section : <?php echo $section ; ?> <br />

				Email: <?php echo $email ; ?><br/>
                Mobile: <?php echo $mobile ; ?><br/>    
               <strong> You can take total</strong> = <?php echo $total_can_take ; ?> Credit
            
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
	
	/*$SQL="select a.sl,a.id,a.course_code,a.sec,a.retake,a.section,b.course_code ,b.course_name,b.credit_hrs from m07t_courseoffering a ,m07t_course b 
	where a.id='$id' AND a.val != '1' AND b.course_code=a.course_code GROUP BY b.course_code";*/
	
	$SQL = "select a.sl,a.id_student,a.course_code,a.sec,a.retake,a.section,b.course_code ,b.course_name,b.credit_hrs from m07t_courseoffering a
	 LEFT JOIN (SELECT course_code, course_name, credit_hrs FROM m07t_course) b ON b.course_code=a.course_code where a.id_student='$id' AND a.val != '1'";
	
	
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
		  ?>
          
          
          <a href="final_course_submit_remove.php?ID=<?php echo $row['sl'] ?>&ID2=<?php echo $row['id'] ?>" title="Delete" onclick="return confirm('Do you really want to Delete...')">Remove</a>
          
          <?php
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
          
          
          <a href="final_course_submit_retake.php?ID3=<?php echo $row['sl'] ?>&ID4=<?php echo '1' ; ?>" title="Retake Yes" onclick="return confirm('Do you really want to Update your Course retake Option...?')">Yes</a> <!--  | <a href="final_course_submit_retake.php?ID3=<?php // echo $row['sl'] ?>&ID4=<?php // echo '0' ; ?>" title="Retake No" onclick="return confirm('Do you really want to Update your Course retake Option...?')">No</a>  -->
          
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