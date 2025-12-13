<?php
$con = mysqli_connect("localhost","root","selva");
if (!$con)
  {
  die('Could not connect: ' . mysqli_error($con));
  }
  mysqli_select_db("matri", $con);
  $result = mysqli_query($con,"SELECT * FROM register");
  while($row = mysqli_fetch_array($result))
  {
  echo $row['Thislogin'] . " " . $row['Lastlogin'];
  echo "<br />";
  }mysqli_close($con);
?>