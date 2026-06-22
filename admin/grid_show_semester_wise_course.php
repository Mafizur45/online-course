<?php

session_start();
require_once('comon.php');
include "db_Class.php";

$obj = new db_class();
$obj->MySQLi();

$con = mysqli_connect($DBHOST,$DBUSER,$DBPASS,$DBDB,3306);

if(!$con){
    die("DB Connection Failed");
}

/* ================= INSERT ================= */
$editData = [];

if(isset($_GET['edit']))
{
    $id = $_GET['edit'];

    $edit = mysqli_query($con,
    "SELECT * FROM tb_dept_semester_offer WHERE sl='$id'");

    $editData = mysqli_fetch_assoc($edit);
}

if(isset($_POST['save']))
{
    $program   = 1;
    $student   = $_POST['id_student'];
    $course    = $_POST['course'];
    $sec       = $_POST['sec'];
    $section   = $_POST['section'];
    $semester  = $_POST['semester'];
    $year      = $_POST['year'];
    $teacher   = $_POST['teacher'];

    /* course name auto */
    $course_name = "";
    $q = mysqli_query($con,"SELECT course_name FROM coursetb WHERE course_code='$course'");
    if($r=mysqli_fetch_assoc($q)){
        $course_name = $r['course_name'];
    }

    mysqli_query($con,"
        INSERT INTO tb_dept_semester_offer
        (program,id_student,course,sec,section,semester,year,teacher,course_name,user_id,datetime)
        VALUES
        ('$program','$student','$course','$sec','$section','$semester','$year','$teacher','$course_name','admin',NOW())
    ");

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
/* ========================== UPDATE ========================== */
if(isset($_POST['update']))
{
    $id       = $_POST['sl'];
    $id_student = $_POST['id_student'];
    $course   = $_POST['course'];
    $sec      = $_POST['sec'];
    $section  = $_POST['section'];
    $semester = $_POST['semester'];
    $year     = $_POST['year'];
    $teacher  = $_POST['teacher'];

    mysqli_query($con,
    "UPDATE tb_dept_semester_offer SET
    id_student='$id_student',
    course='$course',
    sec='$sec',
    section='$section',
    semester='$semester',
    year='$year',
    teacher='$teacher'
    WHERE sl='$id'");

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}




/* ================= DELETE ================= */

if(isset($_GET['del']))
{
    $id = $_GET['del'];
    mysqli_query($con,"DELETE FROM tb_dept_semester_offer WHERE sl='$id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* ================= DATA ================= */

$students = mysqli_query($con,"SELECT DISTINCT id_student FROM tb_dept_semester_offer");
$courses  = mysqli_query($con,"SELECT * FROM coursetb");
$secs     = mysqli_query($con,"SELECT DISTINCT sec FROM tb_dept_semester_offer");
$sections = mysqli_query($con,"SELECT DISTINCT section FROM tb_dept_semester_offer");
$rows     = mysqli_query($con,"SELECT * FROM tb_dept_semester_offer ORDER BY sl DESC");

?>



<!DOCTYPE html>
<html>
<head>
<title>Open Course Enrolment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.my-font {
    font-size: 13px;
    font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
}
.navbar .navbar-nav {
    margin-left: 350px !important;
}
.nav-link{
  color: #777;
}
</style>


</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:black;">

  <div class="container-fluid">

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav" >

        <li class="nav-item">
          <a class="nav-link " href="#">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="#">About</a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="#">Academic</a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="#">Admission</a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="#">Research</a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="#">Campus</a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="#">News & Update</a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="#">Conference</a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="#">Online Admission</a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="#">Logout</a>
        </li>

      </ul>

    </div>
  </div>

</nav>






<div class="container mt-2">

<h3 class="mb-4" style="font-family: 'Trebuchet MS', Arial, Helvetica, sans-serif", align='center'>Course Offering System</h3>

<!-- ================= FORM ================= -->

<div class="card p-3 mb-4">

<form method="POST">
<?php if(!empty($editData)){ ?>
<input type="hidden" name="sl" value="<?=$editData['sl']?>">
<?php } ?>
<div class="row">

<!-- <div class="col-md-2">
<label>Program</label>
<input type="text" name="program" class="form-control">
</div> -->

<div class="col-md-2 mt-0 my-font">
<label>Year</label>

<select name="year" class="form-control my-font" required>
    <option value="">-- Select Year --</option>

    <?php
    for($i = 2026; $i <= 2050; $i++){
    ?>
        <option value="<?= $i ?>"
        <?= (!empty($editData) && $editData['year'] == $i) ? 'selected' : '' ?>>
            <?= $i ?>
        </option>
    <?php } ?>

</select>
</div>


<div class="col-md-2 my-font">
<label>Semester</label>

<select name="semester" class="form-control my-font" required>
    <option value="">-- Select Semester --</option>

    <?php
    $semesters = ["Spring", "Summer", "Fall"];

    foreach($semesters as $sem){
    ?>
        <option value="<?= $sem ?>"
        <?= (!empty($editData) && $editData['semester'] == $sem) ? 'selected' : '' ?>>
            <?= $sem ?>
        </option>
    <?php } ?>

</select>
</div>

<div class="col-md-2 my-font">
<label>Section</label>

<select name="section" class="form-control my-font" required>
    <option value="">-- Select Section --</option>

    <?php
    foreach(range('A', 'E') as $sec){
    ?>
        <option value="<?= $sec ?>"
        <?= (!empty($editData) && $editData['section'] == $sec) ? 'selected' : '' ?>>
            <?= $sec ?>
        </option>
    <?php } ?>

</select>
</div>


<div class="col-md-3 my-font">
<label>Course</label>
<select name="course" class="form-control my-font">
    <option value="">-- Select Course --</option>
<?php while($c=mysqli_fetch_assoc($courses)){ ?>
<option value="<?=$c['course_code']?>"
<?= (isset($editData['course']) && $editData['course']==$c['course_code'])?'selected':'' ?>>
<?=$c['course_code']?> - <?=$c['course_name']?>
</option>
<?php } ?>
</select>
</div>



<div class="col-md-2 my-font">
<label>Batch</label>

<input type="text" name="id_student" class="form-control my-font"
value="<?= $editData['id_student'] ?? '' ?>">
</div>



<div class="col-md-2 my-font">
<label>Program</label>

<select name="sec" class="form-control my-font" required>
    <option value="">-- Select Program --</option>

    <?php
    $programs = ["DAY", "EVE"];

    foreach($programs as $p){
    ?>
        <option value="<?= $p ?>"
        <?= (!empty($editData) && $editData['sec'] == $p) ? 'selected' : '' ?>>
            <?= $p ?>
        </option>
    <?php } ?>

</select>
</div>





<div class="col-md-2 mt-0 my-font">
<label>Teacher</label>

<select name="teacher" class="form-control my-font" required>
    <option value="">-- Select Teacher --</option>

    <?php
    $tr = mysqli_query($con, "SELECT id, name FROM teachers");

    while($r = mysqli_fetch_assoc($tr)){
    ?>
        <option value="<?= $r['name'] ?>"
        <?= (!empty($editData) && $editData['teacher'] == $r['name']) ? 'selected' : '' ?>>
            <?= $r['name'] ?>
        </option>
    <?php } ?>

</select>
</div>

</div>


<?php if(!empty($editData)){ ?>

<button type="submit" name="update" class="btn btn-primary mt-3 my-font">
    <i class="fa-solid fa-floppy-disk"></i> Update
</button>

<?php } else { ?>

<button type="submit" name="save" class="btn btn-primary mt-3 my-font">
    <i class="fa-solid fa-floppy-disk"></i> Save
</button>

<?php } ?>

<button type="reset" class="btn btn-warning mt-3 my-font">
    <i class="fa-solid fa-ban"></i> Cancel
</button>

</form>

</div>

<!-- ================= TABLE ================= -->

<div class="card p-3 my-font">
<table class="table table-bordered table-striped">

<tr>
<th>SL</th>
<!-- <th>Program</th> -->
<th>Batch</th>
<th>Course</th>
<th>Year</th> 
<th>Semester</th>
<th>Section</th>   
<th>Program</th>
<th>Teacher</th>
<th>Action</th>
</tr>

<?php while($r=mysqli_fetch_assoc($rows)){ ?>

<tr>
<td><?=$r['sl']?></td>
<!-- <td><?=$r['program']?></td> -->
<td><?=$r['id_student']?></td>
<td>
    <?=$r['course'].' - '.$r['course_name']?>
</td>
<td><?=$r['year']?></td>
<td><?=$r['semester']?></td>
<td><?=$r['section']?></td>
<td><?=$r['sec']?></td>
<td><?=$r['teacher']?></td>

<td>

<!-- EDIT -->
<a href="?edit=<?=$r['sl']?>" 
   class="btn btn-sm"
   style="padding:2px 6px; font-size:12px;">
   <i class="fa fa-edit"></i>
</a>

<!-- DELETE -->
<a href="?del=<?=$r['sl']?>" 
   class="btn btn-sm"
   style="padding:2px 6px; font-size:12px;"
   onclick="return confirm('Delete?')">
   <i class="fa fa-trash"></i>
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

 <div class="row">
                <div class="col-lg-12" style="margin-left:80px;">
                    <p>Copyright &copy; <a href="http://www.juniv.edu/" target="_blank">Eastern University</a> 2026</p>
                </div>
            </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>