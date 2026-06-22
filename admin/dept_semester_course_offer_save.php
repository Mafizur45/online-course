<?php

	session_start(); 
	$un1=$_SESSION['username1'];
	require_once('comon.php');
	include "db_Class.php";
  	$obj = new db_class();
	$obj->MySQLi();
	
	                      
$SQL="SELECT * 
FROM  `m07t_admininfo`  WHERE username='$un1'";    //table name
$sl=1 ;
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	
				
                {
		$PROG=$row['program'];
		$program_code=$row['program_code'];
		$rule=$row['rule'];
				}
	
	//include("date_to_month.php"); 

	
if($_SERVER["REQUEST_METHOD"] == "POST")
{
	$prog_code = mysqli_real_escape_string($_POST['prog_code']) ;
	$yar = mysqli_real_escape_string($_POST['year']) ;
	$year = substr("$yar", 2);
	$semester = mysqli_real_escape_string($_POST['semester']) ;
	
	$id = $year.$semester.$prog_code ;
	
//include("date_to_month.php"); 

	$rowk=0; 
	   foreach($_POST['course'] as $rowk=>$course)
		{	
		$checkbox = mysqli_real_escape_string($_POST['course'][$rowk]) ;
		$coursem = explode("~", $checkbox);
		
		$course = $coursem['0'];
		$section = $coursem['1'];
		$sec = $coursem['2'];
		
		
			$SQLCK = "SELECT COUNT(*) AS 'cnt' FROM tb_dept_semester_offer WHERE id_student = '$id' AND section = '$section' AND course = '$course' AND sec = '$sec'" ;
			$result1 = $obj->sql($SQLCK);
			//$count=mysqli_num_rows($result1);
			while($row1 = mysqli_fetch_array($result1))
			{
				$count=$row1['cnt'];
			}

			$msg = "";
			
			if($count == 0)
				{
			$SQLP = "INSERT INTO tb_dept_semester_offer (`sl`, `program`, `id_student`, `course`, `sec`, `section`, `user_id`) VALUES ('', '$prog_code', '$id', '$course', '$sec', '$section', '$un1')" ;
			$obj->sql($SQLP);
			
			$msg = "<div align='center'><font color='green'><b>Course- ".$course." Section- ".$section." Shift Time- ".$sec." is Saved Successfully under Dept. - ".$PROG."</b></font></div>";
			echo $msg ;
				}
				else
				{
		$msg = "<div align='center'><font color='red'><b>Course- ".$course." Section- ".$section." Shift Time- ".$sec." is Already exist under Dept. - ".$PROG."</b></font></div>";
			echo $msg ;
				}
	 
	$rowk ++ ;
        }

}
?>

