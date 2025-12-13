<?



require "config.php";

$date = date("Y") . "-" . date("m") . "-" . date("d");

$strsql="SELECT * FROM stats_day where date='$date'";

$xConn=mysqli_connect($host,$uid,$pwd);
mysqli_select_db($db,$xConn);

if (!($result = mysqli_query($con,$strsql)))
{
  $strError0="Open Stats2 Database Failed<br>";
  $strError1="Error Number: ".mysqli_errno().$BR;
  $strError2="Error Description: ".mysqli_error.$BR;
  $strError5="Query: ".$strsql.$BR.$BR."strWhere: ".$strWhere.$BR;
  $strError0=$BR.$strError0.$strError1.$strError2.$strError5;
  echo $strError0;

}
else
{
  $intTotalRecs=mysqli_num_rows($result);
  if ($intTotalRecs>0) mysqli_query($con,"UPDATE stats_day SET hits = hits + 1 WHERE date='$date'");
  else mysqli_query($con,"INSERT INTO stats_day SET date='$date',hits='1'");
}

mysqli_close();

?>
