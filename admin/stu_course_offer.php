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
		$section1=$row['section'];
		$mobile=$row['cell'];
	}
	include("common_login_check.php"); 
	


	if($_GET['ID1'])
{
	$section=$_GET['ID1'];
	$section=mysqli_real_escape_string($section);
	$section = base64_decode($section);
	$course_id=$_GET['ID2'];
	$course_id=mysqli_real_escape_string($course_id);
	$course_id = base64_decode($course_id);	 
	$group=$_GET['ID3'];
	$group=mysqli_real_escape_string($group);	
	// total seat allocation
	
	
	$SQL_ck="SELECT count(*) as pv_course_ck
	FROM `m07t_courseoffering`
	WHERE id_student like '$id' AND course_code='$course_id' AND val != '1'";    //table name
	$results_ck = $obj->sql($SQL_ck);
	while($row_ck = mysqli_fetch_array($results_ck))
	{
	$pv_course_ck=$row_ck['pv_course_ck'];
	}

	if($pv_course_ck != 0)
	{
	die('SORRRY!!!! You already take this Course. Please try to take another course.');
	}
	
	
	
	$SQL_pre_req = "SELECT COUNT( pre_req_code ) AS num
	FROM  `tb_pre_req_course` 
	WHERE course_code =  '$course_id' and dept='$prog'
	AND pre_req_code!='' AND pre_req_code NOT 
	IN (SELECT course_code
	FROM  `m07t_com_course` 
	WHERE id_student =  '$id'
	)";
	
	//echo $SQL_pre_req ;
	
	$results_pre = $obj->sql($SQL_pre_req);
	while($row_pre = mysqli_fetch_array($results_pre))
	{
	$num=$row_pre['num'];
	}

	if($num != 0)
	{
	$att_msg="SORRRY!!!! This course has Pre-Requisites that you did not Complete Yet. Please take Pre-Requisite courses first.";
	}

	$SQL4="SELECT seat 
	FROM  `m07t_limit`
	WHERE course_code='$course_id' and program='$prog' AND sec like '$section1'";    //table name
	$results4 = $obj->sql($SQL4);
	while($row4 = mysqli_fetch_array($results4))
	{
	$total_seat=$row4['seat'];
	}
		
	
	// previous taken by course wise
	$SQL5="SELECT count(*) as pv_course
	FROM `m07t_courseoffering`
	WHERE course_code='$course_id' AND sec like '$section1' AND program='$prog' AND val != '1'";    //table name
	$results5 = $obj->sql($SQL5);
	while($row5 = mysqli_fetch_array($results5))
	{
	$pv_course=$row5['pv_course'];
	}
	
	
	if($total_seat!=NULL)
	{
	
	if($total_seat=='0')
	{
	die('SORRRY!!!!There is no sit assign in your Department.Please contract to Administration.');
	}
	
	if($total_seat <= $pv_course)
	{
	die('SORRRY!!!! Course Sit is fillup. Please contract to Administration.');
	}
		
	}
	

	
	
	// Find total seat from class routine section
	$SQL6="SELECT sit
	FROM  `tb_class_routine`
	WHERE course='$course_id' AND section like '$section' AND sec like '$section1'";    //table name
	$results6 = $obj->sql($SQL6);
	while($row6 = mysqli_fetch_array($results6))
	{
	$section_sit=$row6['sit'];
	}

//$section_sit="65" ;

	// previous taken by section wise
	$SQL1="SELECT count(sl) as pv
	FROM  `m07t_courseoffering`
	WHERE course_code='$course_id' and section='$section' AND sec like '$section1' AND val != '1'";    //table name
	$results = $obj->sql($SQL1);
	while($row12 = mysqli_fetch_array($results))
	{
	$pv=$row12['pv'];
	}


	if($section_sit <= $pv)
	{
		die('SORRRY!!! Section Sit is fillup. Please try to add different section.');
	}
	

//$SQL1="SELECT a.groupx,b.course_group FROM  tb_class_routine a , coursetb b WHERE a.course='$course_id' AND a.section = '$section' AND a.sec like '$section1 AND b.course_code=''$course_id'''";    //table name

//course group find
$SQL11="SELECT course_group FROM  coursetb WHERE course_code='$course_id' AND course_group!=''";    //table name
//die($SQL1) ;
$results = $obj->sql($SQL11);
//echo $results ;	
	while($row11 = mysqli_fetch_array($results))
	{
		$course_group=$row11['course_group'];
		
	}
//	echo $course_group ; 
//	echo '~' ;
	
	if($course_group!=NULL)
	{
		$SQL1x1="SELECT a.course_group , b.course_code ,b.id_student, a.course_code FROM  coursetb a, m07t_courseoffering b  WHERE a.course_group='$course_group' AND b.course_code=a.course_code AND b.id_student='$un' AND b.val != '1'";    //table name

		$resultsx = $obj->sql($SQL1x1);	
		while($row1x1 = mysqli_fetch_array($resultsx))
		{
		$course_groupx=$row1x1['course_group'];
		
	//	echo $course_groupx ;
		
		}	
	//	echo ',' ;
		if($course_group==$course_groupx)
			{
			  die('SORRY !!! You can not take that course because in same group you take another course. ') ;
			}
	}
	
	echo '<br/>' ;
// end	 course group find 




$SQL1="SELECT groupx FROM  tb_class_routine WHERE course='$course_id' AND section = '$section' AND sec like '$section1'";    //table name

$results = $obj->sql($SQL1);
	echo "New course Group=" ;
	while($row1 = mysqli_fetch_array($results))
	{

$cou_group=$row1['course_group'];
$couz=$row1['groupx'];
$cous[]=$row1['groupx'];	
	echo $couz ;
	echo ',' ;
//	echo '~'.$cou_group ; 
	}
echo '<br/>' ;
//taken group
echo "Taken Group=" ;
	$tot=0;
    $SQL="select course_code,section from m07t_courseoffering where id_student like '$id' AND val != '1'";    //table name
	$results = $obj->sql($SQL);
	$tot=0;
	while($row = mysqli_fetch_array($results))
	{
		$course[$tot]=$row['course_code'];
		$sectionx[$tot]=$row['section'];
		$tot=$tot+1;				
	}
	$j=0;
	for($i=0;$i<$tot;$i++)
	{
	$SQL="select groupx from tb_class_routine where course like '$course[$i]' AND section = '$sectionx[$i]' and sec='$section1'";    //table name
//	die($SQL);
	$results = $obj->sql($SQL);	
	while($row = mysqli_fetch_array($results))
	{
	$cou=$row['groupx'];	
	echo $cou ;
	echo ',' ;	
	$coux[]=$cou;
	}	
	}
	//taken group		
	echo '<br/>' ;
//	echo "Result=" ;
	if($cous!=NULL AND $coux!=NULL)
	{
	$conf = array_intersect($cous,$coux);	
	}
	if($conf!=NULL)
	{
	$result='c';
	echo '<font color=red  size=4px>'.'Conflict'.'</font>' ;		
	}
	else
	{
	$result='nc';
	echo '<font color=green size=4px>'.'No Conflict'.'</font>' ;	
	}
	echo '<br/>';
	echo 'Already Taken= '.$pv.' Persons' ;
    }




	// for search Retake
	$SQL3="SELECT course_code,min(grade) as grade FROM  m07t_com_course WHERE course_code like '$course_id' AND id_student='$id'";  
	$results = $obj->sql($SQL3);
	while($row1 = mysqli_fetch_array($results))
	{		
	$course_code_retake=$row1['course_code'];
	$max_grade=$row1['grade'];
	}
	
	
	
?>


<style type="text/css">
table.bottomBorder { border-collapse:collapse; }
table.bottomBorder td, table.bottomBorder th { border-bottom:1px dotted black;padding:1px;
font-size:12px;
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
  
  <style type="text/css">

table { box-shadow: 1px 1px 1px 2px #999; }

</style>
  
  
  <br />
       <hr />
  Name: <?php echo $name ; ?><br/>
                ID: <?php echo $id ; ?><br/>
                Department: <?php echo $prog ; ?><br />
				Section : <?php echo $section1 ; ?> <br />

				Email: <?php echo $email ; ?><br/>
                Mobile: <?php echo $mobile ; ?><br/>                
               <hr />


<?php if($result=='nc') { ?>
<p style="color:#F00"><?php echo $att_msg ; ?></p>
<form action="final_course_submit.php" method="post" enctype="multipart/form-data"><br />

<table align="center" width="60%" border="1" cellspacing="0" cellpadding="0" class="bottomBorder">
  <tr>
    <th scope="col"><?php echo $course_code_retake ; ?>Student ID</th>
    <th scope="col"><?php echo $id ; ?><input name="id" type="hidden" value="<?php echo $id ; ?>" /></th>
  </tr>
  <tr>
    <th scope="col">Course ID</th>
    <th scope="col"><?php echo $course_id ; ?><input name="course_id" type="hidden" value="<?php echo $course_id ; ?>" /></th>
  </tr>
  <tr>
    <th scope="row">Section</th>
    <td align="center"><?php echo $section ; ?><input name="section" type="hidden" value="<?php echo $section ; ?>" /></td>
  </tr>
  <tr>
    <th scope="row">Shift</th>
    <td align="center"><?php echo $section1 ; ?><input name="shift" type="hidden" value="<?php echo $section1 ; ?>" /><input name="program" type="hidden" value="<?php echo $prog ; ?>" /><input name="conflect" type="hidden" value="<?php echo $result ;  ?>" /></td>
  </tr>
  <tr>
    <th scope="row">Retake</th>
    <td align="center">
    <?php
	
    if($course_code_retake!=NULL)
    {
	?>
    <label>
     Yes
     <input type="radio" name="retake" id="radio" value="1" checked="checked" required autofocus />
     </label>
    <?php
	}
	else
	{
	?>
    <label>
    Yes
    <input type="radio" name="retake" id="radio" value="1" required autofocus />
    </label>
    <label>
    No
    <input type="radio" name="retake" id="radio" checked="checked" value="0" required autofocus />
</label>
<?php
}
?>
</td>
  </tr>
  <tr>
    <th scope="row">&nbsp;</th>
    <td align="center"><input type="submit" name="Submit" onclick="return confirm('Do you really want to take <?php echo $course_id ; ?> ,Section <?php echo $section ; ?> For <?php echo $class_semester ; ?> ?')" id="Submit" value="Submit" /></td>
  </tr>
</table>
</form>
<?php
} 
else
{
echo 'sorry' ; 
}
?>