<?php
	require_once('comon.php');
	//session_start(); 
	//$un=$_SESSION['username'];
	include "db_Class.php";
  	$obj = new db_class();
	$obj->MySQLi();
	
	session_start(); 
	$un1=$_SESSION['username1'];

	if($_SESSION['sid']!=NULL)
	{ $un=$_SESSION['sid']; }


	if (isset($_POST['Submit']))
	 {
	$un=$_POST['student_id'];
	session_start(); 
	$_SESSION['sid']= $un;
	 }

	$SQL="select username,program,rule from m07t_admininfo where username='$un1'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{	
		$admin_username=$row['username'];
		$adminprogram=$row['program'];	
		$rule=$row['rule'];
	}	
	
//echo $adminprogram ;
//echo $prog ;

if($un != '')
{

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
	
	if($rule=='0' && $prog!=$adminprogram)
	{
	die("Unauthorized ID") ;	
	}
	
		if($id==NULL)
	{
		die("ERROR!!!! ID Not Found") ;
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
	
}
//else
//{
//	echo 'good' ; 
//}

	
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
		url,'popUpWindow','height=500,width=700,left=225,top=100,resizable=yes,scrollbars=yes,toolbar=yes,menubar=no,location=no,directories=no,status=yes')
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
          <!--<div class="panel-heading">
         <span style="text-align:left; margin-left:20px"><strong>Search by Student ID &#10137;</strong></span>
          </div>-->
          <div class="panel-body">
          <h2>Online Course Enrolment: <?php echo $class_semester ; ?> </h2>
          <hr/>
          
           

                     
    <p><?php echo $msg ; ?></p>
    <p align="justify">&nbsp;</p>
     <table width="40%" align="center" class="bottomBorder" border="1" cellspacing="1" cellpadding="1">
      <tr>
        <td style="font-size:16px; color:#000">Result- <?php echo $cgpa ;  ?></td>
      </tr>
      <tr>
        <td style="font-size:15px; color:#000">Status- <?php echo $status_result ; ?><strong><br>
        </strong>
          <strong><?php echo $remark ; ?></strong></td>
      </tr>
    </table><br><br>
 
 
  <p>
 
  <?php

		if($status==1 || $status==3)
		{
	?>
 
 <a href="class_routine_all_search.php" class="btn btn-primary">Course Enrolment</a>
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
   <br/>
    <!--<p>&nbsp;</p>-->
                   
       	  </div>
       </div><!--End of Panel-->
       <p>&nbsp;</p>
	</div> <!--End of col-lg-9-->
    
              <div class="col-lg-3">
               <div class="list-group">
               
               <div class="panel panel-default text-center">
                    <div class="panel-heading">
                         Student Details
                    </div>
                    <div class="panel-body" align="left">
                    	<p>
                        Name:<?php echo $name ; ?><br/>
                        ID: <?php echo $id ; ?><br/>
                        Program: <?php echo $prog ; ?><br />
                        Section : <?php echo $section ; ?> <br />
                        Email: <?php echo $email ; ?><br/>
                        Mobile: <?php echo $mobile ; ?><br/>                
                       <!--<hr />-->
                       </p>
                    </div>
                    
                    
                    
                </div>
                
<a href="JavaScript:newPopup('view_completed_course.php');" class="list-group-item">* <strong>Completed Courses</strong></a>
<a href="JavaScript:newPopup('final_course_submit_view.php');" class="list-group-item">* <strong>Offered Course</strong></a>
<?php if($status == 4) { ?>
<a href="JavaScript:newPopup('my_class_routine.php');" class="list-group-item">* <strong>My Class Routine</strong></a>
<a href="course_offer_pdf_student.php?ID=<?php echo $id ; ?>" target="_blank" class="list-group-item">* <strong>Download PDF</strong></a><br />
<?php } ?>
<!--<a href="home1.php" style="color:#F00" class="list-group-item"><span style="color:#F00; font-size:16px; font-weight:bold">Home</span></a>
<a href="logout.php" style="color:#F00" class="list-group-item"><span style="color:#F00; font-size:16px; font-weight:bold">LOGOUT</span></a>   -->

               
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

