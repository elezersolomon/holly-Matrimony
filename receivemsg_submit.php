<?php include("memprotect.php"); ?>
<?php include("config.php"); ?>
<?php

// Remove HTML tags
include 'dbconnect.php'; 
$_POST['txtTo']= strip_tags($_POST['txtTo']);
$_POST['txtmsg']= strip_tags($_POST['txtmsg']);
$strfromid = $_SESSION['matriid'];
$strdate = date('d-M-Y'); 

$insert = mysqli_query($con,"insert into receivemessage (ToID,FromID,Msg,SendDate) values ('".$_POST['txtTo']."','".$_SESSION['matriid']."','".$_POST['txtmsg']."','$strdate ')")
or die("Could not insert data because ".mysqli_error($con));
 	 print "<script>";
     print " self.location='composemsgconfirm.php';"; // Comment this line if you don't want to redirect
     print "</script>";

?>