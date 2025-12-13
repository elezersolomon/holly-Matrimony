<?php include('protect.php'); ?>
<? 
// Database Connection 
include '../dbconnect.php'; 

////////// TOTAL MEMBERS
$Totaldata = mysqli_query($con," SELECT Count(*) as Totalmembers FROM register ") 
or die(mysqli_error($con)); 
$Tot = mysqli_fetch_array( $Totaldata );

////////////TOT INACTIVE MEMBERS
$InActivedata = mysqli_query($con," SELECT Count(MatriID) as TotInA FROM register where Status='InActive' ") 
or die(mysqli_error($con)); 
$InA = mysqli_fetch_array( $InActivedata );

//////////// TOT ACTIVE MEMBERS
$Activedata = mysqli_query($con," SELECT Count(MatriID) as TotA FROM register where Status='Active' ") 
or die(mysqli_error($con)); 
$A = mysqli_fetch_array( $Activedata );

//////////// TOT PAID MEMBERS
$Paiddata = mysqli_query($con," SELECT Count(MatriID) as TotP FROM register where Status != 'Active' and Status != 'InActive' ") 
or die(mysqli_error($con)); 
$P = mysqli_fetch_array( $Paiddata );

//////////// TOT FEATURED MEMBERS
$Feadata = mysqli_query($con," SELECT Count(MatriID) as TotFea FROM register where Status='Featured' ") 
or die(mysqli_error($con)); 
$Fea = mysqli_fetch_array( $Feadata );

//////////// TOT PLATINUM MEMBERS
$Pladata = mysqli_query($con," SELECT Count(MatriID) as TotPla FROM register where Status='PLATINUM' ") 
or die(mysqli_error($con)); 
$Pla = mysqli_fetch_array( $Pladata );

//////////// TOT DIAMOND MEMBERS
$Diadata = mysqli_query($con," SELECT Count(MatriID) as TotDia FROM register where Status='DIAMOND' ") 
or die(mysqli_error($con)); 
$Dia = mysqli_fetch_array( $Diadata );

//////////// TOT GOLD MEMBERS
$Goldata = mysqli_query($con," SELECT Count(MatriID) as TotGol FROM register where Status='GOLD' ") 
or die(mysqli_error($con)); 
$Gol = mysqli_fetch_array( $Goldata );

//////////// TOT MALE MEMBERS
$Maledata = mysqli_query($con," SELECT Count(Gender) as TotMale FROM register where Gender='Male' ") 
or die(mysqli_error($con)); 
$Male = mysqli_fetch_array( $Maledata );

//////////// TOT FEMALE MEMBERS
$Femaledata = mysqli_query($con," SELECT Count(Gender) as TotFemale FROM register where Gender='Female' ") 
or die(mysqli_error($con)); 
$Female = mysqli_fetch_array( $Femaledata );

//////////// TOT HINDUS MEMBERS
$Hindudata = mysqli_query($con," SELECT Count(Religion) as TotHindus FROM register where Religion='Wakefena' ") 
or die(mysqli_error($con)); 
$Amharic = mysqli_fetch_array( $Hindudata );

//////////// TOT CHRISTIANS MEMBERS
$Christdata = mysqli_query($con," SELECT Count(Religion) as TotChrist FROM register where Religion='Christian' ") 
or die(mysqli_error($con)); 
$Christ = mysqli_fetch_array( $Christdata );

//////////// TOT MUSLIMS MEMBERS
$Muslimdata = mysqli_query($con," SELECT Count(Religion) as TotMuslims FROM register where Religion='Muslim' ") 
or die(mysqli_error($con)); 
$Muslims = mysqli_fetch_array( $Muslimdata );

//////////// TOT Traditional MEMBERS
$Traditionaldata = mysqli_query($con," SELECT Count(Religion) as TotTraditional FROM register where Religion='Traditional' ") 
or die(mysqli_error($con)); 
$Traditional = mysqli_fetch_array( $Traditionaldata );

?>

<link href="style.css" rel="stylesheet" type="text/css">
<table width="195" border="0" cellpadding="0" cellspacing="4">
  <tr>
    <td height="25" colspan="2" class="paratext"> <div align="center">Site Statistics </div></td>
  </tr>
  
  <tr>
    <td width="1%">&nbsp;</td>
    <td width="99%" class="smalltextgrey">Total Members : <span class="smalltextred"><?php echo $Tot['Totalmembers']; ?></span></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">In Active Members : <span class="smalltextred"><?php echo $InA['TotInA']; ?></span></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Active Members : <span class="smalltextred"><?php echo $A['TotA']; ?></span></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Paid Members : <span class="smalltextred"><?php echo $P['TotP']; ?></span></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Featured Members : <span class="smalltextred"><?php echo $Fea['TotFea']; ?></span></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Platinum Members : <span class="smalltextred"><?php echo $Pla['TotPla']; ?></span></td>
  </tr>
<tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Diamond Members : <span class="smalltextred"><?php echo $Dia['TotDia']; ?></span></td>
  </tr>
<tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Gold Members : <span class="smalltextred"><?php echo $Gol['TotGol']; ?></span></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Male Profiles : <span class="smalltextred"><?php echo $Male['TotMale']; ?></span></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Female Profiles : <span class="smalltextred"><?php echo $Female['TotFemale']; ?></span></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Amharic : <span class="smalltextred"><?php echo $Amharic['TotHindus']; ?></span></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Christians : <span class="smalltextred"><?php echo $Christ['TotChrist']; ?></span></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Muslims : <span class="smalltextred"><?php echo $Muslims['TotMuslims']; ?></span> </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td class="smalltextgrey">Traditional : <span class="smalltextred"><?php echo $Traditional['TotTraditional']; ?></span> </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
