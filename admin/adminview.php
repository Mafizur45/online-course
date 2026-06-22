<?php
session_start();

/* db_Class is inside admin folder */
include "db_Class.php";

$obj = new db_class();
$obj->MySQLi();

/* QUERY */
$sql = "
SELECT 
    t.student_id,
    s.name,
    c.course,
    c.course_name,
    c.teacher,
    c.section
FROM taken_course t
JOIN m07t_studentinfo s ON t.student_id = s.id_student
JOIN tb_course c ON t.course_id = c.id
ORDER BY t.student_id
";

$data = $obj->sql($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Course Report</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
}

.card{
    width:95%;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#2c3e50;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

th{
    background:#28a745;
    color:white;
}

tr:nth-child(even){
    background:#f9f9f9;
}
</style>

</head>

<body>

<div class="card">

<h2>📊 Student Course Report</h2>

<table>

<tr>
    <th>Student ID</th>
    <th>Name</th>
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
    <td><?php echo $row['student_id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['course']." - ".$row['course_name']; ?></td>
    <td><?php echo $row['teacher']; ?></td>
    <td><?php echo $row['section']; ?></td>
</tr>

<?php
    }
}
else
{
    echo "<tr><td colspan='5'>No Data Found</td></tr>";
}
?>

</table>

</div>

</body>
</html>