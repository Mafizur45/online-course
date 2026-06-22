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
<h2 align='center'>Admin Panel</h2>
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
  <!-- <span class="page-header" style="font-size:24px; color:#030; margin-left:70px", align='center'>Admin Panel</span> -->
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
         <!--   <div class="col-lg-10">
            
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                   <span style="text-align:left; margin-left:20px"><strong>Search by Student ID &#10137;</strong></span>
                    </div>
                    <div class="panel-body">
                    
                    <form name="form1" action="home.php" target="_blank" method="post">
                    
                  <span style="font-weight:bold; font-size:15px">Student ID:</span>&nbsp;&nbsp;
                  <input type="text" name="student_id" id="student_id" tabindex="1" placeholder="Student ID" /> 
      	<span style="margin-left:30px"><input id="Submit" class="btn btn-primary" name="Submit" type="submit" value="Search" tabindex="2" /></span>
                    
                    
                    </form>
                    
                    </div>
                </div>
 
    <p>&nbsp;</p>
          </div>  -->
		  <div class="col-lg-3">
		  <div class="panel panel-default">
		  		  <div class="panel-heading  text-center">
                   <span style="text-align:left; margin-left:20px"><strong>Reports</strong></span>
                    </div>
			<div class="list-group  text-left">
                <p>
		<a href="grid_control_report_CourseList.php?TABLE_ID=<?php echo base64_encode('coursetb') ; ?>" target="_blank" class="list-group-item">All Course List</a>
		<!--<a href="grid_control_report.php?TABLE_ID=<?php echo base64_encode('seat_information') ; ?>" target="_blank" class="list-group-item">Course Availabe Sit Information</a>        -->
        <a href="grid_control_report.php?TABLE_ID=<?php echo base64_encode('tb_pre_req_course') ; ?>" target="_blank" class="list-group-item">Pre-Req Course List</a>
        <!--<a href="adminview.php?TABLE_ID=<?php echo base64_encode('tb_pre_req_course') ; ?>" target="_blank" class="list-group-item">Course Reports</a> -->
		<!-- <a href="grid_control_report.php?TABLE_ID=<?php echo base64_encode('tb_department') ; ?>" target="_blank" class="list-group-item">Department Reports</a> -->
		<a href="grid_control_report_seat.php?TABLE_ID=<?php echo base64_encode('m07t_limit') ; ?>" target="_blank" class="list-group-item">Seat Limit</a>
		<a href="grid_control_report_credit_limit.php?TABLE_ID=<?php echo base64_encode('tb_course_offer_credit_limit') ; ?>" target="_blank" class="list-group-item">Statuswise Credit Limit</a>
		<a href="grid_control_report_StuList.php?TABLE_ID=<?php echo base64_encode('m07t_studentinfo') ; ?>" target="_blank" class="list-group-item">Student Information</a>
        <a href="grid_control_report_student_stat.php?TABLE_ID=<?php echo base64_encode('m07t_student_stat') ; ?>" target="_blank" class="list-group-item">Student Course Advising Status</a>
		<a href="grid_control_report_result.php?TABLE_ID=<?php echo base64_encode('m07t_result') ; ?>" target="_blank" class="list-group-item">Student Result Status</a>
		<a href="grid_control_report_admin.php?TABLE_ID=<?php echo base64_encode('m07t_admininfo') ; ?>" target="_blank" class="list-group-item">Admin User Information</a>
        <a href="grid_control_report_course_student.php?TABLE_ID=<?php echo base64_encode('m07t_admininfo') ; ?>" target="_blank" class="list-group-item">Total Student Information</a>

		   
				</p>
		</div>
		</div>
		</div>
		<div class="col-lg-4">
            
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                   <span style="text-align:left; margin-left:20px"><strong>Admin Information</strong></span>
                    </div>
                    <div class="panel-body">
                    Program: <?php echo $program ; ?><br />
				    Email: <?php echo $email ; ?><br/>
                    </div>
		        </div>
		</div>
              <div class="col-lg-3">
		  <div class="panel panel-default">
		  		  <div class="panel-heading  text-center">
                   <span style="text-align:center; margin-left:20px"><strong>Operations</strong></span>
                    </div>
			<div class="list-group  text-right">
                <p>
        <a href="add_student.php?TABLE_ID=<?php echo base64_encode('tb_department') ; ?>" target="_blank" class="list-group-item">Student Registration</a>         
        <a href="coursetb.php?TABLE_ID=<?php echo base64_encode('tb_department') ; ?>" target="_blank" class="list-group-item">Course Incorporation</a>
		<a href="grid_show_semester_wise_course.php?TABLE_ID=<?php echo base64_encode('tb_dept_semester_offer') ; ?>" target="_blank" class="list-group-item">Semester Wise Course Offering</a>
		<a href="grid_control.php?TABLE_ID=<?php echo base64_encode('tb_class_routine') ; ?>" target="_blank" class="list-group-item">Class Routine Setup</a>
		<a href="all_course_offering.php" target="_blank" class="list-group-item">Approval of Registered Course</a>
      	
		          
                </p> 
               
                </div>
				
            </div>
        </div>
		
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

