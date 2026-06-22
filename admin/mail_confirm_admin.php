<?php

	include "db_Class.php";
  	$obj = new db_class();
	$obj->MySQLi();
	
	session_start(); 
	$un1=$_SESSION['username1'];
	
	$stu_id = base64_decode($_GET['id']); // grab the email & hash code from URL
	

	session_start(); 
	$_SESSION['sid']= $stu_id;

	
	$hash = $_GET['hash'];
	
	$get_offer_sl = base64_decode($_GET['srl']); // grab the srl from URL
	
/*	if($get_offer_sl != '')
	{
	$get_cc = base64_decode($_GET['cc']); // grab the srl from URL
		
	$SQL="UPDATE m07t_courseoffering SET val = 1 where sl='$get_offer_sl'";    //table name
	// die($SQL);
	$obj->sql($SQL);
	
	$remv_msg = '<br/>The Course Code '.$get_cc.' has been Removed Successfully.';
	}
*/
	$SQL="select * from m07t_studentinfo where id_student='$stu_id'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
		$id=$row['id_student'];
		$name=$row['name'];
		$stu_email=$row['email'];
		$prog=$row['program'];
		$section=$row['section'];
		$mobile=$row['cell'];
	}
	
	if($id==NULL)
	{
		die("ERROR!!!!") ;
		header("location:logout.php");
	}
	
	$SQL1="select cgpa,status from m07t_result where id_student='$id'";    //table name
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
	
	$todate=date('d-m-Y') ;
	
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
    
    <?php if($un1 != '') { ?>
    
   <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php 
		 include("re_menu.php")
		 ?>     
        <!-- /.container -->
    </nav>
    
    <?php } ?>

    <!-- Page Content -->
    <div class="container">

        <!-- Page Heading/Breadcrumbs -->
        <div class="row">
            <div class="col-lg-12">
                <h2 class="page-header">Online Course Enrolment of Student ID: <?php echo $id ; ?></h2>
            </div>
        </div>
        <!-- /.row -->

        <!-- Content Row -->
        <div class="row">
            <div class="col-lg-9">
                                
                 <div class="panel panel-default">
                
                		<span style="font-size:15px; font-weight:bold; color:#060"><?php // if($remv_msg!='') { echo $remv_msg ; } ?></span>
                        <br/><br/>
                        <!--<ol class="breadcrumb">
                    <li><span style="font-size:16px; color:#060; text-align:left"><strong>Choosen Course List &#10137;</strong></span></li>
                		</ol>-->
                        
                        <div class="panel-heading">
                        <strong>List of Course taken &#10137;</strong>
                        </div>
                        
                        <!--<div style="margin-left:30px; text-align:left"><span style="font-size:16px; color:#060"><strong>Choosen Course List &#10137;</strong></span></div>-->
                        
                    <div class="panel-body">
                    
                    <table align="center" border="1" width="100%" cellspacing="0" cellpadding="0" class="bottomBorder">
                            <tr style="font-size:14px" bgcolor="#DDDDDD">
                              <th width="6%">&nbsp;SL</th>
                              <th width="16%">&nbsp;&nbsp;Course Code</th>
							  <th width="33%">&nbsp;&nbsp;Course Name</th>
                              <th width="9%">&nbsp;&nbsp;Section</th>
                              <th width="15%">&nbsp;&nbsp;Retake Remark</th>
                        	  <th width="12%">&nbsp;&nbsp;Credit Hour</th>
                        	  <th width="9%">&nbsp;&nbsp;Action</th>
					       </tr>
                           <?php
$total_credit=0;
$SQL="select a.*,b.course_code ,b.course_name,b.credit_hrs from m07t_courseoffering a 
							JOIN m07t_course AS b ON a.course_code=b.course_code 						
							 WHERE a.id_student='$id' AND a.val != '1'" ;
		
		
	$sl=1;
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
		$offer_sl = $row['sl'];
		$course_code = $row['course_code'];
		$section = $row['section'];
		
                         
	if($sl%2=='0') { ?>
    <tr bgcolor="#F4F4F4">
 <?php } else { ?><tr><?php } ?>                             
                           <!--<tr style="font-size:14px">-->
                             <td width="6%"><?php echo $sl ; ?></td>
                              <td width="16%">&nbsp;&nbsp;<?php echo $course_code; ?></td>
							  <td width="33%">&nbsp;&nbsp;<?php echo $row['course_name']; ?></td>
                              <td width="9%">&nbsp;&nbsp;<?php echo $section; ?></td>
                              <td width="15%">&nbsp;&nbsp;<?php $retake=$row['retake'];
							  if($retake==1)
							  { echo 'Yes'; }
							  else
							  { echo 'No' ; } ?></td>
                        	  <td width="12%">&nbsp;&nbsp;<?php  echo $row['credit_hrs'];   $total_credit=$total_credit+$row['credit_hrs'] ;  ?></td>
                        	  <td width="9%">&nbsp;&nbsp;
<!--<a href="mail_confirm_admin.php?srl=<?php // echo base64_encode($offer_sl).'&cc='.base64_encode($course_code).'&id='.base64_encode($stu_id).'&hash='.$hash; ?>" onclick="return confirm('Do you really want to Remove this Course?')"><samp style="color:#F00" title="Click to Remove."><i class="glyphicon glyphicon-trash icon-white"></i></samp></a>-->


<!-- <a href="final_course_submit_remove.php?ID=<?php // echo $row['sl'] ?>&ID2=<?php // echo $row['id_student'] ?>" title="Delete" onclick="return confirm('Do you really want to Delete...?')"><samp style="color:#F00" title="Click to Remove."><i class="glyphicon glyphicon-trash icon-white"></i></samp></a>-->



                              </td>
						   </tr>
                           
        <?php $sl++; } ?>                   
                           
                          <tr bgcolor="#FFFFCC" style="font-size:15px">
                            <th colspan="2" align="left" bgcolor="#FFFFCC" scope="row">&nbsp;&nbsp;Total Credit Hours</th>
                            <th colspan="6" bgcolor="#FFFFCC" scope="row" align="left">&nbsp;&nbsp;<?php echo $total_credit; ?></th>
                          </tr>
                     </table>
                     
                     <br/>
         
    <?php if (md5("online".$id."offering") == $hash) 
		 { // check if the hash code matches // .'&s_email='.urlencode($stu_email) ?>
    <div align="center"> 
 <a href="mail_confirm_admin_save.php?actn=<?php echo base64_encode('4').'&id='.base64_encode($id); ?>" class="btn btn-success">Accept</a> &nbsp;&nbsp;
 <a href="mail_confirm_admin_save.php?actn=<?php echo base64_encode('3').'&id='.base64_encode($id); ?>" class="btn btn-info">Review</a>
    </div>       
    <?php } ?>                
                    </div>
                </div>                 
         <br/>
                
                               <!--<p>&nbsp;</p>-->
                
                <div class="panel panel-default text-center">
                
                        <div class="panel-heading">
                        <strong>   Result Status</strong>
                        </div>
                        
                    <div class="panel-body">
                    Result- <?php echo $cgpa ;  ?><br>
                    Status- <?php echo $status_result ; ?>
                    <strong><br><?php echo $remark ; ?></strong>
                    </div>
                    
                </div>
                
                
                  
 
    <p>&nbsp;</p>
    
          </div>
        <!-- /.col-lg-9 -->
          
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
                Department: <?php echo $prog ; ?><br />
				Section : <?php echo $section ; ?> <br />
				Email: <?php echo $stu_email ; ?><br/>
                Mobile: <?php echo $mobile ; ?><br/>    </p>
                     <!--   <a href="#" class="btn btn-primary">Learn More</a>-->
                    </div>
                </div>
                
                
                <a href="JavaScript:newPopup('view_completed_course.php');" class="list-group-item">* <strong>Completed Courses</strong></a>
<a href="JavaScript:newPopup('final_course_submit_view.php');" class="list-group-item">* <strong>Offered Course</strong></a>
               
<!--<a href="JavaScript:newPopup('view_completed_course.php');" class="list-group-item">Completed Courses</a>
<a href="JavaScript:newPopup('my_class_routine.php');" class="list-group-item">My Class Routine</a>
<a href="course_offer_pdf_student.php?ID=<?php // echo $id ; ?>" target="_blank" class="list-group-item"> Download PDF</a>
<a href="logout.php" class="list-group-item"><strong>LOGOUT</strong></a>-->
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

