<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
};;
include('dbconnect.php');
			// username and password sent from signup form 
			$myusername = $_POST['txtusername']; 
			$mypassword = md5($_POST['txtpassword']);

			$sql="SELECT *, MatriID,ConfirmEmail,ConfirmPassword FROM register  WHERE MatriID= '$myusername'  and ConfirmPassword='$mypassword'  OR  ConfirmEmail='$myusername' and ConfirmPassword='$mypassword' ";
			$result=mysqli_query($con,$sql);
			while($row = mysqli_fetch_array($result))
 			 {
			
			 $strusername = $row['MatriID'];
			 }
			
			// mysqli_num_row is counting table row
			$count=@mysqli_num_rows($result);
			// If result matched $myusername and $mypassword, table row must be 1 row
			
		     if($count==1){
				
$update1 = mysqli_query($con,"update register set Logincount=(Logincount+1) WHERE MatriID= '$myusername' OR ConfirmEmail='$myusername'");
			
			
			// Register $myusername, $mypassword and redirect to file "login_success.php"
			
			//session_register("myusername");
			$_SESSION['name'] = $row['Name'];
		
			$_SESSION['myusername']="myusername";
			$_SESSION['username'] = $strusername;
			//$_SESSION['ConfirmEmail'] = $row['ConfirmEmail']; 
			 ;
			
			header('location:authenticate.php?Action=Success');
		//header($_SERVER['HTTP_REFERER']);
			}
			else {
			
			//echo "Wrong Username or Password";
			ob_start();
?> 
<?PHP
echo('action wrong');
			header('location:login.php?Action=wrong');
			echo('action wrong');
			exit();
			
//ob_end_flush();

//}

}
?>


