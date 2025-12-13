<?php
include('dbconnect.php'); 
$water = mysqli_query($con,"SELECT * FROM siteconfig where id='1' ");
echo "$water";
?>  