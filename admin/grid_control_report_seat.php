<?php

require('../fpdf/fpdf.php');

/* ================= DATABASE ================= */

$host = "localhost";
$user = "root";
$password = "";
$database = "studentinform";

$conn = new mysqli($host, $user, $password, $database, 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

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

/* ================= PDF DOWNLOAD ================= */

if(isset($_GET['action']) && $_GET['action']=="pdf")
{
    $result = $conn->query("SELECT * FROM m07t_limit ORDER BY sl ASC");

    $pdf = new PDF('P','mm','A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true,20);

    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,'Seat Information Report',0,1,'C');

    $pdf->Ln(2);

    $tableWidth = 150;
    $startX = (210 - $tableWidth) / 2;

    /* HEADER */
    $pdf->SetFont('Arial','B',10);

    $pdf->SetX($startX);
    $pdf->Cell(15,8,'SL',1,0,'C');
    $pdf->Cell(40,8,'Course Code',1,0,'C');
    $pdf->Cell(25,8,'Seat',1,0,'C');
    $pdf->Cell(35,8,'Program',1,0,'C');
    $pdf->Cell(35,8,'Section',1,1,'C');

    /* DATA */
    $pdf->SetFont('Arial','',9);

    while($row = $result->fetch_assoc())
    {
        $pdf->SetX($startX);

        $pdf->Cell(15,8,$row['sl'],1,0,'C');
        $pdf->Cell(40,8,$row['course_code'],1,0,'C');
        $pdf->Cell(25,8,$row['seat'],1,0,'C');
        $pdf->Cell(35,8,$row['program'],1,0,'C');
        $pdf->Cell(35,8,$row['sec'],1,1,'C');
    }

    $pdf->Output('D','Seat_Report.pdf');
    exit;
}

/* ================= EXCEL DOWNLOAD ================= */

if(isset($_GET['action']) && $_GET['action']=="excel")
{
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Seat_Report.xls");

    $result = $conn->query("SELECT * FROM m07t_limit ORDER BY sl ASC");

    echo "<table border='1'>";

    echo "<tr>
            <th>SL</th>
            <th>Course Code</th>
            <th>Seat</th>
            <th>Program</th>
            <th>Section</th>
          </tr>";

    while($row = $result->fetch_assoc())
    {
        echo "<tr>";
        echo "<td>".$row['sl']."</td>";
        echo "<td>".$row['course_code']."</td>";
        echo "<td>".$row['seat']."</td>";
        echo "<td>".$row['program']."</td>";
        echo "<td>".$row['sec']."</td>";
        echo "</tr>";
    }

    echo "</table>";
    exit;
}

/* ================= TABLE VIEW ================= */

$result = $conn->query("SELECT * FROM m07t_limit ORDER BY sl ASC");

?>

<!DOCTYPE html>
<html>
<head>
<title>Seat Information Report</title>

<style>

body{
    font-family:Arial;
}

.btn{
    padding:10px 15px;
    color:#fff;
    text-decoration:none;
    border-radius:5px;
}

.pdf{
    background:red;
}

.excel{
    background:green;
}

table{
    width:50%;
    margin:auto;
    border-collapse:collapse;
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

<h2 align="center">Seat Information Report</h2>

<div align="center" style="margin-bottom:15px;">

<a class="btn pdf" href="?action=pdf">Download PDF</a>

<a class="btn excel" href="?action=excel">Download Excel</a>

</div>

<table>

<thead>
<tr>
    <th>SL</th>
    <th>Course Code</th>
    <th>Seat</th>
    <th>Program</th>
    <th>Section</th>
</tr>
</thead>

<tbody>

<?php

while($row = $result->fetch_assoc())
{
    echo "<tr>";
    echo "<td>".$row['sl']."</td>";
    echo "<td>".$row['course_code']."</td>";
    echo "<td>".$row['seat']."</td>";
    echo "<td>".$row['program']."</td>";
    echo "<td>".$row['sec']."</td>";
    echo "</tr>";
}

?>

</tbody>

</table>

</body>
</html>