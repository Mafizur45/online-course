<?php

include "db_Class.php";
$obj = new db_class();
$obj->MySQLi();


include ('fpdf.php');
$pdf =& new FPDF();
$pdf->AddPage();


	//require_once('comon.php');
	//session_start(); 
	$un=$_GET['ID'];

	$SQL="select * from m07t_studentinfo where id_student='$un'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
	$namea=$row['name'];
	$id=$row['id_student'];
	$prog=$row['program'];
	$email=$row['email'];
	}


$eu='Eastern University' ;				

		$pdf->Cell(70);
		$pdf->SetFont('Times','B',8);
		$pdf->Write(5, 'This is not official copy');
		$pdf->Write(5,$cc);
		$pdf->Image('logo.gif',10,9,17);
		$pdf->Ln();
		$pdf-> Cell(15);
		$pdf->SetFont('Times','',14);
		$pdf->Write(5, $eu);
		$pdf->Ln();
		$pdf-> Cell(55);
        $pdf->SetFont('Times','',10);
        $pdf->Write(5, 'Private University');
		$pdf->Ln();
		$pdf->Ln();
		$pdf-> Cell(50);
		$pdf->SetFont('Times','U',10);
		$pdf->Write(4, 'COURSE ADVISEMENT FOR '.$class_semester.'');
		$pdf->Ln();
		$pdf->Ln();
	$pdf-> Cell(20);
		$pdf->SetFont('Times','B',8);
		$pdf->Write(5, 'Date:');
		$end_date = date("Y-m-d");
		$pdf->Write(5,$end_date);
$pdf-> Cell(25);
		$pdf->SetFont('Times','B',8);
		$pdf->Write(5, 'Student ID:');
		$pdf->Write(5,$id);
$pdf-> Cell(20);
		$pdf->SetFont('Times','B',8);
		$pdf->Write(5, 'Name:');
		$pdf->Write(5,$namea);
		$pdf->Ln();
$pdf-> Cell(20);
		$pdf->SetFont('Times','B',8);
		$pdf->Write(5, 'Program:');
		$pdf->Write(5,$prog);
		$pdf-> Cell(70);
		$pdf->SetFont('Times','B',8);
		$pdf->Write(5, 'Email:');
		$pdf->Write(5,$email);
		$pdf->Ln();
		$pdf->Ln(1);	
$pdf-> Cell(2);
		$pdf->Ln(2);				
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln(2);				 
		$pdf->Ln();
		$pdf->Ln();
$pdf-> Cell(28);
		$pdf->SetFont('Times','B',8);
		$pdf->Cell(10,7,'Serial',1);
		$pdf->Cell(20,7,'Course No',1);
		$pdf->Cell(55,7,'Course Name',1);
		$pdf->Cell(30,7,'Credit Hour',1);
		$pdf->Ln();		

	$SQL="SELECT a.id_student,a.course_code as course_codea,a.retake,b.course_code,b.course_name,b.credit_hrs
FROM m07t_courseoffering a
LEFT JOIN m07t_course b
ON  a.course_code=b.course_code
WHERE a.id_student =  '$id' AND a.val != '1'
GROUP BY b.course_code";    //table name
//die($SQL) ;

	$results = $obj->sql($SQL);

$total=0;
$sl=1;
	while($row1 = mysqli_fetch_array($results))
	{
		$pdf-> Cell(28);
		//$pdf->Cell(10,7,$row['sl'],1);
		$pdf->SetFont('Times','',8);
		$pdf->Cell(10,7,$sl,1);
		
		if($row1['retake']=='1')
		{
		$pdf->Cell(20,7,$row1['course_codea'].'(R)',1);
		}
		else
		{
		$pdf->Cell(20,7,$row1['course_codea'],1);
		}
		
		$pdf->Cell(55,7,$row1['course_name'],1);
		$pdf->Cell(30,7,$row1['credit_hrs'],1);
		$sl++;
		$total=$total+$row1['credit_hrs'];
		$pdf->Ln();
		}
		$pdf-> Cell(28);
		$pdf->SetFont('Times','B',8);
		$pdf->Cell(85,7,'Total:',1);
		$pdf->Cell(30,7,$total,1);
		$pdf->Ln();		

		$pdf->SetFont('Times','',8);
		$pdf->Write(5, '__________________________________________________________________________________________________________________________________');
		$pdf->Ln();
		$pdf->Ln();
		$pdf-> Cell(1);
		$pdf->SetFont('Times','',8);
		$pdf->Write(5, 'If you earn an F grade in any of the courses of the current semester, you will be required to repeat the same in the next semester if the same is offered then and your course assignment above will change accordingly.');
		$pdf->Ln();
	

		$pdf->Ln();
				$pdf->SetFont('Times','',8);
		$pdf->Write(5, 'You may also consider any other course(s) for the semester, but the same must be within the program course sequence. If you decide to do so, this Course Advisement must be formally amended through the undersigned. If you like to propose any changes in the allocation for you, you must apply to the undersigned. Otherwise, this allocation will be regarded as final.');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->SetFont('Times','',8);
		$pdf->Write(5, 'Any variations without formal authorization will be ignored in recording courses in transcript, awarding scholarships, recognitions, and other academic matters. In case of confusion please contact the undersigned immediately.');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		

		$pdf-> Cell(5);
		$pdf->SetFont('Times','',8);
		$pdf->Write(5, '----------------------------------	');
            		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
			
		$pdf->Ln();
		$pdf-> Cell(3);
		$pdf->SetFont('Times','',8);
		$pdf->Write(5, '-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------');
$pdf->Ln();
		$pdf-> Cell(20);
		$pdf->SetFont('Times','',8);
		
		$pdf->Write(4, 'Eastern University, Ashulia,Birulia, Savar, Dhaka, Bangladesh.');
				$pdf->Ln();
		$pdf-> Cell(22);
		$pdf->SetFont('Times','',8);
		$pdf->Write(4,'Telephone: PABX: +8809602666651, +8809602666652, www.easternuni.edu.bd');

		
$pdf->Ln();
$pdf->Ln();
		
		$pdf->Output();
		
	


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Eastern University</title>
</head>
<body>
</body>
</html>