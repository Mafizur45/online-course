<?php

require('../fpdf/fpdf.php');

include "db_Class.php";
$obj = new db_class();
$obj->mysqli();

require_once('comon.php');

/* ================= TABLE QUERY ================= */

$table = "tb_pre_req_course";

/* ================= PDF ================= */

class PDF extends FPDF
{
    function Header()
    {
        if(file_exists('../image/logo.png')){
            $this->Image('../image/logo.png',15,8,25);
        }

        $this->SetFont('Arial','B',14);
        $this->Cell(0,6,'Eastern University',0,1,'C');

        $this->SetFont('Arial','',10);
        $this->Cell(0,5,'Mobile: 01773235678',0,1,'C');
        $this->Cell(0,5,'Address: Ashulia, Savar, Dhaka',0,1,'C');
        $this->Cell(0,5,'Email: info@easternuni.edu.bd',0,1,'C');

        $this->Ln(3);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
    }
}


/* ================= PDF DOWNLOAD ================= */

if(isset($_GET['action']) && $_GET['action']=="pdf")
{
    $results = $obj->sql("SELECT * FROM $table");

    $pdf = new PDF('P','mm','A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true,20);

    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,'Pre-requisite Course List',0,1,'C');

    $pdf->Ln(3);

    /* HEADER */
    $pdf->SetFont('Arial','B',10);

    $pdf->Cell(15,10,'SL',1,0,'C');
    $pdf->Cell(45,10,'Main Course Code',1,0,'C');
    $pdf->Cell(45,10,'Pre-requisite Course Code',1,0,'C');
    $pdf->Cell(80,10,'Pre-requisite Course Name',1,1,'C');

    /* DATA */
    $pdf->SetFont('Arial','',9);

    $sl = 1;

    while($row = mysqli_fetch_array($results))
    {
        $pdf->Cell(15,8,$sl,1,0,'C');
        $pdf->Cell(45,8,$row['course_code'],1,0,'C');
        $pdf->Cell(45,8,$row['pre_req_code'],1,0,'C');

        /* course name fetch */
        $name = '';
        $q = $obj->sql("SELECT course_name FROM coursetb WHERE course_code='".$row['pre_req_code']."'");
        if($r = mysqli_fetch_array($q)){
            $name = $r['course_name'];
        }

        $pdf->Cell(80,8,$name,1,1,'L');

        $sl++;
    }

    $pdf->Output('D','Pre_Requisite_Report.pdf');
    exit;
}

/* ================= EXCEL DOWNLOAD ================= */

if(isset($_GET['action']) && $_GET['action']=="excel")
{
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Pre_Requisite.xls");

    $results = $obj->sql("SELECT * FROM $table");

    echo "<table border='1'>";

    echo "<tr>
            <th>SL</th>
            <th>Main Course Code</th>
            <th>Pre-requisite Course Code</th>
            <th>Pre-requisite Course Name</th>
          </tr>";

    $sl = 1;

    while($row = mysqli_fetch_array($results))
    {
        $name = '';
        $q = $obj->sql("SELECT course_name FROM coursetb WHERE course_code='".$row['pre_req_code']."'");
        if($r = mysqli_fetch_array($q)){
            $name = $r['course_name'];
        }

        echo "<tr>";
        echo "<td>".$sl."</td>";
        echo "<td>".$row['course_code']."</td>";
        echo "<td>".$row['pre_req_code']."</td>";
        echo "<td>".$name."</td>";
        echo "</tr>";

        $sl++;
    }

    echo "</table>";
    exit;
}

/* ================= TABLE VIEW ================= */

$results = $obj->sql("SELECT * FROM $table");

?>

<!DOCTYPE html>
<html>
<head>
<title>Pre-requisite Course Report</title>

<style>

body{font-family:Arial}

.btn{
    padding:10px 15px;
    color:#fff;
    text-decoration:none;
    border-radius:5px;
}

.pdf{background:red;}
.excel{background:green;}

table{
    width:50%;
    margin:auto;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    border:1px solid #000;
    padding:8px;
    text-align:center;
}

th{
    background:#f2f2f2;
}

</style>

</head>

<body>

<h2 align="center">Pre-requisite Course List</h2>

<div align="center">

<a class="btn pdf" href="?action=pdf">Download PDF</a>
<a class="btn excel" href="?action=excel">Download Excel</a>

</div>

<table>

<thead>
<tr>
    <th>SL</th>
    <th>Main Course Code</th>
    <th>Pre-requisite Course Code</th>
    <th>Pre-requisite Course Name</th>
</tr>
</thead>

<tbody>

<?php

$sl = 1;

while($row = mysqli_fetch_array($results))
{
    $name = '';
    $q = $obj->sql("SELECT course_name FROM coursetb WHERE course_code='".$row['pre_req_code']."'");
    if($r = mysqli_fetch_array($q)){
        $name = $r['course_name'];
    }

    echo "<tr>";
    echo "<td>".$sl."</td>";
    echo "<td>".$row['course_code']."</td>";
    echo "<td>".$row['pre_req_code']."</td>";
    echo "<td>".$name."</td>";
    echo "</tr>";

    $sl++;
}

?>

</tbody>

</table>

</body>
</html>