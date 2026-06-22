<?php

	session_start(); 
	$un1=$_SESSION['username1'];
	require_once('comon.php');
	include "db_Class.php";
  	$obj = new db_class();
	$obj->MySQLi();
	
	                      
$SQL="SELECT * 
FROM  `m07t_admininfo`  WHERE username='$un1'";    //table name
$sl=1 ;
	$results = $obj->sql($SQL);
	while($row = mysqli_fetch_array($results))
	
				
                {
$PROG=$row['program'];
$program_code=$row['program_code'];
				}


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
 <style type="text/css">
table.bottomBorder { border-collapse:collapse; }
table.bottomBorder td, table.bottomBorder th { border-bottom:1px dotted black;padding:1px;
font-size:12px;
font-family:"Trebuchet MS", Arial, Helvetica, sans-serif;

}

table.bottomBorder tr, table.bottomBorder tr { border:1px dotted black;padding:1px;


}
.bottomBorder {
	color: #CCF;
}
  .bottomBorder {
	color: #000;
}

.loader {
	position: fixed;
	left: 0px;
	top: 0px;
	width: 100%;
	height: 100%;
	z-index: 999;
	background: url('images/image01.gif') 50% 50% no-repeat rgb(249,249,249);
}
  </style> 
		<style type="text/css" title="currentStyle">
			@import "media/css/demo_page.css";
			@import "media/css/demo_table.css";
		</style>

        <script src="media/js/jquery-latest.js"></script>
        <script src="media/js/dragtable1.js"></script>
        
        
          <script type="text/javascript" src="js/jquery.js"></script> 
  <script type="text/javascript" src="js/jquery.form.js"></script> 
       
        <script type="text/javascript">
            $('document').ready(function()
			{		
	$('#form').ajaxForm( {
        target: '#preview', 
        success: function() { 
        $('#formbox').slideUp('fast'); 
        } 
    }); 
            });
   		</script> 
<body>

 <div id="preview">
         </div>
         
         <div align="center">
            <div id="formbox">
            
            <h2> Department Wise Semester Course Offer</h2>
<form id="form" action="dept_semester_course_offer_save.php" target="_blank" method="post">
  <br />
<table width="800" class="bottomBorder" border="1">
  <tr>
    <td>USER</td>
    <td><?php  echo $PROG ; ?><?php // echo $program_code ; ?>
      <input type="hidden" name="prog_code" value="<?php echo $program_code ; ?>" id="hiddenField" /></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>SELECT YEAR</td>
    <td><label for="year"></label>
      <select name="year" id="year">
      <?php for($i=2003;$i<=2020;$i++) { ?>  <option value="<?php echo $i ; ?>"><?php echo $i ; ?></option> <?php } ?>
      </select></td>
    <td>SEMESTER</td>
    <td><label for="semester"></label>
      <select name="semester" id="semester">
   
        <option value="1">SPRING</option>
        <option value="2">SUMMER</option>
        <option value="3">FALL</option>
      </select></td>
  </tr>
</table>

<br />

<div id="demo" style="margin-top:20px; width:800px">
		   
                  
  <table width="90%" cellpadding="0" cellspacing="0" border="1"  class="draggable sortable bottomBorder" id="example"  style="padding:5px">
                  
                   <!-- <table width="97%" border="1" style="padding:5px" class="draggable sortable" cellspacing="0">-->
                      <thead>
                        <tr style="color:#000">
                         <th scope="col" style="color:#000">Serial</th>
                         <th scope="col" style="color:#000">Course ID</th>
							<th scope="col" style="color:#000">Section<!--Group--></th>
							<th scope="col" style="color:#000">Shift Time<!--Section--></th>
							<th scope="col" style="color:#000">Action</th>
						  <!-- <th scope="col">Action</th>-->
                          <!--<th scope="col" style="width: 65px;">Modify</th>-->
                        </tr>
                          <tr>
                          <td class="align-center"><input type="hidden" name="Serial" value="Serial" class="search_init" /></td>
                          <td style="padding-left:5px"><input name="Course ID" type="text" class="search_init" size="18" style="width:70px" id="Course ID" value="Course ID" /></td>
                          <td style="padding-left:5px"><input type="text" name="Section" value="Section" size="8" class="search_init" /></td>
                          <td><!-- <input type="text" name="Section" value="Section" size="8" class="search_init" /> --><span style="padding-left:5px">
                            <input type="text" name="Shift Time" value="Shift Time" size="8" class="search_init" />
                          </span></td>
                          <td>&nbsp;</td>
                           </tr>
                      
                      </thead>
                      <tbody>
                        <?php
						
$results = mysqli_unbuffered_query("SELECT sl,`course`,`section`,sec FROM `tb_class_routine` WHERE course!='' group by `course`,`section`,`sec`");
//if ($results) {
   while ($row = mysqli_fetch_array($results)) {						
						
//$SQL="SELECT sl,`course`,`section`,sec FROM `tb_class_routine` WHERE course!='' group by `course`,`section`,`sec`";    //table name
//$sl=1 ;
	//$results = $obj->sql($SQL);
	//while($row = mysqli_fetch_array($results))
	
				
           //     {

	?>
                        <tr style="color:#000">
                         <td class="align-center"><?php echo $sl ; ?><input type="hidden" name="sl[]" value="<?php echo $row['sl'] ; ?>" class="search_init" /></td>
                         <td><?php echo $row['course'] ; ?></td>
							<td><?php echo $row['section'] ; ?></td>
							<td><?php echo $row['sec'] ; ?></td>
							<td valign="middle">   <label>SELECT 
						<input type="checkbox" name="course[]" value="<?php echo $row['course'] ; ?>~<?php echo $row['section'] ; ?>~<?php echo $row['sec'] ; ?>" id="course[]" />
						  </label> </td>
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
                  
            
      <style>
.thumb {
height: 75px;
border: 1px solid #000;
margin: 10px 5px 0 0;
}
                    </style><br />
      
      <br />

<div class="clear">

<input type="submit" name="button" id="button" value="Submit" />
<input type="reset" name="button2" id="button2" value="Reset" />
</div>
               <!--   <div class="entry">
                  
                  <button type="submit" class="add">Add </button>
                  
                  
                   <button type="reset" class="cancel">Reset</button>
                  
                  
                  </div>-->
			       
<script type="text/javascript" language="javascript" src="media/js/jquery.js"></script>
		<script type="text/javascript" language="javascript" src="media/js/jquery.dataTables1.js"></script>
			<script type="text/javascript" charset="utf-8">
			var asInitVals = new Array();
			
			$(document).ready(function() {
				var oTable = $('#example').dataTable( {
					"oLanguage": {
						"sSearch": "Search all columns:"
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
 

function fnGetSelected( oTableLocal )
{
    return oTableLocal.$('tr.row_selected');
}
			
		</script>
            </div>
</form>     
</div>     
		</div> 
            
</body>
</html>
