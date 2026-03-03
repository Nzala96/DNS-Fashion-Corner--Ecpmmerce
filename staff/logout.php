<?php
session_start();
//error_reporting(0);
include("include/config.php");
$_SESSION['slogin']=="";
date_default_timezone_set('Asia/Colombo');
$ldate=date( 'd-m-Y h:i:s A', time () );
mysqli_query($con,"UPDATE stafflog  SET logout = '$ldate' WHERE staffEmail = '".$_SESSION['slogin']."' ORDER BY id DESC LIMIT 1");
session_unset();
$_SESSION['errmsg']="You have successfully logout";
?>

<script language="javascript">
document.location="index.php";
</script>
