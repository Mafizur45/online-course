<?php
$conn = new mysqli("localhost", "root", "", "studentinform");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* AUTO GROUP SCHEDULE */
$group_time = [
    "101" => ["Friday", "09:00am - 11:00am"],
    "102" => ["Friday", "11:15am - 01:15pm"],
    "103" => ["Friday", "03:00pm - 05:00pm"]
];

/* ================= INSERT ================= */
if(isset($_POST['save'])) {

    $group = $_POST['groupx'];
    $course = $_POST['course'];
    $section = $_POST['section'];
    $sec = $_POST['sec'];

    $room = $_POST['room'];
    $sit = $_POST['sit'];
    $dept = $_POST['dept'];

    $day = $group_time[$group][0];
    $time = $group_time[$group][1];

    $sql = "INSERT INTO tb_class_routine 
    (groupx, day, time, course, section, sec, room, sit, dept)
    VALUES 
    ('$group','$day','$time','$course','$section','$sec','$room','$sit','$dept')";

    $conn->query($sql);
}

/* ================= DELETE ================= */
if(isset($_GET['delete'])) {
    $sl = $_GET['delete'];
    $conn->query("DELETE FROM tb_class_routine WHERE sl=$sl");
    header("Location: grid_control.php");
}

/* ================= EDIT ================= */
$editData = null;
if(isset($_GET['edit'])) {
    $sl = $_GET['edit'];
    $editData = $conn->query("SELECT * FROM tb_class_routine WHERE sl=$sl")->fetch_assoc();
}

/* ================= UPDATE ================= */
if(isset($_POST['update'])) {

    $sl = $_POST['sl'];

    $group = $_POST['groupx'];
    $course = $_POST['course'];
    $section = $_POST['section'];
    $sec = $_POST['sec'];

    $room = $_POST['room'];
    $sit = $_POST['sit'];
    $dept = $_POST['dept'];

    $day = $group_time[$group][0];
    $time = $group_time[$group][1];

    $conn->query("UPDATE tb_class_routine SET 
        groupx='$group',
        day='$day',
        time='$time',
        course='$course',
        section='$section',
        sec='$sec',
        room='$room',
        sit='$sit',
        dept='$dept'
        WHERE sl=$sl");

    header("Location: grid_control.php");
}

/* ================= DROPDOWNS ================= */
$courses = $conn->query("SELECT course_code FROM coursetb");
$sections = $conn->query("SELECT DISTINCT section FROM tb_dept_semester_offer");
$secs = $conn->query("SELECT DISTINCT sec FROM tb_dept_semester_offer");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<h2 align="center">Open Course Registration System</h2>
<!-- ================= FORM ================= -->
 <h3 align="center" class="mb-4" style="font-family: 'Trebuchet MS', Arial, Helvetica, sans-serif">Class Routine</h3>
 <div class="page-wrapper">
<div class="card p-3 mb-4">

<form method="POST">

<input type="hidden" name="sl" value="<?= $editData['sl'] ?? '' ?>">

<div class="row g-2">

<!-- GROUP -->
<div class="col-md-2 my-font">
<label>Period</label>
<select name="groupx" class="form-control my-font">
    <option value="">Select</option>
    <option value="101" <?= ($editData['groupx'] ?? '')=='101'?'selected':'' ?>>101</option>
    <option value="102" <?= ($editData['groupx'] ?? '')=='102'?'selected':'' ?>>102</option>
    <option value="103" <?= ($editData['groupx'] ?? '')=='103'?'selected':'' ?>>103</option>
</select>
</div>

<!-- COURSE -->
<div class="col-md-3 my-font">
<label>Course</label>
<select name="course" class="form-control my-font">
    <option value="">Select</option>
    <?php
    $courses = $conn->query("SELECT DISTINCT course FROM tb_dept_semester_offer");
    while($c = $courses->fetch_assoc()){
    ?>
        <option value="<?= $c['course'] ?>"
        <?= ($editData['course'] ?? '')==$c['course']?'selected':'' ?>>
            <?= $c['course'] ?>
        </option>
    <?php } ?>
</select>
</div>

<!-- SECTION -->
<div class="col-md-2 my-font">
<label>Section</label>
<select name="section" class="form-control my-font">
    <option value="">Select</option>
    <?php foreach(range('A','E') as $sec){ ?>
        <option value="<?= $sec ?>"
        <?= ($editData['section'] ?? '')==$sec?'selected':'' ?>>
            <?= $sec ?>
        </option>
    <?php } ?>
</select>
</div>

<!-- PROGRAM -->
<div class="col-md-2 my-font">
<label>Program</label>
<select name="sec" class="form-control my-font">
    <option value="">Select</option>
    <?php foreach(["DAY","EVE"] as $p){ ?>
        <option value="<?= $p ?>"
        <?= ($editData['sec'] ?? '')==$p?'selected':'' ?>>
            <?= $p ?>
        </option>
    <?php } ?>
</select>
</div>

<!-- ROOM -->
<div class="col-md-2 my-font">
<label>Room</label>
<input type="text" name="room" class="form-control my-font"
value="<?= $editData['room'] ?? '' ?>">
</div>

<!-- SIT -->
<div class="col-md-2 my-font">
<label>Sit</label>
<input type="text" name="sit" class="form-control my-font"
value="<?= $editData['sit'] ?? '' ?>">
</div>

<!-- DEPT -->
<div class="col-md-2 my-font">
<label>Dept</label>
<select name="dept" class="form-control my-font">
    <option value="">Select</option>
    <?php foreach(["CSE","EEE"] as $d){ ?>
        <option value="<?= $d ?>"
        <?= ($editData['dept'] ?? '')==$d?'selected':'' ?>>
            <?= $d ?>
        </option>
    <?php } ?>
</select>
</div>

</div>

<!-- BUTTON -->
<div class="mt-3" my-font>

<?php if(!empty($editData)){ ?>
<button type="submit" name="update" class="btn btn-primary" my-font>Update</button>
<?php } else { ?>
<button type="submit" name="save" class="btn btn-success" my-font>Save</button>
<?php } ?>

<button type="reset" class="btn btn-warning" my-font>Cancel</button>

</div>

</form>

</div>

<!-- ================= TABLE ================= -->
<table border="1" align="center"  style="border-collapse: collapse; width: 100%;" class="my-font">
<tr>
    <th>SL</th>
    <th>Group</th>
    <th>Day</th>
    <th>Time</th>
    <th>Course</th>
    <th>Section</th>
    <th>Program</th>
    <th>Room</th>
    <th>Sit</th>
    <th>Dept</th>
    <th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM tb_class_routine");

while($row = $result->fetch_assoc()) {
?>
<tr>
    <td><?= $row['sl'] ?></td>
    <td><?= $row['groupx'] ?></td>
    <td><?= $row['day'] ?></td>
    <td><?= $row['time'] ?></td>
    <td><?= $row['course'] ?></td>
    <td><?= $row['section'] ?></td>
    <td><?= $row['sec'] ?></td>
    <td><?= $row['room'] ?></td>
    <td><?= $row['sit'] ?></td>
    <td><?= $row['dept'] ?></td>

    <td>

<!-- EDIT -->
<a href="?edit=<?= $row['sl'] ?>" 
   class="btn btn-sm"
   style="padding:2px 6px; font-size:12px;">
   <i class="fa fa-edit"></i>
</a>

<a href="?delete=<?= $row['sl'] ?>" 
   class="btn btn-sm"
   style="padding:2px 6px; font-size:12px;"
   onclick="return confirm('Delete?')">
   <i class="fa fa-trash"></i>
</a>

</td>
</tr>
<?php } ?>

</table>

<?php $conn->close(); ?>
</div>

<style>
table {
    border-collapse: collapse;
}

table, th, td {
    border: 1px solid black;
    padding: 6px;
}

th {
    background: #f2f2f2;
}

.page-wrapper{
    width: 65%;
    margin: 0 auto;   /* center */
}

table{
    width: 100%;
    border-collapse: collapse;
}

th, td{
    padding: 6px;
    border: 1px solid black;
}
.my-font {
    font-size: 13px;
    font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
}
</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>