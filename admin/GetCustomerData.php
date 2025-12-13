<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN"> 
<html> 
<head> 
    <title>Get Customer Data</title> 
<?php 
    
    //customer ID 
    $sID = $_GET["id"]; 
    
    //variable to hold customer info 
    $sInfo = ""; 
    
    //database information 
    $sDBServer = "localhost"; 
    $sDBName = "matri"; 
    $sDBUsername = "root"; 
    $sDBPassword = "selva"; 

    //create the SQL query string 
    $sQuery = "Select * from Customers where CustomerId=".$sID; 
              
    //make the database connection 
    $oLink = mysqli_connect($sDBServer,$sDBUsername,$sDBPassword); 
    @mysqli_select_db($sDBName) or $sInfo = "Unable to open database"; 
        
    if($sInfo == '') { 
        if($oResult = mysqli_query($con,$sQuery) and mysqli_num_rows($oResult) > 0) { 
            $aValues = mysqli_fetch_array($oResult,mysqli_ASSOC); 
            $sInfo = $aValues['Name']."<br />".$aValues['Address']."<br />". 
                     $aValues['City']."<br />".$aValues['State']."<br />". 
                     $aValues['Zip']."<br /><br />Phone: ".$aValues['Phone']."<br />". 
                     "<a href=\"mailto:".$aValues['E-mail']."\">".$aValues['E-mail']."</a>"; 
        } else { 
            $sInfo = "Customer with ID $sID doesn't exist."; 
        } 
    } 
    
    mysqli_close($oLink); 

?> 
    
    

</head> 
<body> 
    <div id="divInfoToReturn"> <?php echo $sInfo ?> </div> 
</body> 
</html>