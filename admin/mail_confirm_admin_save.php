<?php

	include "db_Class.php";
  	$obj = new db_class();
	$obj->MySQLi();
	
	$get_id = base64_decode($_GET['id']); 
	$get_actn = base64_decode($_GET['actn']); 
	//$get_s_email = urldecode($_GET['s_email']); 
	
	$SQL="select * from m07t_studentinfo where id_student='$get_id'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
		$name=$row['name'];
		$stu_email=$row['email'];
		$prog=$row['program'];
		$section=$row['section'];
		$mobile=$row['cell'];
	}


	if($get_actn == 4) $action = 'Accepted';
	if($get_actn == 3) $action = 'Forwarded for Review';
	
	$SQL="UPDATE m07t_student_stat SET status = '$get_actn' where id_student='$get_id'";    //table name
	// die($SQL);
	$obj->sql($SQL);
		
//	require("send_mail_student.php");
	
	//Need to work for send mail to student. 
	
	// $todate=date('d-m-Y') ;
	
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
         <?php // include("re_menu.php") ?>     
        <!-- /.container -->
    </nav>

    <!-- Page Content -->
    <div class="container">

        <!-- Page Heading/Breadcrumbs -->
       <!-- <div class="row">
            <div class="col-lg-12">
                <h2 class="page-header">Online Course Enrolment of Student ID: <?php // echo $stu_id ; ?></h2>
            </div>
        </div>-->
        <!-- /.row -->

        <!-- Content Row -->
        <br/><br/><br/>
        <div class="row">
        
            <div class="col-lg-9">
                                
              <div class="panel panel-default text-center">
                
                    <div class="panel-heading">
                    <strong>   Online Course Enrolment of Student ID: <?php echo $get_id ; ?></strong>
                    </div>
                    
                    <div class="panel-body">
                    <span style="font-size:16px; color:#060; font-weight:bold">Thank You !!!<br/></span>
                <h5 align="center"><strong><?php echo $msg ; ?></strong></h5>
                <p align="center">Please <em><strong>close</strong></em> the browser tab</p>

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
				Email: <?php echo $email ; ?><br/>
                Mobile: <?php echo $mobile ; ?><br/>    </p>
                     <!--   <a href="#" class="btn btn-primary">Learn More</a>-->
                    </div>
                </div>
               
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
