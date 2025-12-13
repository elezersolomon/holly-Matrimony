<?
$_SESSION['strid'] = $_POST['txtID'];
$ss =$_SESSION['strid'];
$s = $_POST['txtID'];

//echo ("Location:viewprofile.php");
print "<script>";
   print "self.location='viewprofile.php?Action=refine';"; // Comment this line if you don't want to redirect
    print "</script>";
?>


