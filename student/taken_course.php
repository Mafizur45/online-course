<?php
session_start();

include "db_Class.php";

$obj = new db_class();
$obj->MySQLi();

/* LOGIN CHECK */
if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['username'];

/* QUERY (SECTION ADDED) */
$sql = "
SELECT t.*, c.course, c.course_name, c.teacher, c.section
FROM taken_course t
JOIN tb_course c ON t.course_id = c.id
WHERE t.student_id='$student_id'
";

$data = $obj->sql($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>My Courses</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
}

table{
    width:80%;
    margin:auto;
    border-collapse:collapse;
    margin-top:30px;
    background:white;
}

th,td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}

th{
    background:#28a745;
    color:white;
}

h2{
    text-align:center;
    margin-top:20px;
}
</style>

</head>

<body>

<h2>📘 My Taken Courses</h2>

<table>

<tr>
    <th>Course</th>
    <th>Teacher</th>
    <th>Section</th>
</tr>

<?php
if($data && mysqli_num_rows($data) > 0)
{
    while($row = mysqli_fetch_assoc($data))
    {
?>

<tr>
    <td><?php echo $row['course']." - ".$row['course_name']; ?></td>
    <td><?php echo $row['teacher']; ?></td>
    <td><?php echo $row['section']; ?></td>
</tr>

<?php
    }
}
else
{
    echo "<tr><td colspan='3'>No Course Selected</td></tr>";
}
?>

</table>

</body>
</html>