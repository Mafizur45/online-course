<?php
	require_once('comon.php');
	session_start(); 
	$un=$_SESSION['username1'];
	include "db_Class.php";
  	$obj = new db_class();
	$obj->MySQLi();

	$SQL="select * from m07t_admininfo where username='$un'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
		$username=$row['username'];
		$program=$row['program'];
		$email=$row['email'];
		$rule=$row['rule'];
	}
	
	if($username==NULL)
	{
		die("ERROR!!!!") ;
		header("location:logout.php");
	}
	
	$todate=date('d-m-Y') ;
	
	
?>
<!DOCTYPE html>
<html lang="en">

<head>

 <?php include("re_head.php") ?>
 
		<style type="text/css" title="currentStyle">
			@import "media/css/demo_page.css";
			@import "media/css/demo_table.css";
		</style>

 <script src="media/js/jquery-latest.js"></script>
 
<script type="text/javascript">
// Popup window code
function newPopup(url) {
	popupWindow = window.open(
		url,'popUpWindow','height=550,width=600,left=300,top=100,resizable=yes,scrollbars=yes,toolbar=yes,menubar=no,location=no,directories=no,status=yes')
}
</script>
<?php include("re_table_css.php") ?>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php include("re_menu.php") ?>     
        <!-- /.container -->
    </nav>

    <!-- Page Content -->
    <div class="container">

        <!-- Page Heading/Breadcrumbs -->
        <div class="row">
            <div class="col-lg-12">
            <br/>
   <span class="page-header" style="font-size:24px; color:#030; margin-left:70px">Eastern University</span>
                <br/><br/><br/>
            
                <!--<h3 class="page-header"></h3>-->
                <!--<ol class="breadcrumb">
                    <li><a href="home.php">Home</a></li>
               		<li class="active">Full Width Page</li>
                </ol>-->
            </div>
        </div>
        <!-- /.row -->

        <!-- Content Row -->
        <div class="row">
            <div class="col-lg-9">
            
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                   <span style="text-align:left; margin-left:20px"><strong>Search by Student ID &#10137;</strong></span>
                    </div>
                    <div class="panel-body">
                    
                    <form name="form1" action="home.php" target="_blank" method="post">
                    
                  <span style="font-weight:bold; font-size:15px">Student ID:</span>&nbsp;&nbsp;
                  <input type="text" name="student_id" id="student_id" tabindex="1" placeholder="Student ID" /> 
      	<span style="margin-left:30px"><input id="Submit" class="btn btn-primary" name="Submit" type="submit" value="Search" tabindex="2" /></span>
                    
                    
<!--<table class="bottomBorder" border="1">
    <tr>
        <td>Student ID</td>
        <td><label><input type="text" name="student_id" id="student_id" tabindex="1" placeholder="Student ID" /></label>
        </td>
        <td><input id="Submit" class="btn button-success" name="Submit" type="submit" value="Search" tabindex="2" /></td>
    </tr>
</table>-->
                    
                    </form>
                    
                    </div>
                </div>
 
    <p>&nbsp;</p>
          </div>
              <div class="col-lg-3">
               <div class="list-group">
               
               <div class="panel panel-default text-center">
                    <div class="panel-heading">
                         Admin Information
                      <!--  <span class="fa-stack fa-5x">
                           
                              <i class="fa fa-circle fa-stack-2x text-primary"></i>
                              <i class="fa fa-tree fa-stack-1x fa-inverse"></i>
                        </span>-->
                    </div>
                    <div class="panel-body" align="left">
                        <h4></h4>
                         <p>
                Program: <?php echo $program ; ?><br />
				Email: <?php echo $email ; ?><br/>
                    </div>
                </div>
               
               <p>
                <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('m07t_studentinfo') ; ?>" target="_blank" class="list-group-item"><strong>Add New Student</strong></a> 
                <a href="all_course_offering.php" target="_blank" class="list-group-item">All Registered Course</a>
      			
                  <a href="dept_semester_course_offer.php" target="_blank" class="list-group-item"><strong>Semester wise Course Add</strong></a>
                <a href="grid_show_semester_wise_course.php?TABLE_ID=tb_dept_semester_offer" target="_blank" class="list-group-item"><strong>Show semester wise Course</strong></a>
				
                <?php if($rule=='1')
				
				{
				?>
                <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('tb_class_routine') ; ?>" target="_blank" class="list-group-item">Class Routine</a>             	
		<a href="grid_control.php?TABLE_ID=<?php echo base64_encode('m07t_studentinfo') ; ?>" target="_blank" class="list-group-item">Student Info</a>
        <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('tb_department') ; ?>" target="_blank" class="list-group-item">Department Info</a>
       <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('m07t_course') ; ?>" target="_blank" class="list-group-item">All Course List</a>
      <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('m07t_student_stat') ; ?>" target="_blank" class="list-group-item">Student CourseOffer Status</a>
      <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('m07t_com_course') ; ?>" target="_blank" class="list-group-item">Student Complete Course</a>
      <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('m07t_courseoffering') ; ?>" target="_blank" class="list-group-item">Course Offering</a>    
      <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('m07t_result') ; ?>" target="_blank" class="list-group-item">Student Result Status</a>
      <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('m07t_limit') ; ?>" target="_blank" class="list-group-item">Section Sit Limit</a>
      
        <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('tb_course_offer_credit_limit') ; ?>" target="_blank" class="list-group-item">Department status credit Limit</a>
        
         <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('seat_information') ; ?>" target="_blank" class="list-group-item">Course Availabe Sit Information</a>        
       <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('m07t_course') ; ?>" target="_blank" class="list-group-item">Course List</a>
       <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('tb_pre_req_course') ; ?>" target="_blank" class="list-group-item">Pre-Req Course List</a>
      <a href="grid_control.php?TABLE_ID=<?php echo base64_encode('m07t_admininfo') ; ?>" target="_blank" class="list-group-item">Add Admin User</a>
    <!--  <a href="grid_control.php?TABLE_ID=<?php //echo base64_encode('department_wise_course_taken') ; ?>" target="_blank" class="list-group-item">Dept Wise Course Taken</a> -->
      
      
      
      
        <a href="grid_show_semester_wise_course.php?TABLE_ID=tb_dept_semester_offer" target="_blank" class="list-group-item"><strong>Show semester wise Course</strong></a>

<!--<a href="grid_show_semester_wise_course.php?TABLE_ID=tb_dept_semester_offer" target="_blank" class="list-group-item"><strong>Show semester wise Course</strong></a>-->      
     

                <?php	
				} 
				else 
				{
				?>
               
              
                <?php
				}
				?>
            
                <a href="logout.php" class="list-group-item">Logout</a>
                
                </p> 
               
                </div>
            </div>
        </div>
        <!-- /.row -->

        <hr>

        <!-- Footer -->
        <footer>
            <?php include("re_footer.php") ?>
        </footer>

    </div>
    <!-- /.container -->

    <!-- jQuery -->
    <!--<script src="js/jquery.js"></script>-->

    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>
<script type="text/javascript" language="javascript" src="media/js/jquery.js"></script>
    <!-- jQuery -->
   <!-- <script src="js/jquery.js"></script>-->

</body>

</html>

