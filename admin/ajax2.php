<?php 
$dbhost = "localhost"; 
$dbuser = "root"; 
$dbpass = "selva"; 
$dbname = "matri"; 
//Connect to MySQL Server 
mysqli_connect($dbhost, $dbuser, $dbpass); 
//Select Database 
mysqli_select_db($dbname) or die(mysqli_error($con)); 
// Retrieve data from Query String 
$uid = $_GET['uid']; 
$pwd = $_GET['pwd']; 

$uid = mysqli_real_escape_string($con,$uid); 
$pwd = mysqli_real_escape_string($con,$pwd); 
//$wpm = mysqli_real_escape_string($con,$wpm); 
//build query 

$query = "SELECT adinusername,adminpassword FROM adminlogin WHERE adinusername = '$uid' and adminpassword= '$pwd' "; 
$result = mysqli_query($con,$query) or die("Query failed"); 
# print "query executed"; 
$blurb = mysqli_fetch_row($result); 

$uid1=$blurb[0]; 
$password1=$blurb[1]; 

if (( $uid1 &copy $password1 )=='') 
{ 
//$display_string= ""; 
//echo ; 
echo "<font face=\"Arial\" size=-1%><p style=\"color:red \"> Login failed;Please try again</p></font>"; 
//print<<< HTML 

//_HTML_; 
} 
else 
{ 
echo "login success"; 
//header('Location: http://www.google.com/'); 
} 

?> 

