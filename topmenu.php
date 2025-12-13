<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
};;
if(!isset($_SESSION['myusername']))

{ 
?>		

		MEMBER NOT LOGGED IN
		<p><img src="pics/menu.jpg" width="780" height="37" border="0" usemap="#MapMap" />
		  <map name="MapMap" id="MapMap">
		    <area shape="rect" coords="8,4,51,22" href="index.php" />
            <area shape="rect" coords="69,6,146,22" href="registration1.php" />
            <area shape="rect" coords="168,5,255,22" href="login.php" />
            <area shape="rect" coords="280,5,369,20" href="searchoption.php" />
            <area shape="rect" coords="394,4,472,20" href="membership.php" />
            <area shape="rect" coords="496,5,526,19" href="help.php" />
            <area shape="rect" coords="549,5,651,20" href="successstory.php"/>
            <area shape="rect" coords="669,4,771,19" href="paymentoptions.php" />
          </map>
		  </p>
		  <?
		
		  
		 
}
else
{ 
 ?>
	      <!-- MEMBER LOGGED IN -->
		  
	      <!-- <img src="pics/menu_login.jpg" width="780" height="37" border="0" usemap="#Map3Map" />
	      <map name="Map3Map" id="Map3Map">
	        <area shape="rect" coords="15,3,101,24" href="mymatri.php" />
	        <area shape="rect" coords="143,4,250,24" href="searchoption.php" />
	        <area shape="rect" coords="294,6,425,22" href="myint.php" />
	        <area shape="rect" coords="459,4,537,19" href="mymessage.php" />
	        <area shape="rect" coords="579,3,681,21" href="membership.php" />
	        <area shape="rect" coords="723,5,772,21" href="logout.php" />
          </map> -->
		  <HTML>
<HEAD>
<TITLE><?php echo $info['Title']; ?></TITLE>
<LINK href="style.css" rel="stylesheet" type="text/css">
<nav class="navbar navbar-default " role="navigation">
  <div class="container-fluid">
    <div class="navbar-header">
	  	<div class="horizontal-menu">
        <ul>
            <li><a href="mymatri.php" class="active">Home</a></li>


            <li id="lgout"><a id="lgout" href="logout.php">logout</a></li>
        </ul>
    </div>
    </div>
  </div>
</nav>

</HEAD>
</HTML>
	      <?php 
		 };  ?>
