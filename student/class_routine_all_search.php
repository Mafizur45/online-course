<?php
	require_once('comon.php');
	session_start(); 
	$un=$_SESSION['username'];
	include "db_Class.php";
	 	$obj = new db_class();
	$obj->mysqli();
	 error_reporting( 0 );
	$SQL="select * from m07t_studentinfo where id_student='$un'";    //table name
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	{
		$id=$row['id_student'];
		$name=$row['name'];
		$email=$row['email'];
		$prog=trim($row['program']);
		$section=trim($row['section']);
		$mobile=$row['cell'];
	}
	
	$student_id = substr($id,0,4); // This ID will used for finding the Offered courses for this ID from table --> tb_dept_semester_offer
	
	//die($student_id) ;
	
	//	include("common_login_check.php"); 
	
	$SQLx="select offer_configure_status from tb_department where dept='$prog'";    //table name
	$resultsx = $obj->sql($SQLx);
	while($roww = mysqli_fetch_array($resultsx))
	{
	$offer_configure_status=$roww['offer_configure_status'];				
	}
	
	
	$SQLq="select status from m07t_student_stat where id_student='$un'";    //table name
	$resultsq = $obj->sql($SQLq);
	while($rowx = mysqli_fetch_array($resultsq))
	{
	$status=$rowx['status'];				
	}
	
	//select cgpa,status from m07t_result where id='$un'
	$SQL1="select a.cgpa,a.status,b.only_d_f,b.status_result,b.remark from m07t_result a,tb_course_offer_credit_limit b where id_student='$un' and b.dept='$prog' AND b.status_result=a.status";    //table name
	//
	$results1 = $obj->sql($SQL1);
	while($row1 = mysqli_fetch_array($results1))
	{
	$offer_status=$row1['status'];
	$cgpa=$row1['cgpa'];
	$status_result=$row1['status_result'];
	$only_d_f=$row1['only_d_f'];
	$remark=$row1['remark'];
	}
	
/*	$SQL6="select status_result,remark,only_d_f from tb_course_offer_credit_limit where dept='$prog' AND status_result='$offer_status'";    //table name
	$results6 = $obj->sql($SQL6);
	while($row2 = mysqli_fetch_array($results6))
	{
	$status_result=$row2['status_result'];
	$only_d_f=$row2['only_d_f'];
	$remark=$row2['remark'];
	}
*/	
	if($section==NULL)
	{
		header("location:forced.php");
	}
	?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<?php include("re_head.php") ?>
		<?php include("re_table_css.php") ?>
		<style type="text/css" title="currentStyle">
			@import "media/css/demo_page.css";
			@import "media/css/demo_table.css";
		</style>
		<script src="media/js/jquery-latest.js"></script>
		<!--    <script src="media/js/dragtable.js"></script> -->    
		<script type="text/javascript">
			// Popup window code
			function newPopup(url) {
				popupWindow = window.open(
					url,'popUpWindow','height=500,width=700,left=225,top=100,resizable=yes,scrollbars=yes,toolbar=yes,menubar=no,location=no,directories=no,status=yes')
			}
		</script>
		<script type="text/javascript">
			function tdmouseover(el) {
				el.style.color = "red"
				el.style.backgroundColor = "#d0dafd"
			}
			function tdmouseout(el) {
				el.style.color = "black"
				el.style.backgroundColor = "white"
			}
		</script>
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
			  <div class="col-lg-12"> <br>
			    <ol class="breadcrumb">
			      <li> <a href="<?php echo  basename($_SERVER['PHP_SELF']) ; ?>">Course Offering <?php echo $class_semester ; ?></a>
			        <!--     </li>
								<li class="active">Full Width Page</li>-->
	            </ol>
		      </div>
			</div>
			<!-- /.row -->
			<!-- Content Row -->
            
            <?php if($only_d_f=='1') { ?>
          	<div class="row">
				<div class="col-lg-9">
							    <h5 align="center" style="color:#030">After Taking "<strong>D</strong>" and "<strong>F</strong>" graded Course Please <strong>REFRESH</strong> that page then you will get new course from assigning by your Department.</h5>
							</div>
						</div>
              <?php } ?>
           
            
			<div class="row">
				<div class="col-lg-9">
					<div class="panel panel-default text-center">
						<div class="panel-heading">
							<strong>   Cour<a class="tooltip" href="JavaScript:newPopup('stu_course_offer.php?ID1=<?php echo $encocedData_section ; ?>&ID2=<?php echo $encocedData_course ; ?>&ID3=<?php echo $rowx['groupx'] ; ?>');" style="text-decoration:none;"><?php echo $rowx['course'] ; ?></a>se Offering <?php echo $class_semester ; ?></strong>
						</div>
						<div class="panel-body">
							<?php
								if($status==1 || $status==3)
								{	
								?>   
							<table width="100%" cellpadding="0" cellspacing="0" border="1" class="draggable sortable bottomBorder" id="example" style="padding:5px">
								<thead>
									<tr style="color:#000">
										<th style="text-align:center">Serial</th>
										<th style="text-align:center">Day</th>
										<th style="text-align:center">Time</th>
										<!--<th scope="col" style="color:#000">Room</th> -->
										<th style="text-align:center">Course</th>
										<th style="text-align:center">Section</th>
										<th style="text-align:center">Day/Eve/MBA</th>
									</tr>
									<tr style="color:#000">
										<td><input type="hidden" name="Serial" value="Serial" class="search_init" />Search</td>
										<td align="left"><span style="margin-left:20px"><input name="Day" type="text" class="search_init" size="10" id="Day" value="Day" /></span></td>
										<td align="left"><span style="margin-left:20px"><input type="text" name="Time" value="Time" size="20" class="search_init" /></span></td>
										<!--    <td><input type="text" size="6" name="Room" value="Room" class="search_init" /></td> -->
										<td align="left"><span style="margin-left:20px"><input type="text" name="Course" size="12" value="Course" class="search_init" /></span></td>
										<td align="left"><span style="margin-left:20px"><input type="text" name="Section" size="10"  value="Section" class="search_init" /></span></td>
										<td align="left"><span style="margin-left:20px"><input type="text" name="Day/Eve" size="10" value="Day/Eve" class="search_init" /></span></td>
									</tr>
								</thead>
								<tbody>
									<?php
										if($only_d_f=='0' )
										{										
										if($offer_configure_status=='0')
										{
										$SQL="SELECT a.sl, a.day , a.time, a.room, a.course, a.section, a.sec, a.groupx, a.dept FROM tb_class_routine a INNER JOIN m07t_course b ON b.course_code = a.course  WHERE b.program='$prog' AND a.sec = '$section' AND a.course!='' AND (a.dept='' OR a.dept like '%$prog%')";
		//	die(iamhere) ;
										}
										else
										{
										$SQL="SELECT T1.* FROM tb_dept_semester_offer T0 LEFT JOIN tb_class_routine T1 ON T1.sec = T0.sec AND T1.course = T0.course AND T1.section = T0.section WHERE T0.id_student = '$student_id' AND T1.sec = '$section' AND (T1.dept='' OR T1.dept like '%$prog%')";
										}
										//$SQL="SELECT a.sl, a.day , a.time, a.room, a.course, a.section, a.sec, a.groupx, a.dept FROM tb_class_routine a INNER JOIN m07t_course b ON b.course_code = a.course  WHERE b.program='$prog' AND a.sec = '$section' AND a.course!='' AND a.course IN (select course_code from m07t_com_course WHERE id='$id' and grade in ('C','D','F','W')) ";		
										//$SQL="SELECT T1.* FROM tb_dept_semester_offer T0 LEFT JOIN tb_class_routine T1 ON T1.sec = T0.sec AND T1.course = T0.course AND T1.section = T0.section WHERE T0.id = '$student_id' AND T1.sec = '$section'";
										
										$special_link='1';  // its for course offering deleted and not deleted
										}
										else
										{
											
											$SQLc="SELECT a.course AS count_course
										FROM tb_class_routine a, m07t_com_course b
										WHERE b.id_student =  '$id'
										AND a.course NOT IN (SELECT course_code from m07t_courseoffering WHERE id_student='$id')
										AND (
										b.grade =  'D'
										OR b.grade =  'F'
										)
										AND a.sec LIKE  '$section'
										AND a.course = b.course_code
										GROUP BY a.course" ;	
										$resultx=$obj->sql($SQLc);
										$count=mysqli_num_rows($resultx);  //result comes how many course got d F and offered that semester
										  echo $count ;
										  if($count < 1)
										  			 {
										if($offer_configure_status=='0')
										{
										$SQL="SELECT a.sl, a.day , a.time, a.room, a.course, a.section, a.sec, a.groupx, a.dept FROM tb_class_routine a INNER JOIN m07t_course b ON b.course_code = a.course  WHERE b.program='$prog' AND a.sec = '$section' AND a.course!='' AND (a.dept='' OR a.dept like '$prog')";
				
			//	die($SQL) ;						$SQLUPDATE="update m07t_courseoffering set status='0' WHERE id='$id' AND status='3'" ;
									//	echo $SQLUPDATE ;
										$obj->sql($SQLUPDATE);
										}
										else
										{
										$SQL="SELECT T1.* FROM tb_dept_semester_offer T0 LEFT JOIN tb_class_routine T1 ON T1.sec = T0.sec AND T1.course = T0.course AND T1.section = T0.section WHERE T0.id_student = '$student_id' AND T1.sec = '$section' AND (T1.dept='' OR T1.dept like '%$prog%')";
										
										$SQLUPDATE="update m07t_courseoffering set status='0' WHERE id_student='$id' AND status='3'" ;
									//	echo $SQLUPDATE ;
										$obj->sql($SQLUPDATE);
										}		 
										
										
										$special_link='1';  // its for course offering deleted and not deleted
													 }										  	
											else
											{											
										$SQL="SELECT a.sl,a.day,a.time,a.room,a.course,a.section,a.sec,a.groupx
										FROM  tb_class_routine a , m07t_com_course b
										WHERE  b.id_student='$id' AND (
										b.grade =  'D'
										OR b.grade =  'F'
										) AND a.sec like '$section'
										AND a.course = b.course_code AND (a.dept='' OR a.dept like '%$prog%')
										 GROUP BY a.course,a.section" ;										 
										 $special_link='3';  // its for course offering deleted and not deleted 2  for not deleted
										 									
											}
										   										
										}
										$sl=1 ;
										$results = $obj->sql($SQL);
										while($rowx = mysqli_fetch_array($results))
										{
										?>
									<tr style="color:#000">
										<td class="align-center"><?php echo $sl ; ?></td>
										<td align="left"><span style="margin-left:20px"><?php echo $rowx['day'] ; ?></span></td>
										<td align="left"><span style="margin-left:20px"><?php echo $rowx['time'] ; ?></span></td>
										<!--  <td><?php // echo $rowx['room'] ; ?></td> -->
										<?php
											$encocedData_course = base64_encode($rowx['course']);
											$encocedData_section = base64_encode($rowx['section']);
											$special_link_decode=base64_encode($special_link);  // its for course offering deleted and not deleted
											
											?>
										<td align="left" onmouseover="tdmouseover(this)" onmouseout="tdmouseout(this)" scope="row"><a class="tooltip" href="JavaScript:newPopup('stu_course_offer.php?ID1=<?php echo $encocedData_section ; ?>&ID2=<?php echo $encocedData_course ; ?>&ID3=<?php echo $rowx['groupx'] ; ?>&ID4=<?php echo $special_link_decode ; ?>');" style="text-decoration:none;"><?php echo $rowx['course'] ; ?></a><span style="margin-left:5px"><?php echo $rowx['course'] ; ?></span></td>
										<td align="left"><span style="margin-left:20px"><?php echo $rowx['section'] ; ?></span></td>
										<td align="left"><span style="margin-left:20px"><?php echo $rowx['sec'] ; ?></span></td>
									</tr>
									<?php
										$sl++;
										}
										?>
								</tbody>
								<tfoot></tfoot>
							</table>
							<?php }
								// Below Lines to Ck Status is 2 OR 4 has no need only for Well Look purpose it has been made.
								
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
								?>
						</div>
					</div>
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
								Name:<?php echo $name ; ?><br/>
								ID: <?php echo $id ; ?><br/>
								Program: <?php echo $prog ; ?><br />
								Section : <?php echo $section ; ?> <br />
								Email: <?php echo $email ; ?><br/>
								Mobile: <?php echo $mobile ; ?><br/>  
								CGPA - <?php echo $cgpa ; ?><br />
								Status- <?php echo $status_result ; ?><br />
								<?php echo $remark ; ?>
								<!--   <a href="#" class="btn btn-primary">Learn More</a>-->
							</div>
						</div>
                        
                        <?php if($only_d_f=='1') { ?>
            
           
            
                        <div class="panel panel-default text-center">
							<div class="panel-heading">
							<span align="center" style="color:#F00"><strong>	ATTENTION </strong></span>
							
							</div>
							<div class="panel-body" align="left">
							    <h5 align="center" style="color:#030; font-weight:bold">After Taking "D" and "F" graded Course Please refresh that page then you will get new course from assigning by your Department.</h5>
							</div>
						</div>
                        <?php } ?>
						
						<a href="JavaScript:newPopup('view_pre_req_course.php');" class="list-group-item"> View Pre-Requisite course</a> 
						<a href="JavaScript:newPopup('final_course_submit_view.php');" class="list-group-item"> View Selected Course</a>
						<?php if($status == 4) { ?>                       
						
						<a href="course_offer_pdf_student.php?ID=<?php echo $id ; ?>" target="_blank" class="list-group-item"> Download PDF</a>
						<?php }
							else {
							 ?>
						<a href="JavaScript:newPopup('update_status_course.php');" class="list-group-item" onclick="return confirm('Do you really want to Finish your Course Offering of Summer 2026 ?')">Finish Course Registration</a>              
						<?php } ?>
                        <a href="JavaScript:newPopup('my_class_routine.php');" class="list-group-item">My Class Routine</a>
						<a href="JavaScript:newPopup('view_completed_course.php');" class="list-group-item">Completed Courses</a>
						<a href="JavaScript:newPopup('taken_course.php');" class="list-group-item">Taken Course</a>
						<!--<a href="home.php" class="list-group-item "><strong>Home</strong></a>
						<a href="logout.php" class="list-group-item"><span><strong style="color:#F00">LOGOUT</strong></span></a>-->
                        
                        <div class="panel panel-default text-center">
							<!--<div class="panel-heading">
								<span align="center" style="color:#F00"><strong>INSTRUCTION</strong></span>
							</div>
							<div class="panel-body" align="left">
								<div align="left">
									From Each Group You Can Take Only One In a Semester.
								</div>
								<br />
								<div align="center">
									<strong style="font-size:15px; font-weight:bold; color:#003">Group 1</strong>
								</div>
								<table width="80%" align="center" border="1" class="bottomBorder">
									<tr>
										<th scope="col">[ECO 101]</th>
										<th scope="col">[ECO 102]</th>
									</tr>
								</table>
								<div align="center">
									<strong style="font-size:15px; font-weight:bold; color:#003">Group 2</strong>
								</div>
								<table width="80%" align="center" border="1" class="bottomBorder">
									<tr>
										<th scope="col">[ENG 101]</th>
										<th scope="col">[ENG 102]</th>
									</tr>
									<tr>
										<th scope="col">[ENG 250]</th>
										<th scope="col">[ENG 250]</th>
									</tr>
								</table>
								<br />
								<div align="center">
									<strong style="font-size:15px; font-weight:bold; color:#003">Group 4</strong>
								</div>
								<table width="80%" align="center" border="1" class="bottomBorder">
									<tr>
										<th scope="col">[ANT 104]</th>
										<th scope="col">&nbsp;</th>
									</tr>
									<tr>
										<th scope="col">[ENV 101]</th>
										<th scope="col">[ENV 201]</th>
									</tr>
									<tr>
										<th scope="col">[PHI 114]</th>
										<th scope="col">[PSY 105]</th>
									</tr>
									<tr>
										<th scope="col">[SOC 106]</th>
										<th scope="col">[SOC 201]</th>
									</tr>
								</table>
								<br />
								<div align="center">
									<strong style="font-size:15px; font-weight:bold; color:#003">Group 5</strong>
								</div>
								<table width="80%" align="center" border="1" class="bottomBorder">
									<tr>
										<th scope="col">[MAT 107]</th>
										<th scope="col">[MAT 147]</th>
									</tr>
									<tr>
										<th scope="col">[MAT 167]</th>
										<th scope="col">[MAT 197]</th>
									</tr>
									<tr>
										<th scope="col">[MAT 219]</th>
										<th scope="col">[MAT 237]</th>
									</tr>
									<tr>
										<th scope="col">[MAT 247]</th>
										<th scope="col">[MAT 257]</th>
									</tr>
								</table>
								<br />
								<div align="center">
									<strong style="font-size:15px; font-weight:bold; color:#003">Group 6</strong>
								</div>
								<table width="80%" align="center" border="1" class="bottomBorder">
									<tr>
										<th scope="col">[ART 202]</th>
										<th scope="col">[ART 203]</th>
									</tr>
								</table>
								<br />
								<div align="center">
									<strong style="font-size:15px; font-weight:bold; color:#003">Group 7</strong>
									<br />
									<strong>From Group 3 you must not take more then 2 courses in your whole Graduation</strong>
								</div>
								<fieldset>
									[PHI 114] , [PSY 105] , [SOC 106] , [ANT 104] , [ART 204] , [ENV 101]
								</fieldset>
							</div> -->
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
		<script type="text/javascript" language="javascript" src="media/js/jquery.js"></script>
		<script type="text/javascript" language="javascript" src="media/js/jquery.dataTables.js"></script>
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
		<!-- Bootstrap Core JavaScript -->
		<script src="js/bootstrap.min.js"></script>
	</body>
</html>
