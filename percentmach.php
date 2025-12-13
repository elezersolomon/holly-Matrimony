
<?








function Matchpercent($a,$b,$c,$d,$e,$f){
$x=0;
if($b = $_SESSION['PE_Religion']){$x += 1;};
if($c = $_SESSION['PE_FromAge'] & $c >=$_SESSION['PE_ToAge']){$x+= 1;};
if($d = $_SESSION['PE_MotherTongue']){$x+= 1;};
if($e = $_SESSION['PE_Height']){$x+= 1;};
if($f = $_SESSION['PE_Complexion']){$x+= 1;};


$matchpercent = '';
if($x=1){$matchpercent= '10%';}
if($x=2){$matchpercent= '20%';}
if($x=3){$matchpercent= '30%';}
if($x=4){$matchpercent= '40%';}
if($x=5){$matchpercent= '50%';}
if($x=6){$matchpercent= '60%';}
if($x=7){$matchpercent= '70%';}


echo "$matchpercent";

}
?>