<?php
include "db_Class.php";
$obj = new db_class();
$obj->MySQLi();

$obj1 = new db_class();
$obj1->MySQLi();


// To properly get the config.php file
$username = mysqli_real_escape_string($obj->conn, $_POST['username']);  // Set UserName
$password = mysqli_real_escape_string($obj->conn, $_POST['password']); // Set Password

$msg ='';

if(isset($username, $password)) 
{
    $sql="SELECT username FROM m07t_admininfo WHERE username='$username' and password='$password'";
    $result=$obj->sql($sql);
    $count=mysqli_num_rows($result);
    if($count==1){
        // Register $myusername, $mypassword and redirect to file "admin.php"
		session_start(); //Start the session
		
		$_SESSION['username1']= $username;
    
	   header("location:home1.php");
					
    }
    else {
        $msg ="<font color='red'>Wrong Username or Password. Please retry</font>";
        header("location:index.php?msg=$msg");
    }
    ob_end_flush();
}
else {
    header("location:index.php?msg=Please enter some username and password");
}
 error_reporting(0);


?>
