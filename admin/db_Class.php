<?php

error_reporting(E_ALL ^ (E_NOTICE | E_WARNING | E_DEPRECATED));

$start_date = 'Jun 15, 2026';
$end_date = 'Jun 25, 2026';
$class_semester = 'Summer-2026';

$DBHOST = 'localhost';
$DBUSER = 'root';
$DBPASS = ''; // Use your actual database password here
$DBDB = 'studentinform';

class db_class
{
    // MySQLi Property
    var $conn;
    var $result;

    ################################   DO NOT CHANGE   #################################

    // MySQLi Method

    // Connect to the Server
    function MySQLi($host = "localhost", $user = "root", $pass = "", $db = "studentinform")
    {
        $this->conn = mysqli_connect($host, $user, $pass, $db,3306) or die(mysqli_connect_error());
        $this->select_db($db);
    }

    // Connect to the database
    function select_db($db)
    {
        mysqli_select_db($this->conn, $db) or die(mysqli_error($this->conn));
    }

    // Generate Query
    function sql($SQL)
    {
        $this->result = mysqli_query($this->conn, $SQL) or die('SQL Error<br>' . $SQL . ' ' . mysqli_error($this->conn));
        return $this->result;
    }
}

?>
