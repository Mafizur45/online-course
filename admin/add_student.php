<?php

$conn = new mysqli("localhost","root","","studentinform");

if($conn->connect_error){
    die("Connection Failed : ".$conn->connect_error);
}

/* ================= DELETE ================= */

if(isset($_GET['delete'])){

    $sl = $_GET['delete'];

    $row = $conn->query("
        SELECT id_student
        FROM m07t_studentinfo
        WHERE sl='$sl'
    ")->fetch_assoc();

    if($row){

        $id_student = $row['id_student'];

        $conn->query("
            DELETE FROM m07t_student_stat
            WHERE id_student='$id_student'
        ");

        $conn->query("
            DELETE FROM m07t_studentinfo
            WHERE sl='$sl'
        ");
    }

    header("Location:add_student.php");
    exit;
}

/* ================= EDIT LOAD ================= */

$editData = null;

if(isset($_GET['edit'])){

    $sl = $_GET['edit'];

    $editData = $conn->query("
        SELECT *
        FROM m07t_studentinfo
        WHERE sl='$sl'
    ")->fetch_assoc();
}

/* ================= SAVE ================= */

if(isset($_POST['save'])){
    $status = $_POST['status'];
    $name       = $_POST['name'];
    $id_student = $_POST['id_student'];
    $email      = $_POST['email'];
    $program    = $_POST['program'];
    $section    = $_POST['section'];
    $username   = $_POST['username'];
    $password   = $_POST['password'];
    $cell       = $_POST['cell'];

    $conn->query("
        INSERT INTO m07t_studentinfo
        (
            name,
            id_student,
            email,
            program,
            section,
            username,
            password,
            cell
        )
        VALUES
        (
            '$name',
            '$id_student',
            '$email',
            '$program',
            '$section',
            '$username',
            '$password',
            '$cell'
        )
    ");

    $conn->query("
        INSERT INTO m07t_student_stat
        (
            id_student,
            status
        )
        VALUES
        (
            '$id_student',
            '$status'
        )
    ");

    header("Location:add_student.php");
    exit;
}

/* ================= UPDATE ================= */

if(isset($_POST['update'])){

    $status     = $_POST['status'];
    $sl         = $_POST['sl'];
    $name       = $_POST['name'];
    $id_student = $_POST['id_student'];
    $email      = $_POST['email'];
    $program    = $_POST['program'];
    $section    = $_POST['section'];
    $username   = $_POST['username'];
    $password   = $_POST['password'];
    $cell       = $_POST['cell'];

    $old = $conn->query("
        SELECT id_student
        FROM m07t_studentinfo
        WHERE sl='$sl'
    ")->fetch_assoc();

    $old_id = $old['id_student'];

    $conn->query("
        UPDATE m07t_studentinfo SET
            name='$name',
            id_student='$id_student',
            email='$email',
            program='$program',
            section='$section',
            username='$username',
            password='$password',
            cell='$cell'
        WHERE sl='$sl'
    ");

    // 🔥 ALWAYS update status
    $conn->query("
        UPDATE m07t_student_stat
        SET status='$status'
        WHERE id_student='$id_student'
    ");

    header("Location:add_student.php");
    exit;
}
/* ================= STATUS TEXT ================= */

function statusText($status){

    switch($status){

        case 0:
            return "Contact Dept";

        case 1:
            return "Normal";

        case 2:
            return "Final Submit";

        case 3:
            return "Review From Teacher";

        case 4:
            return "Accept Teacher";

        default:
            return "";
    }
}

/* ================= LIST ================= */

$sql = "
SELECT
s.*,
st.status
FROM m07t_studentinfo s
LEFT JOIN m07t_student_stat st
ON s.id_student = st.id_student
ORDER BY s.sl DESC
";

$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html>
<head>

<meta charset="utf-8">

<title>Student Information</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

.page-wrapper{
    width:70%;
    margin:auto;
}

.my-font{
    font-size:13px;
    font-family:"Trebuchet MS", Arial, Helvetica, sans-serif;
}

table{
    width:100%;
}
.my-font {
    font-size: 13px;
    font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
}

</style>

</head>

<body>

<h2 class="mb-4" style="font-family: 'Trebuchet MS', Arial, Helvetica, sans-serif" align="center">
Student Information Management
</h2>

<div class="page-wrapper" >

<div class="card p-3 mb-4">

<form method="post">

<input type="hidden"
name="sl"
value="<?= $editData['sl'] ?? '' ?>">

<div class="row g-2">

<div class="col-md-3">
<label class="form-label my-font">Student ID</label>
<input
type="text"
name="id_student"
class="form-control my-font"
value="<?= $editData['id_student'] ?? '' ?>"
required>
</div>

<div class="col-md-3">
<label class="form-label my-font">Name</label>
<input
type="text"
name="name"
class="form-control my-font"
value="<?= $editData['name'] ?? '' ?>"
required>
</div>

<div class="col-md-3">
<label class="form-label my-font">Email</label>
<input
type="text"
name="email"
class="form-control my-font"
value="<?= $editData['email'] ?? '' ?>">
</div>

<div class="col-md-3">
<label class="form-label my-font">Program</label>

<select name="program" class="form-control my-font">

    <option value="">--Select Program--</option>

    <option value="CSE"
    <?= ($editData['program'] ?? '')=='CSE'?'selected':'' ?>>
    CSE
    </option>

    <option value="EEE"
    <?= ($editData['program'] ?? '')=='EEE'?'selected':'' ?>>
    EEE
    </option>

</select>

</div>

<div class="col-md-3">
<label class="form-label my-font">Section</label>

<select name="section" class="form-control my-font">

    <option value="">--Select Section--</option>

    <option value="DAY"
    <?= ($editData['section'] ?? '')=='DAY'?'selected':'' ?>>
    DAY
    </option>

    <option value="EVE"
    <?= ($editData['section'] ?? '')=='EVE'?'selected':'' ?>>
    EVE
    </option>

</select>

</div>

<div class="col-md-3">
<label class="form-label my-font">Username</label>
<input
type="text"
name="username"
class="form-control my-font"
value="<?= $editData['username'] ?? '' ?>">
</div>

<div class="col-md-3">
<label class="form-label my-font">Password</label>
<input
type="password"
name="password"
class="form-control my-font"
value="<?= $editData['password'] ?? '' ?>">
</div>


<div class="col-md-3 ">
    <label class="form-label my-font">Status</label>
<select name="status" class="form-control my-font">

    <option value="">--Select Status--</option>

    <option value="0" <?= (($editData['status'] ?? '')=='0')?'selected':'' ?>>
        0 - Contact Dept
    </option>

    <option value="1" <?= (($editData['status'] ?? '')=='1')?'selected':'' ?>>
        1 - Normal
    </option>

    <option value="2" <?= (($editData['status'] ?? '')=='2')?'selected':'' ?>>
        2 - Final Submit
    </option>

    <option value="3" <?= (($editData['status'] ?? '')=='3')?'selected':'' ?>>
        3 - Review From Teacher
    </option>

    <option value="4" <?= (($editData['status'] ?? '')=='4')?'selected':'' ?>>
        4 - Accept Teacher
    </option>

</select>
        </div>


<div class="col-md-3">
<label class="form-label my-font">Cell</label>
<input
type="text"
name="cell"
class="form-control my-font"
value="<?= $editData['cell'] ?? '' ?>">
</div>

</div>

<div class="mt-3">

<?php if($editData){ ?>

<button
type="submit"
name="update"
class="btn btn-primary my-font">
Update </button>

<?php } else { ?>

<button
type="submit"
name="save"
class="btn btn-success my-font">
Save </button>

<?php } ?>

<button
type="reset"
class="btn btn-warning my-font">
Cancel </button>

</div>

</form>

</div>

<table class="table table-bordered table-striped my-font">

<tr>

<th>SL</th>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Program</th>
<th>Section</th>
<th>Username</th>
<th>Password</th>
<th>Cell</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?= $row['sl'] ?></td>
<td><?= $row['id_student'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['program'] ?></td>
<td><?= $row['section'] ?></td>
<td><?= $row['username'] ?></td>
<td><?= str_repeat('*', strlen($row['password'])) ?></td>
<td><?= $row['cell'] ?></td>
<td><?= statusText($row['status']) ?></td>

<td>

<a href="?edit=<?= $row['sl'] ?>"
class="btn btn-sm "> <i class="fa fa-edit"></i> </a>

<a href="?delete=<?= $row['sl'] ?>"
class="btn btn-sm"
onclick="return confirm('Delete this student?')"> <i class="fa fa-trash"></i> </a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>

<?php
$conn->close();
?>
