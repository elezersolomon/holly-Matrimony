<?php
include '../dbconnect.php';


$query  = "SELECT * FROM register";
$result = mysqli_query($con,$query) or die('Error, query failed');

$tsv  = array();
$html = array();
while($row = mysqli_fetch_array($result, mysqli_NUM))
{
   $tsv[]  = implode("\t", $row);
   $html[] = "<tr><td>" .implode("</td><td>", $row) .              "</td></tr>";
}

$tsv = implode("\r\n", $tsv);
$html = "<table>" . implode("\r\n", $html) . "</table>";

$fileName = 'mysql-to-excel.xls';
header("Content-type: application/vnd.ms-excel"); 
header("Content-Disposition: attachment; filename=$fileName");

//echo $tsv;
echo $html;


?>
