<?php
include("db_Class.php");

$obj = new db_class();
$obj->MySQLi();

/* ========================== DELETE ========================== */
if(isset($_GET['delete']))
{
    $sl = intval($_GET['delete']);

    $sql = "DELETE FROM coursetb WHERE sl='$sl'";
    $obj->sql($sql);

    header("Location: coursetb.php");
    exit();
}

/* ========================== EDIT LOAD ========================== */
$editData = [];

if(isset($_GET['edit']))
{
    $sl = intval($_GET['edit']);

    $sql = "SELECT * FROM coursetb WHERE sl='$sl'";
    $res = $obj->sql($sql);

    $editData = mysqli_fetch_assoc($res);
}

/* ========================== INSERT ========================== */
if(isset($_POST['save']))
{
    $course_code  = $_POST['course_code'];
    $course_name  = $_POST['course_name'];
    $credit_hrs   = $_POST['credit_hrs'];
    $course_group = $_POST['course_group'];

    $sql = "INSERT INTO coursetb
    (
        course_code,
        course_name,
        credit_hrs,
        course_group
    )
    VALUES
    (
        '$course_code',
        '$course_name',
        '$credit_hrs',
        '$course_group'
    )";

    $obj->sql($sql);

    header("Location: coursetb.php");
    exit();
}

/* ========================== UPDATE ========================== */
if(isset($_POST['update']))
{
    $sl           = $_POST['sl'];
    $course_code  = $_POST['course_code'];
    $course_name  = $_POST['course_name'];
    $credit_hrs   = $_POST['credit_hrs'];
    $course_group = $_POST['course_group'];

    $sql = "UPDATE coursetb SET
            course_code='$course_code',
            course_name='$course_name',
            credit_hrs='$credit_hrs',
            course_group='$course_group'
            WHERE sl='$sl'";

    $obj->sql($sql);

    header("Location: coursetb.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Course Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    font-family:Arial;
}

h3{
    text-align:center;
}

.my-font{
    font-size:13px;
    font-family:"Trebuchet MS", Arial, Helvetica, sans-serif;
}

table{
    border-collapse:collapse;
    width:90%;
    margin:auto;
}

th,td{
    border:1px solid #ccc;
    padding:8px;
    text-align:left;
}

th{
    background:#f5f5f5;
}
</style>
</head>

<body>

<h3>Course Entry into the System</h3>

<div class="container mt-2 my-font">
<div class="card p-2">

<form method="post">

<?php if(!empty($editData)){ ?>
    <input type="hidden" name="sl" value="<?php echo $editData['sl']; ?>">
<?php } ?>

<div class="row">

<div class="col-md-3">
    <label>Course Code</label>
    <input type="text"
           name="course_code"
           class="form-control my-font"
           value="<?php echo $editData['course_code'] ?? ''; ?>"
           required>
</div>

<div class="col-md-3">
    <label>Course Name</label>
    <input type="text"
           name="course_name"
           class="form-control my-font"
           value="<?php echo $editData['course_name'] ?? ''; ?>"
           required>
</div>

<div class="col-md-3">
    <label>Credit Hours</label>
    <input type="text"
           name="credit_hrs"
           class="form-control my-font"
           value="<?php echo $editData['credit_hrs'] ?? ''; ?>">
</div>

<div class="col-md-3">
    <label>Course Group</label>
    <input type="text"
           name="course_group"
           class="form-control my-font"
           value="<?php echo $editData['course_group'] ?? ''; ?>">
</div>

<div class="col-md-12 mt-3 text-center">

<?php if(!empty($editData)){ ?>

<button type="submit"
        name="update"
        class="btn btn-primary my-font">
    UPDATE
</button>

<?php } else { ?>

<button type="submit"
        name="save"
        class="btn btn-success my-font">
    SAVE
</button>

<?php } ?>

<button type="reset"
        class="btn btn-warning my-font">
    CANCEL
</button>

</div>

</div>

</form>

</div>
</div>

<br>

<h3>Course List</h3>

<table class="my-font">

<tr>
    <th>SL</th>
    <th>Course Code</th>
    <th>Course Name</th>
    <th>Credit Hours</th>
    <th>Course Group</th>
    <th width="120">Action</th>
</tr>

<?php
$list = $obj->sql("SELECT * FROM coursetb ORDER BY sl DESC");

while($row = mysqli_fetch_assoc($list))
{
?>
<tr>

    <td><?php echo $row['sl']; ?></td>
    <td><?php echo $row['course_code']; ?></td>
    <td><?php echo $row['course_name']; ?></td>
    <td><?php echo $row['credit_hrs']; ?></td>
    <td><?php echo $row['course_group']; ?></td>

    <td>

        <a href="?edit=<?php echo $row['sl']; ?>"
           class="btn  btn-sm">
            <i class="fa fa-edit"></i>
        </a>

        <a href="?delete=<?php echo $row['sl']; ?>"
           class="btn btn-sm"
           onclick="return confirm('Are you sure?')">
            <i class="fa fa-trash"></i>
        </a>

    </td>

</tr>
<?php
}
?>

</table>

</body>
</html>