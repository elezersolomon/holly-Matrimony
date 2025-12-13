<? if (session_status() === PHP_SESSION_NONE) {
    session_start();
};;
if((array_key_exists('adminusername',$_POST) ? strip_tags($_POST['adminusername']): "")){
header('location:login.php');
}
?>