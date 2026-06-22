<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once('comon.php');
include "db_Class.php";

$obj = new db_class();
$obj->MySQLi();

$un = $_SESSION['username'];

$id = "";
$name = "";
$email = "";
$prog = "";
$section = "";
$mobile = "";

$SQL = "SELECT * FROM m07t_studentinfo WHERE id_student='$un'";
$results = $obj->sql($SQL);

while($row = mysqli_fetch_array($results))
{
    $id       = $row['id_student'];
    $name     = $row['name'];
    $email    = $row['email'];
    $prog     = $row['program'];
    $section = $row['section'];
    $mobile   = $row['cell'];
}

$result = "nc";
$course_code_retake = "";
$max_grade = "";

if (
    isset($_GET['ID1']) &&
    isset($_GET['ID2']) &&
    isset($_GET['ID3']) &&
    isset($_GET['ID4'])
)
{
  	$section = base64_decode($_GET['ID1']);
    $course_id = base64_decode($_GET['ID2']);
    $group = $_GET['ID3'];
    $special_status = base64_decode($_GET['ID4']);
	
//echo "Course: $course_id, Section: $section, Program: $prog";

    $conn = mysqli_connect($DBHOST, $DBUSER, $DBPASS, $DBDB,3306);

    if(!$conn)
    {
        die("Database Connection Failed : " . mysqli_connect_error());
    }

    $section = mysqli_real_escape_string($conn, $section);
    $course_id = mysqli_real_escape_string($conn, $course_id);
    $group = mysqli_real_escape_string($conn, $group);
    $special_status = mysqli_real_escape_string($conn, $special_status);

    // Already Taken Check
    $SQL_ck = "
        SELECT COUNT(*) as total
        FROM m07t_courseoffering
        WHERE id_student='$id'
        AND course_code='$course_id'
        AND val!='1'
    ";

    $results_ck = mysqli_query($conn, $SQL_ck);

    if(!$results_ck)
    {
        die(mysqli_error($conn));
    }

    $row_ck = mysqli_fetch_assoc($results_ck);

    if($row_ck['total'] > 0)
    {
        die('SORRY!!!! You already took this Course.');
    }

    // Pre-Requisite Check
    $SQL_pre = "
        SELECT COUNT(pre_req_code) as num
        FROM tb_pre_req_course
        WHERE course_code='$course_id'
        AND dept='$prog'
        AND pre_req_code!=''
        AND pre_req_code NOT IN
        (
            SELECT course_code
            FROM m07t_com_course
            WHERE id_student='$id'
        )
    ";

    $results_pre = mysqli_query($conn, $SQL_pre);

    if(!$results_pre)
    {
        die(mysqli_error($conn));
    }

    $row_pre = mysqli_fetch_assoc($results_pre);

    if($row_pre['num'] > 0)
    {
        die('SORRY!!!! Pre-Requisite Course not completed.');
    }

    // Department Seat Check
    $SQL4 = "
        SELECT seat
        FROM m07t_limit
        WHERE course_code='$course_id'
        AND program='$prog'
        AND sec='$section'
    ";

    $results4 = mysqli_query($conn, $SQL4);

    if(!$results4)
    {
        die(mysqli_error($conn));
    }

    $row4 = mysqli_fetch_assoc($results4);

    $total_seat = isset($row4['seat']) ? $row4['seat'] : 0;

    $SQL5 = "
        SELECT COUNT(*) as pv_course
        FROM m07t_courseoffering
        WHERE course_code='$course_id'
        AND sec LIKE '$section'
        AND program='$prog'
        AND val!='1'
    ";

    $results5 = mysqli_query($conn, $SQL5);

    if(!$results5)
    {
        die(mysqli_error($conn));
    }

    $row5 = mysqli_fetch_assoc($results5);

    if($total_seat == 0)
    {
        die('SORRY!!!! No seat assigned.');
    }

    if($total_seat <= $row5['pv_course'])
    {
        die('SORRY!!!! Department seat full.');
    }

    // Section Seat Check
    $SQL6 = "
        SELECT sit
        FROM tb_class_routine
        WHERE course='$course_id'
        AND section LIKE '$section'
    ";

    $results6 = mysqli_query($conn, $SQL6);

    if(!$results6)
    {
        die(mysqli_error($conn));
    }

    $row6 = mysqli_fetch_assoc($results6);

    $section_sit = isset($row6['sit']) ? $row6['sit'] : 0;

    $SQL1 = "
        SELECT COUNT(sl) as pv
        FROM m07t_courseoffering
        WHERE course_code='$course_id'
        AND section='$section'
        AND val!='1'
    ";

    $results1 = mysqli_query($conn, $SQL1);

    if(!$results1)
    {
        die(mysqli_error($conn));
    }

    $row12 = mysqli_fetch_assoc($results1);

    if($section_sit <= $row12['pv'])
    {
        die('SORRY!!!! Section seat filled up.');
    }

    // Course Group Check
    $SQL11 = "
        SELECT course_group
        FROM coursetb
        WHERE course_code='$course_id'
        AND course_group!=''
    ";

    $results11 = mysqli_query($conn, $SQL11);

    if(!$results11)
    {
        die(mysqli_error($conn));
    }

    $row11 = mysqli_fetch_assoc($results11);

    $course_group = isset($row11['course_group']) ? $row11['course_group'] : "";

    if($course_group != "")
    {
        $SQL_group = "
            SELECT a.course_group
            FROM coursetb a
            INNER JOIN m07t_courseoffering b
            ON a.course_code=b.course_code
            WHERE a.course_group='$course_group'
            AND b.id_student='$id'
            AND b.val!='1'
        ";

        $results_group = mysqli_query($conn, $SQL_group);

        if(mysqli_num_rows($results_group) > 0)
        {
            die('SORRY!!!! Same group course already taken.');
        }
    }

    // Conflict Check
    $cous = array();
    $coux = array();

    $SQL_groupx = "
        SELECT groupx
        FROM tb_class_routine
        WHERE course='$course_id'
        AND section='$section'
    ";

    $results_groupx = mysqli_query($conn, $SQL_groupx);

    while($row = mysqli_fetch_assoc($results_groupx))
    {
        $cous[] = $row['groupx'];
    }

    $SQL_taken = "
        SELECT course_code,section
        FROM m07t_courseoffering
        WHERE id_student='$id'
        AND val!='1'
    ";

    $results_taken = mysqli_query($conn, $SQL_taken);

    while($row = mysqli_fetch_assoc($results_taken))
    {
        $taken_course = $row['course_code'];
        $taken_section = $row['section'];

        $SQL_conflict = "
            SELECT groupx
            FROM tb_class_routine
            WHERE course='$taken_course'
            AND section='$taken_section'
        ";

        $results_conflict = mysqli_query($conn, $SQL_conflict);

        while($row2 = mysqli_fetch_assoc($results_conflict))
        {
            $coux[] = $row2['groupx'];
        }
    }

    $conf = array_intersect($cous, $coux);

    if(!empty($conf))
    {
        $result = "c";

        echo "<font color='red' size='4'>Conflict</font>";
    }
    else
    {
        $result = "nc";

        echo "<font color='green' size='4'>No Conflict</font>";
    }

    echo "<br/>";
    echo "Already Taken = ".$row12['pv']." Persons";

    // Retake Check
    $SQL3 = "
        SELECT course_code, MIN(grade) as grade
        FROM m07t_com_course
        WHERE course_code='$course_id'
        AND id_student='$id'
    ";

    $results3 = mysqli_query($conn, $SQL3);

    while($row1 = mysqli_fetch_assoc($results3))
    {
        $course_code_retake = $row1['course_code'];
        $max_grade = $row1['grade'];
    }
}

?>

<style type="text/css">

table.bottomBorder {
    border-collapse: collapse;
}

table.bottomBorder td,
table.bottomBorder th {
    border-bottom:1px dotted black;
    padding:5px;
    font-size:12px;
    font-family:"Trebuchet MS", Arial, Helvetica, sans-serif;
}

table {
    box-shadow: 1px 1px 1px 2px #999;
}

</style>

<br/>
<hr/>

Name: <?php echo $name; ?><br/>
ID: <?php echo $id; ?><br/>
Department: <?php echo $prog; ?><br/>
Section: <?php echo $section1; ?><br/>
Email: <?php echo $email; ?><br/>
Mobile: <?php echo $mobile; ?><br/>

<hr/>

<?php if($result == 'nc') { ?>

<form action="final_course_submit.php" method="post">

<table align="center" width="60%" border="1" cellspacing="0" cellpadding="0" class="bottomBorder">

<tr>
<th>Student ID</th>
<th>
<?php echo $id; ?>
<input name="id" type="hidden" value="<?php echo $id; ?>" />
</th>
</tr>

<tr>
<th>Course ID</th>
<th>
<?php echo $course_id; ?>
<input name="course_id" type="hidden" value="<?php echo $course_id; ?>" />
</th>
</tr>

<tr>
<th>Section</th>
<td align="center">
<?php echo $section; ?>
<input name="section" type="hidden" value="<?php echo $section; ?>" />
<input name="special_status" type="hidden" value="<?php echo $special_status; ?>" />
</td>
</tr>

<tr>
<th>Shift</th>
<td align="center">
<?php echo $section1; ?>
<input name="shift" type="hidden" value="<?php echo $section1; ?>" />
<input name="program" type="hidden" value="<?php echo $prog; ?>" />
<input name="conflict" type="hidden" value="<?php echo $result; ?>" />
</td>
</tr>

<tr>
<th>Retake</th>
<td align="center">

<?php

if($course_code_retake != NULL)
{
?>

<label>
Yes
<input type="radio" name="retake" value="1" checked="checked" />
</label>

<?php
}
else
{
?>

<label>
Yes
<input type="radio" name="retake" value="1" />
</label>

<label>
No
<input type="radio" name="retake" value="0" checked="checked" />
</label>

<?php
}
?>

</td>
</tr>

<tr>
<th>&nbsp;</th>
<td align="center">

<input
type="submit"
name="Submit"
value="Submit"
onclick="return confirm('Do you really want to take <?php echo $course_id; ?> , Section <?php echo $section; ?> ?')"
/>

</td>
</tr>

</table>

</form>

<?php
}
else
{
    echo "<br/><font color='red'>Conflict Found. Please try another section.</font>";
}
?>