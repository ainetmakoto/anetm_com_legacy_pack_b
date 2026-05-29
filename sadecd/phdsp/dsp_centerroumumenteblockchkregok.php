<?PHP require_once "pageHeadCenter.php";?>
<?PHP require_once "pageNavigationCenter.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4020.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4025.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT
$menteblock_khn_ID=$Menteblock_khn_ID;  //INSERT
$menteblockchk_khn_ID=$Menteblockchk_khn_ID;  //INSERT

$Pistrroumu_khn_id = $roumu_khn_ID;
$Pistrmenteblock_khn_id = $menteblock_khn_ID;
$Pistrmenteblockchk_khn_id = $menteblockchk_khn_ID;


$Syorimsg = '';
$sts=10;


       	$menteblockchkkin    = COV_SINGQSTR2($menteblockchkkin);
       	$menteblockchkname   = COV_SINGQSTR2($menteblockchkname);
       	$menteblockchkdspjyun   = COV_SINGQSTR2($menteblockchkdspjyun);
       	//$menteblockchkimg01   = COV_SINGQSTR2($menteblockchkimg01);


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

		if (strlen($menteblockchkname) == 0 ) {
			$InputErrMsg1 = "ルームチェックの項目名称がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}

		//if (strlen($menteblockchkkin) == 0 ) {
		//	$InputErrMsg1 = "ルームチェックの項目がスペースです。";
		//	$InputErrMsg2 = "スペースは登録できません。";
		//	DSP_INPUTERRMSG();
		//}

		if (strlen($menteblockchkdspjyun) == 0 ) {
			$InputErrMsg1 = "ルームチェックの項目表示順がスペースです。";
			$InputErrMsg2 = "半角の数字で 0-999999 の範囲で入力してください。";
			DSP_INPUTERRMSG();
		}

		if ( $menteblockchkdspjyun < 0 && $menteblockchkdspjyun > 999999 ) {
			$InputErrMsg1 = "ルームチェックの項目表示順が範囲外です。";
			$InputErrMsg2 = "半角の数字で 0-999999 の範囲で入力してください。";
			DSP_INPUTERRMSG();
		}


		$PistrKENSAK = "menteblockchk_khn_id = '$Pistrmenteblockchk_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_RMT4025_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加



			SQL_INS_RMT4025_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';
	        	//$Syorimsg = '追加しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID.'/menteblockchksuryo'.$menteblockchksuryo.$menteblockchkname;

			$PistrKENSAK = "menteblockchkname='$menteblockchkname'";
			$PistrKENSAK .= " and sts='10'";
			$PistrORDERBY = "menteblockchk_khn_id desc";
			$PistrLIMIT = "1";
			SQL_CHK_RMT4025_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);

			       	$Menteblockchk_khn_ID = $ref['menteblockchk_khn_id'];

				$Pistrmenteblockchk_khn_id = $menteblockchk_khn_id;


                                //ID系のみ
                                $menteblockchk_khn_ID=$Menteblockchk_khn_ID;  //INSERT

			}
		}else{
			SQL_UPD_RMT4025_UNIQKEY($PiobjRDB_Database);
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
		if ( $upload_f_menteblockchkimg01 == '1'){
			$copyfmoto = "uptmp/$maindir/$subdir"."/".$menteblockchkimg01;
			$copyfsaki = "upimg/$maindir/$subdir"."/".$menteblockchkimg01;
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

		$PistrKENSAK = "menteblockchk_khn_id='$Pistrmenteblockchk_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_RMT4025_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに削除されています。';
		}else{
			SQL_DEL_RMT4025_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '削除しました。';
		}


	}


	$AC='';

       	$menteblockchkkin    = '';
       	$menteblockchkname = '';
       	//$menteblockchkimg01   = '';


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&AC=$menteblock_khn_ID&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mm.php?SC=dsp_centerroumumenteblockchklist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mm.php?SC=dsp_centerroumumenteblockchklist&$key_line"; //初期画面へ戻るとき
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

<?PHP require_once "pageFootCenter.php";?>
