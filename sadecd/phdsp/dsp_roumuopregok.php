<?PHP require_once "pageHeadCenter.php";?>
<?PHP require_once "pageNavigationCenter.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_ROUMUOP_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_ROUMUOP_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT
$roumuop_khn_ID=$Roumuop_khn_ID;  //INSERT

$Pistrroumu_khn_id = $roumu_khn_ID;
$Pistrroumuop_khn_id = $roumuop_khn_ID;


$Syorimsg = '';
$sts=10;


       	$opnamesei    = COV_SINGQSTR2($opnamesei);
       	$opnamemei    = COV_SINGQSTR2($opnamemei);
       	$loginid    = COV_SINGQSTR2($loginid);
       	$pass    = COV_SINGQSTR2($pass);

	$oprollscok    = COV_SINGQSTR2($oprollscok);
	$oprollscupd    = COV_SINGQSTR2($oprollscupd);
	$oprollkintaiupd    = COV_SINGQSTR2($oprollkintaiupd);
	$oprolltisoupd    = COV_SINGQSTR2($oprolltisoupd);
	$oprollteateupd    = COV_SINGQSTR2($oprollteateupd);
	$oprolljyugyoupd    = COV_SINGQSTR2($oprolljyugyoupd);
	$oprollooiriupd    = COV_SINGQSTR2($oprollooiriupd);
	$oprollkyuryoupd    = COV_SINGQSTR2($oprollkyuryoupd);
	$oprollmaileupd    = COV_SINGQSTR2($oprollmaileupd);
	$oprollscsyokai    = COV_SINGQSTR2($oprollscsyokai);
	$oprollmailesyokai    = COV_SINGQSTR2($oprollmailesyokai);

	if ($AC == 'AEND') {
	//完了ボタン

        	$Syorimsg = '終了しました。';

	}else if ($AC == 'AINS') {
	//登録ボタン

		//$TOfficename=COV_TAGSTR($Officename);
		//$TOfficenamekana=COV_TAGSTR($Officenamekana);
		//$TPass=COV_TAGSTR($Pass);
		//$TEmail=COV_TAGSTR($Email);
		//$TPass=COV_TAGSTR($Pass);

		if (strlen($opnamesei) == 0 ) {
			$InputErrMsg1 = "姓がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}
		if (strlen($opnamemei) == 0 ) {
			$InputErrMsg1 = "名がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}
		if (strlen($loginid) == 0 ) {
			$InputErrMsg1 = "ログインIDがスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}
		if (strlen($pass) == 0 ) {
			$InputErrMsg1 = "パスワードがスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}



		if (strlen($loginid) <8 ) {
			$InputErrMsg1 = "ログインIDは８文字以上で入力してください。";
			$InputErrMsg2 = "８文字未満は登録できません。";
			DSP_INPUTERRMSG();
		}
		if (strlen($pass) <8 ) {
			$InputErrMsg1 = "パスワードは８文字以上で入力してください。";
			$InputErrMsg2 = "８文字未満は登録できません。";
			DSP_INPUTERRMSG();
		}


		$chkflg=0;
		if ($chk_oprollscok === "on"){
			$oprollscok="1";
			$chkflg=1;
		}else{
			$oprollscok="0";
		}
		if ($chk_oprollscupd === "on"){
			$oprollscupd="1";
			$chkflg=1;
		}else{
			$oprollscupd="0";
		}
		if ($chk_oprollkintaiupd === "on"){
			$oprollkintaiupd="1";
			$chkflg=1;
		}else{
			$oprollkintaiupd="0";
		}
		if ($chk_oprolltisoupd === "on"){
			$oprolltisoupd="1";
			$chkflg=1;
		}else{
			$oprolltisoupd="0";
		}
		if ($chk_oprollteateupd === "on"){
			$oprollteateupd="1";
			$chkflg=1;
		}else{
			$oprollteateupd="0";
		}
		if ($chk_oprolljyugyoupd === "on"){
			$oprolljyugyoupd="1";
			$chkflg=1;
		}else{
			$oprolljyugyoupd="0";
		}
		if ($chk_oprollooiriupd === "on"){
			$oprollooiriupd="1";
			$chkflg=1;
		}else{
			$oprollooiriupd="0";
		}
		if ($chk_oprollkyuryoupd === "on"){
			$oprollkyuryoupd="1";
			$chkflg=1;
		}else{
			$oprollkyuryoupd="0";
		}
		if ($chk_oprollmaileupd === "on"){
			$oprollmaileupd="1";
			$chkflg=1;
		}else{
			$oprollmaileupd="0";
		}
		if ($chk_oprollscsyokai === "on"){
			$oprollscsyokai="1";
			$chkflg=1;
		}else{
			$oprollscsyokai="0";
		}
		if ($chk_oprollmailesyokai === "on"){
			$oprollmailesyokai="1";
			$chkflg=1;
		}else{
			$oprollmailesyokai="0";
		}


		$PistrKENSAK = "roumuop_khn_id = '$Pistrroumuop_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1012_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加



			SQL_INS_ROM1012_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';
	        	//$Syorimsg = '追加しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID.'/roumuopsuryo'.$roumuopsuryo.$roumuopname;

			$PistrKENSAK = "opnamesei='$opnamesei'";
			$PistrKENSAK .= " and opnamemei='$opnamemei'";
			$PistrKENSAK .= " and loginid='$loginid'";
			$PistrKENSAK .= " and pass='$pass'";
			$PistrKENSAK .= " and sts='10'";
			$PistrORDERBY = "roumuop_khn_id desc";
			$PistrLIMIT = "1";
			SQL_CHK_ROM1012_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);

			       	$Roumuop_khn_ID = $ref['roumuop_khn_id'];

				$Pistrroumuop_khn_id = $roumuop_khn_id;


                                //ID系のみ
                                $roumuop_khn_ID=$Roumuop_khn_ID;  //INSERT

			}
		}else{
			SQL_UPD_ROM1012_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '更新しました。';
	        	//$Syorimsg = '更新しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID;
		}

		//今追加したセンターを取り出します。




	}else if ($AC == 'ADEL') {
	//削除ボタン

		$PistrKENSAK = "roumuop_khn_id='$Pistrroumuop_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1012_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに削除されています。';
		}else{
			SQL_DEL_ROM1012_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '削除しました。';
		}


	}


	$AC='';

       	$opnamesei    = '';
       	$opnamemei   = '';
       	$opnameseikana   = '';
       	$opnamemeikana   = '';
       	$opjtelno   = '';
       	$ophtelno   = '';
       	$opemail   = '';
       	$opzip   = '';
       	$opadr1   = '';
       	$opadr2   = '';
       	$opadr3   = '';
       	$loginid   = '';
       	$pass   = '';


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&roumu_khn_id=$roumu_khn_ID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mmCenter.php?SC=dsp_roumuoplist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mmCenter.php?SC=dsp_roumuoplist&$key_line"; //初期画面へ戻るとき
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
