<?php

$date = new DateTime(null, new DateTimeZone('ASIA/Dhaka'));
$date->modify('-3600 seconds');
$date=$date->format("m-d-Y");


$toemail=$stu_email ;
$toname = $toemail;


$fromemail='noreply@easternuni.edu.bd'; // here need to set Customized emial address of EU.
$fromname = 'EU Online Course Offering' ;


$report_send_date = date('l, j-F-Y', strtotime(now));

include_once('phpmail/class.phpmailer.php');
$mail = new PHPMailer();

//$body             = $mail->getFile('contents.php');

$body= eregi_replace("[\]",'','<body>
<div style="margin-top:20px; margin-left:20px">
  <p>Dear '.$name.':<br /><br />
    Your Online Course Offering for '.$class_semester.' has been '.$action.' by your Department ('.$prog.') Co-Ordinator . Please go to <a href=""></a> for more details.</p>
  <br /><p>With Thanks,<br />
    EU<br /></p>
	<br />
    <span style="font-size:13px; font-weight:bold; color:#030">N.B &#10137; This is a System Generated Mail. For help please contact to your Department.</span>
</div>
</body>');
$mail->IsSMTP(); // telling the class to use SMTP
//$mail->Host       = "webmail.viyellatexgroup.com"; // SMTP server
$mail->Host       = "10.234.20.22"; // SMTP server IP Address with previledge to send mail outside of Domain vtgit.com 
$mail->From       = "$fromemail";
$mail->FromName   = "$fromname";
$mail->Subject    = 'Course Offering of Student ID: '.$id.' has been '.$action.' .' ;
$mail->AltBody    = "."; // optional, comment out and test
//To view the message, please use an HTML compatible email viewer!
$mail->MsgHTML($body);

$mail->AddAddress("$toemail", "$toname");


?>


<?php			
		
if(!$mail->Send()) 
{
 echo "Mailer Error: " . $mail->ErrorInfo;
} else 
{
	$msg = "The Offering is Successfully ".$action." And has been notified ".$name." by mail.";
}

?>