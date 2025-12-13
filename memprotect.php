<? 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
};;
if(!isset($_SESSION['myusername']))
{
header('location:login.php');
}
?>

