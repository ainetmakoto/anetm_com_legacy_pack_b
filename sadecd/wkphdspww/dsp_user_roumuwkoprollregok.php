<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT
$wkoproll_khn_ID=$Wkoproll_khn_ID;  //INSERT

$Pistrroumu_khn_id = $roumu_khn_ID;
$Pistrwkoproll_khn_id = $wkoproll_khn_ID;


$Syorimsg = '';
$sts=10;


       	//$wkoprollname    = COV_SINGQSTR2($wkoprollname);
       	//$wkoprollsuryo   = COV_SINGQSTR2($wkoprollsuryo);
       	//$wkoprollimg01   = COV_SINGQSTR2($wkoprollimg01);

	$wkoprolllv    = COV_SINGQSTR2($wkoprolllv);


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

		if (strlen($wkoprolllv) == 0 ) {
			$InputErrMsg1 = "アクセスレベル名称がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}


		$chkflg=0;
		if ($chk_wkoprollscok === "on"){
			$wkoprollscok="1";
			$chkflg=1;
		}else{
			$wkoprollscok="0";
		}
		if ($chk_wkoprollscupd === "on"){
			$wkoprollscupd="1";
			$chkflg=1;
		}else{
			$wkoprollscupd="0";
		}
		if ($chk_wkoprollkintaiupd === "on"){
			$wkoprollkintaiupd="1";
			$chkflg=1;
		}else{
			$wkoprollkintaiupd="0";
		}
		if ($chk_wkoprolltisoupd === "on"){
			$wkoprolltisoupd="1";
			$chkflg=1;
		}else{
			$wkoprolltisoupd="0";
		}
		if ($chk_wkoprollteateupd === "on"){
			$wkoprollteateupd="1";
			$chkflg=1;
		}else{
			$wkoprollteateupd="0";
		}
		if ($chk_wkoprolljyugyoupd === "on"){
			$wkoprolljyugyoupd="1";
			$chkflg=1;
		}else{
			$wkoprolljyugyoupd="0";
		}
		if ($chk_wkoprollooiriupd === "on"){
			$wkoprollooiriupd="1";
			$chkflg=1;
		}else{
			$wkoprollooiriupd="0";
		}
		if ($chk_wkoprollkyuryoupd === "on"){
			$wkoprollkyuryoupd="1";
			$chkflg=1;
		}else{
			$wkoprollkyuryoupd="0";
		}
		if ($chk_wkoprollmaileupd === "on"){
			$wkoprollmaileupd="1";
			$chkflg=1;
		}else{
			$wkoprollmaileupd="0";
		}
		if ($chk_wkoprollscsyokai === "on"){
			$wkoprollscsyokai="1";
			$chkflg=1;
		}else{
			$wkoprollscsyokai="0";
		}
		if ($chk_wkoprollmailesyokai === "on"){
			$wkoprollmailesyokai="1";
			$chkflg=1;
		}else{
			$wkoprollmailesyokai="0";
		}

		$PistrKENSAK = "wkoproll_khn_id = '$Pistrwkoproll_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM4010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加



			SQL_INS_ROM4010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';
	        	//$Syorimsg = '追加しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID.'/wkoprollsuryo'.$wkoprollsuryo.$wkoprollname;

			$PistrKENSAK = "wkoprolllv='$wkoprolllv'";
			$PistrKENSAK .= " and sts='10'";
			$PistrORDERBY = "wkoproll_khn_id desc";
			$PistrLIMIT = "1";
			SQL_CHK_ROM4010_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);

			       	$wkoproll_khn_ID = $ref['wkoproll_khn_id'];

				$Pistrwkoproll_khn_id = $wkoproll_khn_id;


                                //ID系のみ
                                $wkoproll_khn_ID=$wkoproll_khn_ID;  //INSERT

			}
		}else{
			SQL_UPD_ROM4010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '更新しました。';
	        	//$Syorimsg = '更新しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID;
		}

		//今追加したセンターを取り出します。







/*

		$sd = $roumu_khn_ID;  //新規登録時にまだ採番されていないので、ここでしか設定できない 20180219


		$maindir = $md;
		$subdir = $sd;



		if (file_exists("upimg/$maindir")){
		}else{
			mkdir("upimg/$maindir", 0777);
		}
		if (file_exists("upimg/$maindir/$subdir")){
		}else{
			mkdir("upimg/$maindir/$subdir", 0777);
		}


		//画像がアップロードされている場合は、テンポラリーディレクトリよりコピーします
		if ( $upload_f_wkoprollimg01 == '1'){
			$copyfmoto = "uptmp/$maindir/$subdir"."/".$wkoprollimg01;
			$copyfsaki = "upimg/$maindir/$subdir"."/".$wkoprollimg01;
			// varディレクトリにコピーする
			if (copy($copyfmoto, $copyfsaki)) {
			//echo 'コピーしました。';
				chmod($copyfsaki, 0777);
			} else {
			//echo 'コピーできません！';

			}
		}

*/


	}else if ($AC == 'ADEL') {
	//削除ボタン

		$PistrKENSAK = "wkoproll_khn_id='$Pistrwkoproll_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM4010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに削除されています。';
		}else{
			SQL_DEL_ROM4010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '削除しました。';
		}


	}


	$AC='';

       	$wkoprolllv    = '';
       	//$wkoprollsuryo = '';
       	//$wkoprollimg01   = '';


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mmUser.php?SC=dsp_user_roumuwkoprolllist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mmUser.php?SC=dsp_user_roumuwkoprolllist&$key_line"; //初期画面へ戻るとき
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

<?PHP require_once "pageFootUser.php";?>
