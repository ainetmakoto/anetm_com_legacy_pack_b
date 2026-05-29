<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_RESERV_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_RESERV_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT
$reserv_khn_ID=$Reserv_khn_ID;  //INSERT

$Pistrroumu_khn_id = $roumu_khn_ID;
$Pistrreserv_khn_id = $reserv_khn_ID;


$Syorimsg = '';
$sts=10;


       	$reservname    = COV_SINGQSTR2($reservname);
       	$reservprice   = COV_SINGQSTR2($reservprice);
       	$reservsel   = COV_SINGQSTR2($reservsel);
       	$reservmin   = COV_SINGQSTR2($reservmin);
       	$reservendtime   = COV_SINGQSTR2($reservendtime);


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

		if (strlen($reservname) == 0 ) {
			$InputErrMsg1 = "名称がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}


		$PistrKENSAK = "reserv_khn_id = '$Pistrreserv_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加



			SQL_INS_ROM1020_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';
	        	//$Syorimsg = '追加しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID.'/reservsuryo'.$reservsuryo.$reservname;

			$PistrKENSAK = "reservname='$reservname'";
			$PistrKENSAK .= " and sts='10'";
			$PistrORDERBY = "reserv_khn_id desc";
			$PistrLIMIT = "1";
			SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);

			       	$Reserv_khn_ID = $ref['reserv_khn_id'];

				$Pistrreserv_khn_id = $reserv_khn_id;


                                //ID系のみ
                                $reserv_khn_ID=$Reserv_khn_ID;  //INSERT

			}
		}else{
			SQL_UPD_ROM1020_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '更新しました。';
	        	//$Syorimsg = '更新しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID;
		}

		//今追加したセンターを取り出します。




	}else if ($AC == 'ADEL') {
	//削除ボタン

/*
		$PistrKENSAK = "reserv_khn_id='$Pistrreserv_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに削除されています。';
		}else{
			SQL_DEL_ROM1020_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '削除しました。';
		}
*/
                $Sts=30;
		$PistrKENSAK = "reserv_khn_id='$Pistrreserv_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでにキャンセルされています。';
		}else{
			$PistrRESERV_KHN_ID = $Pistrreserv_khn_id;
			SQL_UPD_ROM1020_STS($PiobjRDB_Database);
	        	$Syorimsg = 'キャンセルしました。';
		}

	}else if ($AC == 'AOK') {
	//復活ボタン

/*
		$PistrKENSAK = "reserv_khn_id='$Pistrreserv_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに削除されています。';
		}else{
			SQL_DEL_ROM1020_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '削除しました。';
		}
*/
                $Sts=10;
		$PistrKENSAK = "reserv_khn_id='$Pistrreserv_khn_id'";
		$PistrKENSAK .= " and sts='30'";
		SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに予約されています。';
		}else{
			SQL_UPD_ROM1020_STS($PiobjRDB_Database);
	        	$Syorimsg = '予約しました。';
		}

	}


	$AC='';

       	$reservorder    = '';
       	$reservcmnt   = '';
       	$user_khn_id   = '';
       	$svstime_khn_id   = '';
       	$svstype_khn_id   = '';
       	$roumu_khn_id   = '';
       	$reservlat   = '';
       	$reservlon   = '';
       	$reservacc   = '';
       	$strymd   = '';
       	$strtim   = '';
       	$endymd   = '';
       	$endtim   = '';


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mmUser.php?SC=dsp_user_roumureservlist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mmUser.php?SC=dsp_user_roumureservlist&$key_line"; //初期画面へ戻るとき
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
