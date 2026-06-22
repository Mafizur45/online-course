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

$sql = "SELECT * FROM tb_course_offer_credit_limit";
$result = $conn->query($sql);

/* ================= PDF ================= */

if(isset($_GET['action']) && $_GET['action']=="pdf")
{
    $pdf = new PDF('P','mm','A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true,20);

    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,'Credit Limit Report',0,1,'C');
    $pdf->Ln(2);

    /* TABLE CENTER */
    $tableWidth = 170;
    $startX = (210 - $tableWidth) / 2;

    /* HEADER */
    $pdf->SetFont('Arial','B',10);
    $pdf->SetX($startX);

    $pdf->Cell(10,8,'SL',1,0,'C');
    $pdf->Cell(25,8,'Dept',1,0,'C');
    $pdf->Cell(30,8,'Status',1,0,'C');
    $pdf->Cell(25,8,'Limit',1,0,'C');
    $pdf->Cell(25,8,'D/F',1,0,'C');
    $pdf->Cell(55,8,'Remark',1,1,'C');

    /* DATA */
    $pdf->SetFont('Arial','',9);

    $sl = 1;

    while($row = $result->fetch_assoc())
    {
        $pdf->SetX($startX);

        $startY = $pdf->GetY();

        // row height fix
        $text = $row['remark'];
        $lines = max(1, ceil($pdf->GetStringWidth($text) / 45));
        $rowHeight = 8 * $lines;
        if($rowHeight < 8) $rowHeight = 8;

        $pdf->Cell(10,$rowHeight,$sl,1,0,'C');
        $pdf->Cell(25,$rowHeight,$row['dept'],1,0,'C');
        $pdf->Cell(30,$rowHeight,$row['status_result'],1,0,'C');
        $pdf->Cell(25,$rowHeight,$row['limit_credit'],1,0,'C');
        $pdf->Cell(25,$rowHeight,$row['only_d_f'],1,0,'C');

        $pdf->MultiCell(55,8,$text,1,'L');

        $pdf->SetXY($startX, $startY + $rowHeight);

        $sl++;
    }

    $pdf->Output('D','Credit_Limit_Report.pdf');
    exit;
}


/* ================= EXCEL ================= */

if(isset($_GET['action']) && $_GET['action']=="excel")
{
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Credit_Limit_Report.xls");

    echo "<table border='1'>";

    echo "<tr>
            <th>SL</th>
            <th>Dept</th>
            <th>Status</th>
            <th>Limit Credit</th>
            <th>Only D/F</th>
            <th>Remark</th>
          </tr>";

    $sl = 1;

    while($row = $result->fetch_assoc())
    {
        echo "<tr>
                <td>$sl</td>
                <td>{$row['dept']}</td>
                <td>{$row['status_result']}</td>
                <td>{$row['limit_credit']}</td>
                <td>{$row['only_d_f']}</td>
                <td>{$row['remark']}</td>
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
<title>Credit Limit Report</title>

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

<h2 align="center">Course Offer Credit Limit Report</h2>

<div align="center">

<a class="btn pdf" href="?action=pdf">Download PDF</a>
<a class="btn excel" href="?action=excel">Download Excel</a>

</div>

<table>

<thead>
<tr>
    <th>SL</th>
    <th>Dept</th>
    <th>Status</th>
    <th>Limit Credit</th>
    <th>Only D/F</th>
    <th>Remark</th>
</tr>
</thead>

<tbody>

<?php

$sl = 1;

while($row = $result->fetch_assoc())
{
    echo "<tr>
            <td>$sl</td>
            <td>{$row['dept']}</td>
            <td>{$row['status_result']}</td>
            <td>{$row['limit_credit']}</td>
            <td>{$row['only_d_f']}</td>
            <td>{$row['remark']}</td>
          </tr>";

    $sl++;
}

?>

</tbody>

</table>

</body>
</html>