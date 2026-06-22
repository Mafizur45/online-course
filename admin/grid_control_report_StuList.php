<?php

include "db_Class.php";
$obj = new db_class();
$obj->mysqli();

require_once('comon.php');
require('../fpdf/fpdf.php');

/* ================= TABLE ================= */

$table = "m07t_studentinfo";

$sql = "SELECT * FROM $table ORDER BY sl ASC";
$results = $obj->sql($sql);

/* ================= PDF CLASS ================= */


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
/* ================= PDF ================= */

if(isset($_GET['action']) && $_GET['action']=="pdf")
{
    $pdf = new PDF('P','mm','A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true,20);

    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(0,10,'Student List',0,1,'C');
    $pdf->Ln(2);

    /* TABLE WIDTH */
    $tableWidth = 180;
    $startX = (210 - $tableWidth) / 2;

    /* HEADER */
    $pdf->SetFont('Arial','B',9);

    $pdf->SetX($startX);
    $pdf->Cell(10,8,'SL',1,0,'C');
    $pdf->Cell(35,8,'Name',1,0,'C');
    $pdf->Cell(25,8,'Student ID',1,0,'C');
    $pdf->Cell(45,8,'Email',1,0,'C');
    $pdf->Cell(15,8,'Program',1,0,'C');
    $pdf->Cell(15,8,'Section',1,0,'C');
    $pdf->Cell(20,8,'Username',1,0,'C');
    $pdf->Cell(20,8,'Mobile',1,1,'C');

    /* DATA */
    $pdf->SetFont('Arial','',8);

    $sl = 1;

    foreach($results as $row)
    {
        $pdf->SetX($startX);

        $pdf->Cell(10,8,$sl,1,0,'C');
        $pdf->Cell(35,8,$row['name'],1,0,'L');
        $pdf->Cell(25,8,$row['id_student'],1,0,'C');
        $pdf->Cell(45,8,$row['email'],1,0,'L');
        $pdf->Cell(15,8,$row['program'],1,0,'C');
        $pdf->Cell(15,8,$row['section'],1,0,'C');
        $pdf->Cell(20,8,$row['username'],1,0,'C');
        $pdf->Cell(20,8,$row['cell'],1,1,'C');

        $sl++;
    }

    $pdf->Output('D','Student_Info.pdf');
    exit;
}

/* ================= EXCEL ================= */

if(isset($_GET['action']) && $_GET['action']=="excel")
{
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Student_Info.xls");

    echo "<table border='1'>
            <tr>
                <th>SL</th>
                <th>Name</th>
                <th>ID</th>
                <th>Email</th>
                <th>Program</th>
                <th>Section</th>
                <th>Username</th>
                <th>Cell</th>
            </tr>";

    $sl = 1;

    foreach($results as $row)
    {
        echo "<tr>
                <td>$sl</td>
                <td>{$row['name']}</td>
                <td>{$row['id_student']}</td>
                <td>{$row['email']}</td>
                <td>{$row['program']}</td>
                <td>{$row['section']}</td>
                <td>{$row['username']}</td>
                <td>{$row['cell']}</td>
              </tr>";

        $sl++;
    }

    echo "</table>";
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Student Information</title>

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
    width:60%;
    margin:auto;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    border:1px solid #000;
    padding:8px;
    text-align:center;
    font-size:13px;
}

th{
    background:#f2f2f2;
}

</style>

</head>

<body>

<h2 align="center">Student Information List</h2>

<div align="center">

<a class="btn pdf" href="?action=pdf">Download PDF</a>
<a class="btn excel" href="?action=excel">Download Excel</a>

</div>

<table>

<thead>
<tr>
    <th>SL</th>
    <th>Name</th>
    <th>Student ID</th>
    <th>Email <Address></Address></th>
    <th>Program</th>
    <th>Section</th>
    <th>Username</th>
    <th>Mobile</th>
</tr>
</thead>

<tbody>

<?php

$sl = 1;

foreach($results as $row)
{
    echo "<tr>
            <td>$sl</td>
            <td>{$row['name']}</td>
            <td>{$row['id_student']}</td>
            <td>{$row['email']}</td>
            <td>{$row['program']}</td>
            <td>{$row['section']}</td>
            <td>{$row['username']}</td>
            <td>{$row['cell']}</td>
          </tr>";

    $sl++;
}

?>

</tbody>

</table>

</body>
</html>