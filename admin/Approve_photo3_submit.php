<?php include('protect.php'); ?>
<?php
include('../dbconnect.php'); 

$Strid = $_GET['ID'];
	// UPDATE PHOTO1 STATUS from No to Yes
	$update1 = mysqli_query($con,"update register set Photo3Approve='Yes' where MatriId = '$Strid'")
	or die("Could not update data because ".mysqli_error($con));
	
	//header('location:approve_photo3.php?Action=Approved');
	print "<script>";
     print " self.location='approve_photo_confirm.php';"; // Comment this line if you don't want to redirect
     print "</script>";
?>