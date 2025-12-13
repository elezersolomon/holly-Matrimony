<?php include("memprotect.php"); ?>
<?php include("config.php"); ?>
<?php include("dbconnect.php"); ?>

<?php

	$strpass  = $_POST['txtppwd'];
	$strpassid  = $_POST['txthidid'];
	
$sql="SELECT MatriID,PhotoprotectPassword FROM register WHERE MatriID= '$strpassid' and PhotoprotectPassword='$strpass' ";
			$result=mysqli_query($con,$sql);
			while($row = mysqli_fetch_array($result))
 			 {
			// $strusername = $row['MatriID'];
			 }
			
			// mysqli_num_row is counting table row
			$count=@mysqli_num_rows($result);
			if($count==1)
			{
  	print "<script>";
    print " self.location='viewphoto.php?id=$strpassid';"; // Comment this line if you don't want to redirect
    print "</script>";
			}
			else 
			{
	 print "<script>";
     print " self.location='viewprotectphotoform.php?action=wrong';"; // Comment this line if you don't want to redirect
     print "</script>";	
			}
?>


