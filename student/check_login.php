<?php
session_start();

include "db_Class.php";
$obj = new db_class();
$obj->MySQLi();

$username = $_POST['username'];
$password = $_POST['password'];

$username = mysqli_real_escape_string($obj->conn, $username);
$password = mysqli_real_escape_string($obj->conn, $password);

$sql = "SELECT * FROM m07t_studentinfo 
        WHERE id_student='$username' 
        AND password='$password'";

$result = $obj->sql($sql);

if(mysqli_num_rows($result) == 1)
{
    $user = mysqli_fetch_assoc($result);

    $_SESSION['username']   = $user['id_student'];
    $_SESSION['student_sl'] = $user['sl'];
    $_SESSION['name']       = $user['name'];
    $_SESSION['section']    = $user['section'];

    // OPTIONAL RULE
    if(empty($user['section']))
    {
        header("Location: forced.php");
        exit();
    }
    else
    {
        header("Location: home.php");
        exit();
    }
}
else
{
    header("Location: index.php?msg=Wrong Username or Password");
}
?>