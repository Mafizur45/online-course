<?php
	require_once('comon.php');
	session_start(); 
	$un1=$_SESSION['username1'];
	include "db_Class.php";
  	$obj = new db_class();
	$obj->MySQLi();
	
	if($_SESSION['sid']!=NULL)
	{ $un=$_SESSION['sid']; }

	$SQL="select * from m07t_admininfo where username='$un1'";    //table name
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
		header("location:logout.php");
		die("ERROR!!!!") ;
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
                <h1 class="page-header">Class Routine of <?php echo $class_semester ; ?> 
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
            
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                   <strong>   Showing Class Routine of <?php echo $class_semester; ?> &#10137;</strong>
                    </div>
                    <div class="panel-body">
                        <table width="100%" cellpadding="0" cellspacing="0" border="1" class="draggable sortable bottomBorder" id="example" style="padding:5px">
                        <thead>
                            <tr style="color:#000">
                              <th scope="col" style="color:#000">Serial</th>
                              <th scope="col" style="color:#000">Group</th>
                              <th scope="col" style="color:#000">Day</th>
                              <th scope="col" style="color:#000">Time</th>
                              <th scope="col" style="color:#000">Room</th>
                              <th scope="col" style="color:#000">Course</th>
                              <th scope="col" style="color:#000">Section</th>
                              <th scope="col" style="color:#000">Day/Eve</th>
                            </tr>

                           <tr style="color:#000">
                                <td class="align-center"><input type="hidden" name="Serial" value="Serial" class="search_init" /></td>
                                <td style="padding-left:5px"><input name="Group" type="text" class="search_init" size="8" id="Group" value="Group" /></td>
                                <td style="padding-left:5px"><input name="Day" type="text" class="search_init" size="8" id="Day" value="Day" /></td>
                                <td style="padding-left:5px"><input type="text" name="Time" value="Time" size="8" class="search_init" /></td>
                                <td><input type="text" size="6" name="Room" value="Room" class="search_init" /></td>
                                <td><input type="text" name="Course" size="6" value="Course" class="search_init" /></td>
                                <td><input type="text" name="Section" size="6"  value="Section" class="search_init" /></td>
                                <td><input type="text" name="Day/Eve" size="6" value="Day/Eve" class="search_init" /></td>
                           </tr>
                          
                        </thead>
                        <tbody>
                        <?php
$SQL="select * from tb_class_routine Order by groupx ASC";    //table name
$sl=1 ;
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	
				
                {

	?>
                        <tr style="color:#000">
                         <td class="align-center"><?php echo $sl ; ?></td>
                         <td><?php echo $row['groupx'] ; ?></td>
							<td><?php echo $row['day'] ; ?></td>
							<td><?php echo $row['time'] ; ?></td>
							<td><?php echo $row['room'] ; ?></td>
							<td><?php echo $row['course'] ; ?></td>
							<td><?php echo $row['section'] ; ?></td>
							<td><?php echo $row['sec'] ; ?></td>
                          <!-- <td><a href="content_type_update.php?ID=<?php // echo $row['sl'] ; ?>" class="table-icon edit" title="Edit"></a>
							
							<a href="content_type_subimage.php?ID=<?php // echo $row['sl'] ; ?>" class="table-icon archive" title="Add sub Image"></a>
                            <a href="content_type_show.php?ID=<?php // echo $row['sl'] ; ?>&IMAGE=../uploadimage/<?php // echo $row['image'] ; ?>" onclick="return confirm('Are you sure you want Delete?')" class="table-icon delete" title="Delete"></a> </td>-->
                            <?php  ?>
                            <?php  ?>
                          <!--
                                <td>
								<a href="http://kilab.pl/simpleadmin/#" class="table-icon edit" title="Edit"></a>
								<a href="http://kilab.pl/simpleadmin/#" class="table-icon archive" title="Archive"></a>
								<a href="http://kilab.pl/simpleadmin/#" class="table-icon delete" title="Delete"></a>
								</td>
                                -->
                        </tr>
                       
                        <?php
	$sl++;
	}
	?>

                      </tbody>
                        <tfoot>
                        </tfoot>
                        </table>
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
                
                <a href="all_course_offering.php" target="_blank" class="list-group-item">All Registered Course</a>
      			<a href="class_routine.php" target="_blank" class="list-group-item">Class Routine</a>
                <?php if($rule=='1')
				
				{
				?>	
		<a href="grid_control.php?TABLE_ID=m07t_studentinfo" class="list-group-item">Student Info</a>
       <a href="grid_control.php?TABLE_ID=m07t_course" class="list-group-item">All Course List</a>
      <a href="grid_control.php?TABLE_ID=m07t_student_stat" class="list-group-item">Student CourseOffer Status</a>
      <a href="grid_control.php?TABLE_ID=m07t_com_course" class="list-group-item">Student Complete Course</a>
      <a href="grid_control.php?TABLE_ID=m07t_courseoffering" class="list-group-item">Course Offering</a>
      
      <a href="grid_control.php?TABLE_ID=m07t_result" class="list-group-item">Student Result Status</a>
      <a href="grid_control.php?TABLE_ID=m07t_limit" class="list-group-item">Section Sit Limit</a>
       <a href="grid_control.php?TABLE_ID=m07t_department_login_time" class="list-group-item">Department Login Time</a>
        <a href="grid_control.php?TABLE_ID=tb_course_offer_credit_limit" class="list-group-item">Department status credit Limit</a>
       <a href="grid_control.php?TABLE_ID=m07t_course" class="list-group-item">Course List</a><br>

<!--<a href="dept_semester_course_offer.php" target="_blank" class="list-group-item"><strong>Semester wise Course Add</strong></a>
<a href="grid_show_semester_wise_course.php?TABLE_ID=tb_dept_semester_offer" target="_blank" class="list-group-item"><strong>Show semester wise Course</strong></a>
-->      
       <!--- a href="grid_control.php?TABLE_ID=m07t_admininfo">Admin Info</a><br /--->

                <?php	
				} 
				
				?>
                <br />
                <a href="dept_semester_course_offer.php" target="_blank" class="list-group-item"><strong>Semester wise Course Add</strong></a>
                <a href="grid_show_semester_wise_course.php?TABLE_ID=tb_dept_semester_offer" target="_blank" class="list-group-item"><strong>Show semester wise Course</strong></a>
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
		<script type="text/javascript" language="javascript" src="media/js/jquery.dataTables.js">
        
        </script>
        
        
			<script type="text/javascript" charset="utf-8">
			var asInitVals = new Array();
			
			$(document).ready(function() {
				var oTable = $('#example').dataTable( {
					"oLanguage": {
						"sSearch": "Search Course ID:"
					}
				} );
				
				
				
				$("thead input").keyup( function () {
					/* Filter on the column (the index) of this element */
					oTable.fnFilter( this.value, $("thead input").index(this) );
				} );
				
				
				
				/*
				 * Support functions to provide a little bit of 'user friendlyness' to the textboxes in 
				 * the footer
				 */
				$("thead input").each( function (i) {
					asInitVals[i] = this.value;
				} );
				
				$("thead input").focus( function () {
					if ( this.className == "search_init" )
					{
						this.className = "";
						this.value = "";
					}
				} );
				
				$("thead input").blur( function (i) {
					if ( this.value == "" )
					{
						this.className = "search_init";
						this.value = asInitVals[$("thead input").index(this)];
					}
				} );
				
				
			} );
			
			
			
	/* select */		
			
			
			$(document).ready(function() {
    /* Add/remove class to a row when clicked on */
    $('#example tr').click( function() {
        $(this).toggleClass('row_selected');
    } );
     
    /* Init the table */
    var oTable = $('#example').dataTable( );
} );
 
 
/*
 * I don't actually use this here, but it is provided as it might be useful and demonstrates
 * getting the TR nodes from DataTables
 */
function fnGetSelected( oTableLocal )
{
    return oTableLocal.$('tr.row_selected');
}

</script>
    <!-- jQuery -->
   <!-- <script src="js/jquery.js"></script>-->

</body>

</html>

