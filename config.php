<?php
include('dbconnect.php'); 
$configdata = mysqli_query($con,"SELECT * FROM siteconfig where id='1'") 
or die(mysqli_error($con)); 
$info = mysqli_fetch_array( $configdata ); 
?>

  
