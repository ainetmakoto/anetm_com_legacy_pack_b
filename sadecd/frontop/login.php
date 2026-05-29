<?PHP

//勤怠（本部画面）
$_SESSION['OPLOGINFLG']=1;  //0:一般 1:従業員（労務管理）

	//日付と時刻の取得
	$Hizuke = date ("H:i:s Y/m/d w");

	$year = substr($Hizuke,9,4);
	$mon = substr($Hizuke,14,2);
	$mday = substr($Hizuke,17,2);
	$hour = substr($Hizuke,0,2);
	$min = substr($Hizuke,3,2);
	$sec = substr($Hizuke,6,2);
	$wday = substr($Hizuke,20,1);
	//GETリンクの語尾
	$linkdelimiter = $sec.$hour.$year.$mon.$mday.$min;

	$urldir=explode("/",$_SERVER['SCRIPT_FILENAME']);
	//echo count($urldir)."<br>\n";
	$urllast=$urldir[count($urldir)-3];
	//echo $urllast."<br>\n";

	header("Location:http://www.anetm.com/".$urllast."/mmOp.php?SC=dsp_helptop&jop=1&".$linkdelimiter);  

	exit();  
?>
