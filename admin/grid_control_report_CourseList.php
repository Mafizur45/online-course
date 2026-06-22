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

$TABLE_ID = base64_decode($_GET['TABLE_ID']);

/* ================= PDF CLASS (AUTO HEADER) ================= */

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

if(isset($_GET['action']) && $_GET['action'] == "pdf")
{
    $result = $conn->query("SELECT * FROM $TABLE_ID");

    $pdf = new PDF('P','mm','A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true,20);

    /* ===== TITLE ===== */
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,'Course List Report',0,1,'C');

    $pdf->Ln(2);

    /* ===== TABLE WIDTH ===== */
    $tableWidth = 165;
    $startX = (210 - $tableWidth) / 2;

    /* ===== HEADER ===== */
    $pdf->SetFont('Arial','B',10);
    $pdf->SetX($startX);

    $pdf->Cell(10,8,'SL',1,0,'C');
    $pdf->Cell(25,8,'Course Code',1,0,'C');
    $pdf->Cell(80,8,'Course Name',1,0,'C');
    $pdf->Cell(25,8,'Credit',1,0,'C');
    $pdf->Cell(25,8,'Group',1,1,'C');

    /* ===== DATA ===== */
    $pdf->SetFont('Arial','',9);

    while($row = $result->fetch_assoc())
    {
        $pdf->SetX($startX);

        $pdf->Cell(10,8,$row['sl'],1,0,'C');
        $pdf->Cell(25,8,$row['course_code'],1,0,'C');
        $pdf->Cell(80,8,$row['course_name'],1,0,'L');
        $pdf->Cell(25,8,$row['credit_hrs'],1,0,'C');
        $pdf->Cell(25,8,$row['course_group'],1,1,'C');
    }

    $pdf->Output('D','Course_List.pdf');
    exit;
}
/* ================= EXCEL DOWNLOAD ================= */

if(isset($_GET['action']) && $_GET['action'] == "excel")
{
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Course_List.xls");

    $result = $conn->query("SELECT * FROM $TABLE_ID");

    echo "<table border='1'>";

    echo "<tr>
            <th>SL</th>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Credit Hours</th>
            <th>Course Group</th>
          </tr>";

    while($row = $result->fetch_assoc())
    {
        echo "<tr>";
        echo "<td>".$row['sl']."</td>";
        echo "<td>".$row['course_code']."</td>";
        echo "<td>".$row['course_name']."</td>";
        echo "<td>".$row['credit_hrs']."</td>";
        echo "<td>".$row['course_group']."</td>";
        echo "</tr>";
    }

    echo "</table>";
    exit;
}

/* ================= NORMAL TABLE VIEW ================= */

$result = $conn->query("SELECT * FROM $TABLE_ID");

?>

<!DOCTYPE html>
<html>
<head>
<title>Course List Report</title>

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
}

th,td{
    border:1px solid #000;
    padding:8px;
}

th{
    background:#f2f2f2;
}

</style>

</head>
<body>

<h2 align="center">Course List Report</h2>

<div align="center" style="margin-bottom:15px;">

<a class="btn pdf"
href="?TABLE_ID=<?php echo $_GET['TABLE_ID']; ?>&action=pdf">
Download PDF
</a>

<a class="btn excel"
href="?TABLE_ID=<?php echo $_GET['TABLE_ID']; ?>&action=excel">
Download Excel
</a>

</div>

<table>

<thead>
<tr>
    <th>SL</th>
    <th>Course Code</th>
    <th>Course Name</th>
    <th>Credit Hours</th>
    <th>Course Group</th>
</tr>
</thead>

<tbody>

<?php

if($result->num_rows > 0)
{
    while($row = $result->fetch_assoc())
    {
        echo "<tr>";
        echo "<td>".$row['sl']."</td>";
        echo "<td>".$row['course_code']."</td>";
        echo "<td>".$row['course_name']."</td>";
        echo "<td>".$row['credit_hrs']."</td>";
        echo "<td>".$row['course_group']."</td>";
        echo "</tr>";
    }
}
else
{
    echo "<tr><td colspan='5'>No Data Found</td></tr>";
}

?>

</tbody>

</table>

</body>
</html>