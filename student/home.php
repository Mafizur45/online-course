<?php
	require_once('comon.php');
	session_start(); 
	$un=$_SESSION['username'];
	include "db_Class.php";
  	$obj = new db_class();
	$obj->mysqli();

	$SQL="select * from m07t_studentinfo where id_student='$un'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
		$id=$row['id_student'];
		$name=$row['name'];
		$email=$row['email'];
		$prog=$row['program'];
		$section=$row['section'];
		$mobile=$row['cell'];
	}
	
	if($id==NULL)
	{
		die("ERROR!!!!") ;
		header("location:logout.php");
	}
	
//	include("common_login_check.php"); 

	$SQL="select status from m07t_student_stat where id_student='$un'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
	$status=$row['status'];				
	}
	

	$SQL1="select cgpa,status from m07t_result where id_student='$un'";    //table name
	$results1 = $obj->sql($SQL1);
	while($row1 = mysqli_fetch_array($results1))
	{
	$offer_status=$row1['status'];
	$cgpa=$row1['cgpa'];
	}
	
	$SQL1="select status_result,remark from tb_course_offer_credit_limit where dept='$prog' AND status_result='$offer_status'";    //table name
	$results1 = $obj->sql($SQL1);
	while($row2 = mysqli_fetch_array($results1))
	{
	$status_result=$row2['status_result'];
	$remark=$row2['remark'];
	}
	
	/*
if($offer_status=='Probation')
	{
	$result_status='1';	
	$offer_status_msg="You can take 10.5 Credit (Only D and F grade course)" ;
	}
	if($offer_status=='Dismiss')
	{
	$result_status='1';
	$offer_status_msg="You can take 8.5 Credit (Only D and F grade course)" ;
	}
	if($offer_status=='Suspension')
	{
$result_status='1';
	$offer_status_msg="You can take 8.5 Credit (Only D and F grade course)" ;
	}
	if($offer_status=='Good')
	{
	$result_status='0';
	$offer_status_msg="You can take 8.5 Credit (Only D and F grade course)" ;
	}	
	if($offer_status=='Excellent')
	{
	$result_status='0';
	}
	if($offer_status==NULL)
	{
	$result_status='1';
	}
	
	*/
	
	$todate=date('d-m-Y') ;
	
//	die ($todate) ;
	
//login_status



/*	$SQL1="select count(*) as login_status from m07t_department_login_time where date='$todate' AND dept='$prog'";    //table name
	$results1 = $obj->sql($SQL1);
	while($row1 = mysqli_fetch_array($results1))
	{
	$login_status=$row1['login_status'];				
	}

*/

//	die($login_status) ;
//	if($login_status=='1')
//	{
//		$status_login='1' ;
//	}
	
?>
<!DOCTYPE html>
<html lang="en">

<head>

 <?php include("re_head.php") ?>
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
                <h1 class="page-header" align="center" style="color:#0000ff">Open Course Enrolment: <?php echo $class_semester ; ?> 
                  <!--  <small>Subheading</small>-->
                </h1>
                <ol class="breadcrumb">
                    <li><a href="home.php">Home</a>
               <!--     </li>
                    <li class="active">Full Width Page</li>-->
                </ol>
            </div>
        </div>
        <!-- /.row -->

        <!-- Content Row -->
        <div class="row">
            <div class="col-lg-9">
                <p> The Class Schedule for <?php echo $class_semester ; ?> will be available at midnight on <?php echo  $start_date ; ?> at  It will remain available till <?php echo  $end_date ; ?> mid night. All registered Eastern University students are required to enroll in courses for <?php echo $class_semester ; ?> by <?php echo $end_date ; ?> mid night through the following procedure:</p>
                
                 <br />
      <br />
      1. Click Course Enrolment.<br />
      2. Choose the course/courses from the Class Schedule.<br />
      3. If you are under Probation, Suspension, Dismissal list, you can take maximum 8-12 credit hours, not only that first you have to select your completed course/courses in which you got D or F.<br />
      4. If you cannot choose course/courses, contact your Department or College immediately for resolution of the problem.<br />
    <!--  5. Those who will select retake course, they must select section name with number. Like ENG 101 A1, MAT 107 B1, CSC 103. -->
      
       
      5. For System related problem <a href="mailto:course@easternuni.edu.bd?Subject=Open Course Registration Problem" target="_top">course@easternuni.edu.bd</a>
    </p>
    <p align="justify"><strong>Note:</strong></p>
    <p align="justify">1. Without enrolling in classes of a course, you cannot study that course for <?php echo $class_semester ; ?>.<br />
      2. This is the beginning of Open Course Offering Process in the university and you should contact the Department/College Office for resolving any problem.</p>                 
                                  
         
                
                                <p><?php echo $msg ; ?></p>
                
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                   <strong>   Result Status</strong>
                    </div>
                    <div class="panel-body">
                        Result- <?php echo $cgpa ;  ?>
    <br>
Status- <?php echo $status_result ; ?><strong><br>

<?php echo $remark ; ?>
        </strong>

                    </div>
                </div>
                
                
                  
 
 <p>
 
  <?php

		if($status==1 || $status==3)
		{
	?>
 
 <a href="class_routine_all_search.php" class="btn btn-primary" target="_blank">Course Enrolment</a>
<br />
   <?php
		}
		else if($status==0)
		{
		?>
	<p><span style="font-size:15px; color:#F00; font-weight:bold">Contact With your Coordinator</span></p>
     <?php
		}
		else if($status==2)
		{
		?>
	  <p><span style="font-size:15px; color:#F00; font-weight:bold">Course Offering is pending for Review by Department.</span></p>
	 <?php
		}
		else if($status==4)
		{
		?>
	  <p><span style="font-size:15px; color:#060; font-weight:bold">Course Offering <?php echo $class_semester ; ?> Completed</span></p>
        <?php
        }
		
		
		
		/*else if($status==3)
		{
		?>
        <p>You are UNREGISTERED .</p>
        <?php
        }*/
?>
    <p>&nbsp;</p>
          </div>
              <div class="col-lg-3">
               <div class="list-group">
               
               <div class="panel panel-default text-center">
                    <div class="panel-heading">
                         Student Information
                      <!--  <span class="fa-stack fa-5x">
                           
                              <i class="fa fa-circle fa-stack-2x text-primary"></i>
                              <i class="fa fa-tree fa-stack-1x fa-inverse"></i>
                        </span>-->
                    </div>
                    <div class="panel-body" align="left">
                        <h4></h4>
                         <p>  Name:<?php echo $name ; ?><br/>
                ID: <?php echo $id ; ?><br/>
                Program: <?php echo $prog ; ?><br />
				Section : <?php echo $section ; ?> <br />
				Email: <?php echo $email ; ?><br/>
                Mobile: <?php echo $mobile ; ?><br/>    </p>
                     <!--   <a href="#" class="btn btn-primary">Learn More</a>-->
                    </div>
                </div>
<a href="JavaScript:newPopup('view_completed_course.php');" class="list-group-item">Completed Courses</a>
<a href="JavaScript:newPopup('view_pre_req_course.php');" class="list-group-item"> View Pre-Requisite course</a>
 <a href="JavaScript:newPopup('my_class_routine.php');" class="list-group-item">My Class Routine</a>
 <!-- <a href="JavaScript:newPopup('my_course_advising.php');" class="list-group-item">Course Advising</a> -->
<!--<a href="course_offer_pdf_student.php?ID=<?php echo $id ; ?>" target="_blank" class="list-group-item"> Download PDF</a>-->
<?php if($status == 4) { ?>

<?php } ?>
<!--<a href="logout.php" class="list-group-item"><strong>LOGOUT</strong></a>-->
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
    <script src="js/jquery.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>

</body>

</html>

