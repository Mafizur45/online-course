<?php
error_reporting( 0 );
$msg=$_GET['msg'] ;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="styles.css">
<title>Eastern University</title>
</head>
<body>
<section class="container">
<div align="center"><img src="../Image/logo.png" alt="Eastern University" /></div><br />
  <form name="login-form" action="check_login.php" method="post">
	 <h1 align='center'>Open Course Registration System</h1>
		<div class="login">
      <h1>Student Login</h1>
      <span><?php echo $msg ; ?> </span>
        <p><input autocomplete="off" type="text" name="username" placeholder="Student ID"></p>
        <p><input type="password" autocomplete="off" name="password" placeholder="Password"></p>
         <p class="submit"><input type="submit" name="commit" value="Login" class="btnRegister"> <!-- <a href="stuadd.php">New Register</a> --></p>
	
	 </form>
  </div>
  </section>
	
<!-- <div class="gradient" align="center">
</div> -->

</body>
</html>
