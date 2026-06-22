<?php

require('../fpdf/fpdf.php');

/* ================= DB CONNECTION ================= */

$host = "localhost";
$user = "root";
$password = "";
$database = "studentinform";

$conn = new mysqli($host, $user, $password, $database, 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ================= STATUS FUNCTION ================= */

function getStatusText($status)
{
    switch($status){
        case 0: return "Contact Dept";
        case 1: return "By Default";
        case 2: return "Final Submit";
        case 3: return "Processing";
        case 4: return "Approved";
        default: return "Unknown";
    }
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

/* ================= QUERY ================= */

$sql = "SELECT * FROM m07t_student_stat";
$result = $conn->query($sql);

/* ================= PDF ================= */

if(isset($_GET['action']) && $_GET['action']=="pdf")
{
    $pdf = new PDF('P','mm','A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true,20);

    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,'Student Status Report',0,1,'C');
    $pdf->Ln(2);

    /* CENTER TABLE */
    $tableWidth = 140;
    $startX = (210 - $tableWidth) / 2;

    /* HEADER */
    $pdf->SetFont('Arial','B',10);
    $pdf->SetX($startX);

    $pdf->Cell(15,8,'SL',1,0,'C');
    $pdf->Cell(50,8,'Student ID',1,0,'C');
    $pdf->Cell(75,8,'Status',1,1,'C');

    /* DATA */
    $pdf->SetFont('Arial','',9);

    $sl = 1;

    while($row = $result->fetch_assoc())
    {
        $pdf->SetX($startX);

        $pdf->Cell(15,8,$sl,1,0,'C');
        $pdf->Cell(50,8,$row['id_student'],1,0,'C');
        $pdf->Cell(75,8,getStatusText($row['status']),1,1,'C');

        $sl++;
    }

    $pdf->Output('D','Student_Status_Report.pdf');
    exit;
}

/* ================= EXCEL ================= */

if(isset($_GET['action']) && $_GET['action']=="excel")
{
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Student_Status_Report.xls");

    echo "<table border='1'>";

    echo "<tr>
            <th>SL</th>
            <th>Student ID</th>
            <th>Status</th>
          </tr>";

    $sl = 1;

    while($row = $result->fetch_assoc())
    {
        echo "<tr>
                <td>$sl</td>
                <td>{$row['id_student']}</td>
                <td>".getStatusText($row['status'])."</td>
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
<title>Student Status Report</title>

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

<h2 align="center">Student Status Report</h2>

<div align="center">

<a class="btn pdf" href="?action=pdf">Download PDF</a>
<a class="btn excel" href="?action=excel">Download Excel</a>

</div>

<table>

<thead>
<tr>
    <th>SL</th>
    <th>Student ID</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

<?php

$sl = 1;

while($row = $result->fetch_assoc())
{
    echo "<tr>
            <td>$sl</td>
            <td>{$row['id_student']}</td>
            <td>".getStatusText($row['status'])."</td>
          </tr>";

    $sl++;
}

?>

</tbody>

</table>

</body>
</html>