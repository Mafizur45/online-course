<?php

$date = new DateTime(null, new DateTimeZone('ASIA/Dhaka'));
$date->modify('-3600 seconds');
$date=$date->format("m-d-Y");

//$hash = md5("production".$email."head")

   $hash = md5("online".$id."offering");
   	


$toemail=$stu_email ;
$toname = $toemail;


$fromemail='noreply@viyellatexgroup.com'; // here need to set Customized emial address of JU.
$fromname = 'JU Online Course Offering' ;

//$fromname = 'Course Offering Completed by Student ID:'.$id ;

$report_send_date = date('l, j-F-Y', strtotime(now));

//$attach='images/phpmailer.gif';
include_once('phpmail/class.phpmailer.php');
//include("class.smtp.php"); // optional, gets called from within class.phpmailer.php if not already loaded
$mail = new PHPMailer();
//$body             = $mail->getFile('contents.php');
$body= eregi_replace("[\]",'','<body>
<table width="100%" height="100%"  cellpadding="0" bgcolor="#DDDDDD" cellspacing="0" style="padding: 20px 0px 5px 0px">
      <tr align="center">
        <td>
          <table width="65%" cellpadding="0" cellspacing="0">
                   <tr>
                     <td style="background-color:#025C64; color:#FFF; padding: 14px 0px 14px 12px">
                         <span style="font-size: 25px;">Online Course Offering Completed by ID: '.$id.'</span>
                      </td>
                   </tr>
                    <tr>
                      <td width="317" align="left" bgcolor="#068C99" style="font-weight:normal;font-size: 16px; color:#FFF;">
                       <p><span style="font-weight:bold;">&nbsp;&nbsp;&nbsp;Mail Send Date &#8594;&nbsp;</span>'.$report_send_date.'</p></td>
                    </tr>
                   <tr>
                      <td bgcolor="#025C64" width="448" height="13"></td>
                   </tr>
                   <tr>
                      <td bgcolor="#FFFFFF" height="10" width="562">&nbsp;</td>
                   </tr>
            </table>
		     <table cellpadding="0" cellspacing="0" width="65%" style="padding: 0px 0px 0px 5px" bgcolor="#FFFFFF">
		       <tr>
		         <td>&nbsp;</td>
		         <td valign="top" style="font-family: Arial, Verdana, sans-serif; padding-left: 2px; line-height: 20px; color:#222222" ><h2 align="center" style="color:#030" >Student Details</h2>
		           <table align="center" border="1" width="90%" cellspacing="0" cellpadding="0" class="bottomBorder">
		             <tr style="font-size:14px">
		               <th bgcolor="#DDDDDD" scope="row" align="left">&nbsp;&nbsp;Student id</th>
		               <td bgcolor="#F4F4F4" scope="row" align="left">&nbsp;&nbsp;'.$id.'</td>
		               <th bgcolor="#DDDDDD" scope="row" align="left">&nbsp;&nbsp;Student Name</th>
		               <td bgcolor="#F4F4F4" align="left">&nbsp;&nbsp;'.$name.'</td>
	                 </tr>
		             <tr align="center" style="font-size:14px">
		               <th bgcolor="#DDDDDD" align="left">&nbsp;&nbsp;Program</th>
		               <td bgcolor="#F4F4F4" scope="row" align="left">&nbsp;&nbsp;'.$prog.'</td>
		               <th bgcolor="#DDDDDD" align="left">&nbsp;&nbsp;Shift</th>
		               <td bgcolor="#F4F4F4" align="left">&nbsp;&nbsp;'.$section.'</td>
	                 </tr>
		             <tr style="font-size:14px">
		               <th  bgcolor="#DDDDDD" scope="row" align="left">&nbsp;&nbsp;Emial</th>
		               <td bgcolor="#F4F4F4" scope="row" align="left">&nbsp;&nbsp;'.$stu_email.'</td>
		               <th bgcolor="#DDDDDD" scope="row" align="left">&nbsp;&nbsp;Mobile No</th>
		               <td bgcolor="#F4F4F4" align="left">&nbsp;&nbsp;'.$mobile.'</td>
	                 </tr>
		             <tr style="font-size:14px">
		               <th  bgcolor="#FFFFCC" scope="row" align="left">&nbsp;&nbsp;Total Credit</th>
		               <td colspan="3" align="left" bgcolor="#FFFFCC" scope="row">&nbsp;&nbsp;'.$ttl_credit_hr.'</td>
	                 </tr>
	               </table>
		           <br/>
                  <table cellpadding="30px" cellspacing="0" width="65%" bgcolor="#025C64">
                      <tr>
                          <td bgcolor="#068C99" style=" color:#FFFFFF; padding: 10px 0px 10px 16px; font-family: Arial, Verdana, sans-serif; font-size: 12px; font-weight:bold;">
                              Please <a href="'.$main_link.'admin/mail_confirm_admin.php?id='.base64_encode($id).'&hash='.$hash.'" style="font-size:16px; color:#0F0">Click here</a> to Accept or Review the request.
                          </td>
                      </tr>
                    </table> 
                   
                   </td>
		         <td bgcolor="#FFFFFF" width="10" height="100"></td>
	           </tr>
		       <tr>
		         <td>&nbsp;</td>
	           </tr>
               
          </table>
                        
             <table cellpadding="0" cellspacing="0" width="65%" height="76">
                 <tr>
                    <td height="5" bgcolor="#025C64">
                   </td>
                 </tr>
                 <tr>
                    <td height="64" bgcolor="#068C99" style="font-size: 11px; font-family: Arial, Verdana, sans-serif; color:#FFFFFF; padding-left: 15px; width:350px;">
                       <strong>This is a system generated email. Please do not reply to this message. <br>
                       Copyright &copy; 2015  <a href="" style="font-weight:bold; color:#FFFFFF;">Eastern University</a> All rights reserved.
                       </strong>
                    </td>
              </tr>
                 <tr>
                    <td height="5" bgcolor="#025C64">
                   </td>
                 </tr>
              </table>
        <td>
         <tr>
</table></body>');
$mail->IsSMTP(); // telling the class to use SMTP
//$mail->Host       = "webmail.viyellatexgroup.com"; // SMTP server
$mail->Host       = "10.234.20.22"; // SMTP server IP Address with previledge to send mail outside of Domain vtgit.com 
$mail->From       = "$fromemail";
$mail->FromName   = "$fromname";
$mail->Subject    = 'Course Offering Completed by Student ID:'.$id ;
$mail->AltBody    = "."; // optional, comment out and test
//To view the message, please use an HTML compatible email viewer!
$mail->MsgHTML($body);

$mail->AddAddress("$toemail", "$toname");

/*$rowz = 0; // It is for sending mail to an array toemail.
foreach($toemail as $namex)
{		
$mail->AddAddress($toemail[$rowz], '$namex');	
$rowz++;
}*/

//$mail->AddAttachment($attach);             // attachment

?>


<?php			
//echo $msg ;
		
if(!$mail->Send()) 
{
 echo "Mailer Error: " . $mail->ErrorInfo;
} else 
{
$msg='Your Course Offering has been send to your department Co-Ordinator for approval. Once it is approved you will be notified by mail. Thank you';
}

?>
