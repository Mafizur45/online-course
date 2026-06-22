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

$sql = "SELECT * FROM m07t_admininfo";
$result = $conn->query($sql);

/* ================= PDF ================= */

if(isset($_GET['action']) && $_GET['action']=="pdf")
{
    $pdf = new PDF('P','mm','A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true,20);

    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,'Admin List Report',0,1,'C');
    $pdf->Ln(2);

    /* CENTER TABLE */
    $tableWidth = 180;
    $startX = (210 - $tableWidth) / 2;

    /* HEADER */
    $pdf->SetFont('Arial','B',10);
    $pdf->SetX($startX);

    $pdf->Cell(10,8,'SL',1,0,'C');
    $pdf->Cell(30,8,'Username',1,0,'C');
    $pdf->Cell(35,8,'Program',1,0,'C');
    $pdf->Cell(25,8,'Code',1,0,'C');
    $pdf->Cell(60,8,'Email',1,0,'C');
    $pdf->Cell(20,8,'Rule',1,1,'C');

    /* DATA */
    $pdf->SetFont('Arial','',9);

    $sl = 1;

    while($row = $result->fetch_assoc())
    {
        $pdf->SetX($startX);

        $pdf->Cell(10,8,$sl,1,0,'C');
        $pdf->Cell(30,8,$row['username'],1,0,'C');
        $pdf->Cell(35,8,$row['program'],1,0,'C');
        $pdf->Cell(25,8,$row['program_code'],1,0,'C');
        $pdf->Cell(60,8,$row['email'],1,0,'L');
        $pdf->Cell(20,8,$row['rule'],1,1,'C');

        $sl++;
    }

    $pdf->Output('D','Admin_Report.pdf');
    exit;
}

/* ================= EXCEL ================= */

if(isset($_GET['action']) && $_GET['action']=="excel")
{
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Admin_Report.xls");

    echo "<table border='1'>";

    echo "<tr>
            <th>SL</th>
            <th>Username</th>
            <th>Program</th>
            <th>Program Code</th>
            <th>Email</th>
            <th>Rule</th>
          </tr>";

    $sl = 1;

    while($row = $result->fetch_assoc())
    {
        echo "<tr>
                <td>$sl</td>
                <td>{$row['username']}</td>
                <td>{$row['program']}</td>
                <td>{$row['program_code']}</td>
                <td>{$row['email']}</td>
                <td>{$row['rule']}</td>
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
<title>Admin Report</title>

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
}

th{
    background:#f2f2f2;
}

</style>

</head>

<body>

<h2 align="center">Admin Information Report</h2>

<div align="center">

<a class="btn pdf" href="?action=pdf">Download PDF</a>
<a class="btn excel" href="?action=excel">Download Excel</a>

</div>

<table>

<thead>
<tr>
    <th>SL</th>
    <th>Username</th>
    <th>Program</th>
    <th>Program Code</th>
    <th>Email</th>
    <!-- <th>Rule</th> -->
</tr>
</thead>

<tbody>

<?php

$sl = 1;

while($row = $result->fetch_assoc())
{
    echo "<tr>
            <td>$sl</td>
            <td>{$row['username']}</td>
            <td>{$row['program']}</td>
            <td>{$row['program_code']}</td>
            <td>{$row['email']}</td>
          </tr>";

    $sl++;
}

?>

</tbody>

</table>

</body>
</html>