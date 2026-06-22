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

$sql = "SELECT program AS Program,
               course_code AS Course,
               section AS Section,
               COUNT(id_student) AS Total_Students
        FROM m07t_courseoffering
        WHERE id_student IN (
            SELECT id_student
            FROM m07t_student_stat
            WHERE status = 4
        )
        GROUP BY program, course_code, section";

$result = $conn->query($sql);

/* ================= PDF DOWNLOAD ================= */

if(isset($_GET['action']) && $_GET['action']=="pdf")
{
    $pdf = new PDF('P','mm','A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true,20);

    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,'Course Wise Student List Report',0,1,'C');
    $pdf->Ln(2);

    /* TABLE CENTER */
    $tableWidth = 150;
    $startX = (210 - $tableWidth) / 2;

    $pdf->SetFont('Arial','B',10);
    $pdf->SetX($startX);

    $pdf->Cell(15,8,'SL',1,0,'C');
    $pdf->Cell(35,8,'Program',1,0,'C');
    $pdf->Cell(40,8,'Course',1,0,'C');
    $pdf->Cell(25,8,'Section',1,0,'C');
    $pdf->Cell(35,8,'Total',1,1,'C');

    $pdf->SetFont('Arial','',9);

    $sl = 1;
    $totalStudents = 0;

    while($row = $result->fetch_assoc())
    {
        $pdf->SetX($startX);

        $pdf->Cell(15,8,$sl,1,0,'C');
        $pdf->Cell(35,8,$row['Program'],1,0,'C');
        $pdf->Cell(40,8,$row['Course'],1,0,'C');
        $pdf->Cell(25,8,$row['Section'],1,0,'C');
        $pdf->Cell(35,8,$row['Total_Students'],1,1,'C');

        $totalStudents += $row['Total_Students'];
        $sl++;
    }

    /* GRAND TOTAL */
    $pdf->SetX($startX);
    $pdf->SetFont('Arial','B',10);

    $pdf->Cell(115,8,'Grand Total Students',1,0,'R');
    $pdf->Cell(35,8,$totalStudents,1,1,'C');

    $pdf->Output('D','Course_Student_Report.pdf');
    exit;
}

/* ================= EXCEL DOWNLOAD ================= */

if(isset($_GET['action']) && $_GET['action']=="excel")
{
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Course_Student_Report.xls");

    echo "<table border='1'>";

    echo "<tr>
            <th>SL</th>
            <th>Program</th>
            <th>Course</th>
            <th>Section</th>
            <th>Total Students</th>
          </tr>";

    $sl = 1;
    $totalStudents = 0;

    while($row = $result->fetch_assoc())
    {
        echo "<tr>
                <td>$sl</td>
                <td>{$row['Program']}</td>
                <td>{$row['Course']}</td>
                <td>{$row['Section']}</td>
                <td>{$row['Total_Students']}</td>
              </tr>";

        $totalStudents += $row['Total_Students'];
        $sl++;
    }

    echo "<tr>
            <td colspan='4' align='right'><b>Grand Total Students</b></td>
            <td><b>$totalStudents</b></td>
          </tr>";

    echo "</table>";
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Course Wise Student Report</title>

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

<h2 align="center">Course Wise Student List Report</h2>

<div align="center">

<a class="btn pdf" href="?action=pdf">Download PDF</a>
<a class="btn excel" href="?action=excel">Download Excel</a>

</div>

<table>

<thead>
<tr>
    <th>SL</th>
    <th>Program</th>
    <th>Course</th>
    <th>Section</th>
    <th>Total Students</th>
</tr>
</thead>

<tbody>

<?php

$sl = 1;
$totalStudents = 0;

while($row = $result->fetch_assoc())
{
    echo "<tr>
            <td>$sl</td>
            <td>{$row['Program']}</td>
            <td>{$row['Course']}</td>
            <td>{$row['Section']}</td>
            <td>{$row['Total_Students']}</td>
          </tr>";

    $totalStudents += $row['Total_Students'];
    $sl++;
}

?>

<tr>
    <td colspan="4" style="text-align:right;"><b>Grand Total Students</b></td>
    <td><b><?php echo $totalStudents; ?></b></td>
</tr>

</tbody>

</table>

</body>
</html>