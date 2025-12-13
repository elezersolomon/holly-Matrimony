<?php
// This is for Mysql Database Connection String File for Remote Machine
ob_start();
$con = mysqli_connect("localhost","root","") or die ('Error Connectiong to mysql: '.mysqli_error($con));
$dbname = "jeevansa_index";
mysqli_select_db($con,$dbname) or die ("Select Error: ".mysqli_error($con));
?> 