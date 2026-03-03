<?php
session_start();
error_reporting(0);
include("include/config.php");
// Code user Registration
if(isset($_POST['submit']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$position=$_POST['position'];
$password=md5($_POST['password']);
$query=mysqli_query($con,"insert into staff(name,email,position,password) values('$name','$email','$position','$password')");
if($query)
{
	echo "<script>alert('You are successfully register');</script>";
}
else{
echo "<script>alert('Not register something went worng');</script>";
}
}


// Code for User login
if(isset($_POST['login']))
{
   $email=$_POST['email'];
   $password=md5($_POST['password']);
$query=mysqli_query($con,"SELECT * FROM staff WHERE email='$email' and password='$password'");
$num=mysqli_fetch_array($query);
if($num>0)
{
$extra="change-password.php";
$_SESSION['slogin']=$_POST['email'];
$_SESSION['id']=$num['id'];
$_SESSION['username']=$num['name'];
$uip=$_SERVER['REMOTE_ADDR'];

$log=mysqli_query($con,"insert into stafflog(staffEmail,staffip) values('".$_SESSION['slogin']."','$uip')");
$host=$_SERVER['HTTP_HOST'];
$uri=rtrim(dirname($_SERVER['PHP_SELF']),'/\\');
header("location:http://$host$uri/$extra");
exit();
}
else
{
$extra="index.php";
$email=$_POST['email'];
$uip=$_SERVER['REMOTE_ADDR'];

$log=mysqli_query($con,"insert into stafflog(staffEmail,staffip) values('$email','$uip')");
$host  = $_SERVER['HTTP_HOST'];
$uri  = rtrim(dirname($_SERVER['PHP_SELF']),'/\\');
header("location:http://$host$uri/$extra");
$_SESSION['errmsg']="Invalid email id or Password";
exit();
}
}








?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
		
	
	<title>DNS Fashion Corner | Staff login</title>
	<link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link type="text/css" href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link type="text/css" href="css/theme.css" rel="stylesheet">
	<link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
	<link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600' rel='stylesheet'>





<script type="text/javascript">
function valid()
{
 if(document.register.password.value!= document.register.confirmpassword.value)
{
alert("Password and Confirm Password Field do not match  !!");
document.register.confirmpassword.focus();
return false;
}
return true;
}
</script>

<script>
function userAvailability() {
$("#loaderIcon").show();
jQuery.ajax({
url: "check_availability.php",
data:'email='+$("#email").val(),
type: "POST",
success:function(data){
$("#user-availability-status1").html(data);
$("#loaderIcon").hide();
},
error:function (){}
});
}
</script>



</head>
<body>

	<div class="navbar navbar-fixed-top">
		<div class="navbar-inner">
			<div class="container">
				<a class="btn btn-navbar" data-toggle="collapse" data-target=".navbar-inverse-collapse">
					<i class="icon-reorder shaded"></i>
				</a>

			  	<a class="brand" href="index.php">
			  		DNS Fashion Corner| Staff
			  	</a>

				<div class="nav-collapse collapse navbar-inverse-collapse">
				
					<ul class="nav pull-right">

						<li><a href="http://localhost/shopping/">
						Back to Portal
						
						</a></li>

						

						
					</ul>
				</div><!-- /.nav-collapse -->
			</div>
		</div><!-- /navbar-inner -->
	</div><!-- /navbar -->



	<div class="wrapper">
		<div class="container">
			<div class="row">
				<div class="module module-login span4 offset4">
					<form class="form-vertical" method="post">
						<div class="module-head">
							<h3>Sign In</h3>
						</div>
						<span style="color:red;" ><?php echo htmlentities($_SESSION['errmsg']); ?><?php echo htmlentities($_SESSION['errmsg']="");?></span>
						<div class="module-body">
							<div class="control-group">
								<div class="controls row-fluid">
									<input class="span12" type="text" id="email" name="email" placeholder="email">
								</div>
							</div>
							<div class="control-group">
								<div class="controls row-fluid">
						<input class="span12" type="password" id="password" name="password" placeholder="Password">
								</div>
							</div>
						</div>
						<div class="module-foot">
							<div class="control-group">
								<div class="controls clearfix">
									<button type="submit" class="btn btn-primary pull-right" name="login">Login</button>
									
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div><!--/.wrapper-->
	
	
	
	
	
	
	
	<div class="wrapper">
		<div class="container">
			<div class="row">
				<div class="module module-login span4 offset4">
				
					<form class="form-vertical" role="form" method="post" name="register" onSubmit="return valid();">

						<div class="module-head">
								<h3>create a new account</h3>
								
						
						</div>
						<div class="module-body">
						
						<div class="control-group">
						<label class="control-label" for="basicinput">Full Name</label>
						<div class="controls row-fluid">
						<input type="text"  name="name" id="name" class="span12 tip" required>
						</div>
						</div>
							
						<div class="control-group">
						<label class="control-label" for="basicinput">Email</label>
						<div class="controls row-fluid">
						<input type="email"   name="email" id="email" class="span12 tip" onBlur="userAvailability()" required>
						</div>
						</div>
						
						<div class="control-group">
						<label class="control-label" for="basicinput">Position</label>
						<div class="controls row-fluid">
						<input type="text"   name="position" id="position" class="span12 tip" required>
						</div>
						</div>
						
						<div class="control-group">
						<label class="control-label" for="basicinput">Password</label>
						<div class="controls row-fluid">
						<input type="password"   name="password" id="password" class="span12 tip" required>
						</div>
						</div>
						
						<div class="control-group">
						<label class="control-label" for="basicinput">Confirm Password</label>
						<div class="controls row-fluid">
						<input type="password"   name="confirmpassword" id="confirmpassword" class="span12 tip" required>
						</div>
						</div>
						</div>
						
						<div class="module-foot">
							<div class="control-group">
								<div class="controls clearfix">
									<button type="submit" class="btn btn-primary pull-right" name="submit">Sign Up</button>
									
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div><!--/.wrapper-->
	

	<div class="footer">
		<div class="container">
			 

			<b class="copyright">&copy; 2022 DNS Fashion Corner </b> All rights reserved.
		</div>
	</div>
	<script src="scripts/jquery-1.9.1.min.js" type="text/javascript"></script>
	<script src="scripts/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
	<script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>




</body>