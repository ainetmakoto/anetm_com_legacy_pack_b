<?PHP require_once "pageHeadCenter.php";?>
<?PHP require_once "pageNavigationCenter.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS4010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT
$oproll_khn_ID=$Wkoproll_khn_ID;  //INSERT

$Pistrroumu_khn_id = $roumu_khn_ID;
$Pistroproll_khn_id = $oproll_khn_ID;


$Syorimsg = '';
$sts=10;


       	//$oprollname    = COV_SINGQSTR2($oprollname);
       	//$oprollsuryo   = COV_SINGQSTR2($oprollsuryo);
       	//$oprollimg01   = COV_SINGQSTR2($oprollimg01);

	$oprolllv    = COV_SINGQSTR2($oprolllv);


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

		if (strlen($oprolllv) == 0 ) {
			$InputErrMsg1 = "アクセスレベル名称がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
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

		$PistrKENSAK = "oproll_khn_id = '$Pistroproll_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS4010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加



			SQL_INS_SPS4010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';
	        	//$Syorimsg = '追加しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID.'/oprollsuryo'.$oprollsuryo.$oprollname;

			$PistrKENSAK = "oprolllv='$oprolllv'";
			$PistrKENSAK .= " and sts='10'";
			$PistrORDERBY = "oproll_khn_id desc";
			$PistrLIMIT = "1";
			SQL_CHK_SPS4010_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);

			       	$oproll_khn_ID = $ref['oproll_khn_id'];

				$Pistroproll_khn_id = $oproll_khn_id;


                                //ID系のみ
                                $oproll_khn_ID=$oproll_khn_ID;  //INSERT

			}
		}else{
			SQL_UPD_SPS4010_UNIQKEY($PiobjRDB_Database);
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
		if ( $upload_f_oprollimg01 == '1'){
			$copyfmoto = "uptmp/$maindir/$subdir"."/".$oprollimg01;
			$copyfsaki = "upimg/$maindir/$subdir"."/".$oprollimg01;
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

		$PistrKENSAK = "oproll_khn_id='$Pistroproll_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS4010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに削除されています。';
		}else{
			SQL_DEL_SPS4010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '削除しました。';
		}


	}


	$AC='';

       	$oprolllv    = '';
       	//$oprollsuryo = '';
       	//$oprollimg01   = '';


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mmCenter.php?SC=dsp_centeroprolllist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mmCenter.php?SC=dsp_centeroprolllist&$key_line"; //初期画面へ戻るとき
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
