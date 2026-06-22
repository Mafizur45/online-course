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

/* SAVE COURSE */
if(isset($_POST['save']))
{
    $course_id = $_POST['course_id'];

    $check = $obj->sql("SELECT * FROM taken_course 
                        WHERE student_id='$student_id' 
                        AND course_id='$course_id'");

    if(mysqli_num_rows($check) == 0)
    {
        $obj->sql("INSERT INTO taken_course(student_id, course_id)
                   VALUES('$student_id', '$course_id')");
    }

    header("Location: my_course_advising.php");
    exit();
}

/* COURSE LIST */
$courses = $obj->sql("SELECT * FROM tb_course");
?>

<!DOCTYPE html>
<html>
<head>
<title>Course Advising</title>

<style>
body{
    font-family:Arial;
    background: linear-gradient(135deg, #e0f7fa, #f1f8e9);
}

.card{
    width:450px;
    margin:70px auto;
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#2c3e50;
}

select{
    width:100%;
    padding:12px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
    outline:none;
    transition:0.3s;
}

select:focus{
    border-color:#28a745;
    box-shadow:0 0 8px rgba(40,167,69,0.4);
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background: linear-gradient(45deg, #28a745, #20c997);
    color:white;
    border:none;
    border-radius:8px;
    font-size:15px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.03);
}

.option-text{
    font-size:13px;
}
</style>

</head>

<body>

<div class="card">

<h2>📘 Course Advising System</h2>

<form method="post">

<select name="course_id" required>
    <option value="">-- Select Course --</option>

    <?php while($c=mysqli_fetch_assoc($courses)){ ?>

    <option value="<?php echo $c['id']; ?>">

        <?php
        echo $c['course']
        ." - ".$c['course_name']
        ." | 👨‍🏫 ".$c['teacher']
        ." | 🧩 Sec: ".$c['section'];
        ?>

    </option>

    <?php } ?>

</select>

<button type="submit" name="save">
    ✔ Add Course
</button>

</form>

</div>

</body>
</html>