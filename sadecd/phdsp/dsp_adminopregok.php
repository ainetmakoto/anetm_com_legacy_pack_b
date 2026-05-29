<?PHP require_once "pageHeadAdmin.php";?>
<?PHP require_once "pageNavigationAdmin.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS1011.php");

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

$PistrADMIN_KHN_ID = $Admin_khn_ID;
$Syorimsg = '';
$Sts=10;


	if ($AC == 'AEND') {
	//完了ボタン

        	$Syorimsg = '終了しました。';

	}else if ($AC == 'AINS') {
	//登録ボタン

		//$TCenteropname=COV_TAGSTR($Centeropname);
		//$TCenteropnamekana=COV_TAGSTR($Centeropnamekana);
		//$TPass=COV_TAGSTR($Pass);
		//$TEmail=COV_TAGSTR($Email);
		//$TPass=COV_TAGSTR($Pass);

		if (strlen($Adminname) == 0 ) {
			$InputErrMsg1 = "管理者名がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}

		if (strlen($LoginID) == 0 ) {
			$InputErrMsg1 = "ログインＩＤがスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}
		if (strlen($Pass) == 0 ) {
			$InputErrMsg1 = "パスワードがスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}


		//重複するログインＩＤは許さないのでチェックします

		$PistrKENSAK = "LOGINID = '$LoginID'";
		$PistrKENSAK .= " and STS='10'";
		$PistrKENSAK .= " and ADMIN_KHN_ID<>'$PistrADMIN_KHN_ID'";
		SQL_CHK_SPS1011_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		}else{
			$InputErrMsg1 = "すでにそのＩＤは使われています。";
			$InputErrMsg2 = "別のＩＤで登録してください。";
			DSP_INPUTERRMSG();
		}

		//ログインＩＤの先頭に // ダブルスラッシュは予約語のため使えないように致します
		if (substr($LoginID,0,2) == '//' ) {
			$InputErrMsg1 = "すでにそのＩＤは使われています。";
			$InputErrMsg2 = "別のＩＤで登録してください。";
			DSP_INPUTERRMSG();
		}


		$PistrKENSAK = "ADMIN_KHN_ID='$PistrADMIN_KHN_ID'";
		$PistrKENSAK .= " and STS='10'";
		SQL_CHK_SPS1011_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
			SQL_INS_SPS1011_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';

			$PistrKENSAK = "ADMINNAME='$Adminname'";
			$PistrKENSAK .= " and STS='10'";
			$PistrORDERBY = "ADMIN_KHN_ID desc";
			$PistrLIMIT = "1";
			SQL_CHK_SPS1011_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);
			       	$Adminname = $ref['ADMINNAME'];
			       	$Admin_khn_ID = $ref['ADMIN_KHN_ID'];

				$PistrADMIN_KHN_ID = $Admin_khn_ID;

			}
		}else{
			SQL_UPD_SPS1011_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '更新しました。';
		}

		//今追加したセンターを取り出します。





	}else if ($AC == 'ADEL') {
	//削除ボタン

		$PistrKENSAK = "ADMIN_KHN_ID='$PistrADMIN_KHN_ID'";
		$PistrKENSAK .= " and STS='10'";
		SQL_CHK_SPS1011_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに解約されています。';
		}else{
			SQL_DEL_SPS1011_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '解約しました。';
		}


	}


	$AC='';

	$Admin_khn_ID='';
	$Adminname='';
	$LoginID='';
	$Pass='';


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mmAdmin.php?SC=dsp_adminoplist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mmAdmin.php?SC=dsp_adminoplist&$key_line"; //初期画面へ戻るとき
	}


	$htmlbody .= "<br>\n";
	#$htmlbody .= "正常に処理は終了しました。\n";
	#$htmlbody .= "画面を読み込んでいます。しばらくお待ちください・・・。\n";
	$htmlbody .= "<font color=#CCCCCC>処理を行なっています。しばらくお待ちください・・・。</font>\n";
	$htmlbody .= "              <br>\n";
	#$htmlbody .= "<a href=\"$PCCGINAME_00?SC=DSP_SYSMAINMENU&$key_line\" ><font size=\"4\" color=\"#000099\">・メニューへ戻る</font></a><br>\n";
	#$htmlbody .= "<br>\n";
	#$htmlbody .= "このページは、ここまま閉じて下さい。<br>\n";
	#$htmlbody .= "<input type=\"button\" name=\"Close\" value=\"閉じる\" onClick=javascript:window.close(); \n";
	#$htmlbody .= "style=\"font-family:ＭＳ Ｐゴシック, Osaka;font-size:16pt;color:#000000;border:1 solid #6633FF; background-color:#9966FF; color:#FFFFFF\"\n";
	#$htmlbody .= ">\n";

	$htmlbody .= "	<SCRIPT language=JavaScript>\n";
	$htmlbody .= " <!--\n";
	$htmlbody .= "		document.location.href = '$Urlnam';\n";
	$htmlbody .= "	//-->\n";
	$htmlbody .= "	</SCRIPT>\n";



	$htmlbody .= "<br />\n";
	$htmlbody .= "<br />\n";




	echo $htmlbody ;

?>

<?PHP require_once "phdsp/dsp_forml.php";?>

    <!-- Custom Theme JavaScript Futta -->
    <script src="js/scripts-futta.js"></script>

<!-- Contents End -->

<!-- futta -->

<?PHP require_once "pageFoot.php";?>
