<?PHP require_once "pageHeadAdmin.php";?>
<?PHP require_once "pageNavigationAdmin.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2010.php");
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2011.php");

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

$PistrCENTER_KHN_ID = $Center_khn_ID;
$PistrCENTEROP_KHN_ID = $Centerop_khn_ID;
$Syorimsg = '';
$sts=10;

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$Pistrcenter_khn_id = $center_khn_ID;


$centerpkgtaikin=0;
$centerpkgrmt=0;

       	$centername     = COV_SINGQSTR2(trim($centername));
       	$centernamekana = COV_SINGQSTR2(trim($centernamekana));
       	$center_khn_id  = COV_SINGQSTR2(trim($center_khn_id));
       	$centerjtelno   = COV_SINGQSTR2(trim($centerjtelno));
       	$centerhtelno   = COV_SINGQSTR2(trim($centerhtelno));
       	$centerzip      = COV_SINGQSTR2(trim($centerzip));
       	$centeradr1     = COV_SINGQSTR2(trim($centeradr1));
       	$centeradr2     = COV_SINGQSTR2(trim($centeradr2));
       	$centeradr3     = COV_SINGQSTR2(trim($centeradr3));
       	$centeremail    = COV_SINGQSTR2(trim($centeremail));
       	$centersitename = COV_SINGQSTR2(trim($centersitename));
       	$centersitedir  = COV_SINGQSTR2(trim($centersitedir));
       	$centertelemail = COV_SINGQSTR2(trim($centertelemail));


	if (strlen($centerpkgtaikinstaymd)>=10){
		$centerpkgtaikinstaymd = substr($centerpkgtaikinstaymd,0,4).substr($centerpkgtaikinstaymd,5,2).substr($centerpkgtaikinstaymd,8,2);
	}else{
		$centerpkgtaikinstaymd = "00000000";
	}
	if (strlen($centerpkgtaikinendymd)>=10){
		$centerpkgtaikinendymd = substr($centerpkgtaikinendymd,0,4).substr($centerpkgtaikinendymd,5,2).substr($centerpkgtaikinendymd,8,2);
	}else{
		$centerpkgtaikinendymd = "00000000";
	}

	if (strlen($centerpkgrmtstaymd)>=10){
		$centerpkgrmtstaymd = substr($centerpkgrmtstaymd,0,4).substr($centerpkgrmtstaymd,5,2).substr($centerpkgrmtstaymd,8,2);
	}else{
		$centerpkgrmtstaymd = "00000000";
	}
	if (strlen($centerpkgrmtendymd)>=10){
		$centerpkgrmtendymd = substr($centerpkgrmtendymd,0,4).substr($centerpkgrmtendymd,5,2).substr($centerpkgrmtendymd,8,2);
	}else{
		$centerpkgrmtendymd = "00000000";
	}


	if ($AC == 'AEND') {
	//完了ボタン

        	$Syorimsg = '終了しました。';

	}else if ($AC == 'AINS') {
	//登録ボタン

		//$TCentername=COV_TAGSTR($Centername);
		//$TCenternamekana=COV_TAGSTR($Centernamekana);
		//$TPass=COV_TAGSTR($Pass);
		//$TEmail=COV_TAGSTR($Email);
		//$TPass=COV_TAGSTR($Pass);

		if (strlen($centername) == 0 ) {
			$InputErrMsg1 = "名称がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}
		if (strlen($centersitedir) == 0 ) {
			$InputErrMsg1 = "サイトディレクトリがスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}

		

		$PistrKENSAK = "center_khn_id='$PistrCENTER_KHN_ID'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS2010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
			SQL_INS_SPS2010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';



//echo "dbcon_db_err=".$dbcon_db_err."<br>\n";
//echo "dbcon_db_err=".$GLOBALS['dbcon_db_err']."<br>\n";



//sql_commit($PiobjRDB_Database);

			$PistrKENSAK = "centername='$centername'";
			$PistrKENSAK .= " and sts='10'";
			$PistrORDERBY = "center_khn_id desc";
			$PistrLIMIT = "1";
			SQL_CHK_SPS2010_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);
			       	$centername = $ref['centername'];
			       	$centernamekana = $ref['centernamekana'];
			       	//$centerop_khn_id = $ref['centerop_khn_id'];
			       	$Center_khn_ID = $ref['center_khn_id'];

				//ID系のみ
				$center_khn_ID=$Center_khn_ID;  //INSERT


				$PistrCENTER_KHN_ID = $Center_khn_ID;
				$PistrCENTEROP_KHN_ID = $Centerop_khn_ID;

			}
		}else{
			SQL_UPD_SPS2010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '更新しました。';
		}



		/*
		if (file_exists("../$centersitedir")){
		}else{
			mkdir("../$centersitedir", 0777);
		}
		*/


//20190414

		$fp = fopen("param/param_sadecd-".$centersitedir.".php", "w");
		$wrtstr="";
		$wrtstr .= "<?php\r\n";
		$wrtstr .= "\$center_khn_id='".$center_khn_ID."';\r\n";
		$wrtstr .= "?>\r\n";
		fwrite($fp, $wrtstr);
		fclose($fp);
		chmod("param/param_sadecd-".$centersitedir.".php",0777);


		//$target = $PCMOJPATH;
		//$link = "../$centersitedir";
		//symlink($target, $link);
		//$cmd = "ln -s /virtual/roumu/public_html/www.anetm.com/roumu testlink";
		$cmd = "ln -s $PCMOJPATH"."sadecd ../sadecd-"."$centersitedir";
		exec($cmd, $arr, $res);

//20190414


		//今追加したセンターを取り出します。


		//$LoginID = "/".(substr($Center_khn_ID,0,10)).$sec; // /で始まるIDは、一般では指定できない。管理者の予約語にする 語尾にマジックナンバーを追加しておく
		//$Pass = "/".(substr($Center_khn_ID,0,10)).$sec; // /で始まるIDは、一般では指定できない。管理者の予約語にする 語尾にマジックナンバーを追加しておく
		$loginID = "//".(substr($Center_khn_ID,0,10)); // /で始まるIDは、一般では指定できない。管理者の予約語にする 
		$pass = "//".(substr($Center_khn_ID,0,10)); // /で始まるIDは、一般では指定できない。管理者の予約語にする 
		//オペレーターも自動的に登録する
		$PistrKENSAK = "center_khn_id='$PistrCENTER_KHN_ID'";
		//$PistrKENSAK .= " and CENTEROP_KHN_ID='$PistrCENTEROP_KHN_ID'";
		$PistrKENSAK .= " and loginid='$loginID'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS2011_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
			$opnamesei = $centername;
			$opnamemei = "代表";
			$opnameseikana = $centernamekana;
			$opnamemeikana = "ダイヒョウ";
			//$center_khn_id=$Center_khn_ID;
			SQL_INS_SPS2011_UNIQKEY($PiobjRDB_Database);
		}else{
			//SQL_UPD_SPS2011_UNIQKEY($PiobjRDB_Database);
		}

		//ＩＤＭも自動的に登録する




	//勤怠管理者
		//$LoginID = "/".(substr($Center_khn_ID,0,10)).$sec; // /で始まるIDは、一般では指定できない。管理者の予約語にする 語尾にマジックナンバーを追加しておく
		//$Pass = "/".(substr($Center_khn_ID,0,10)).$sec; // /で始まるIDは、一般では指定できない。管理者の予約語にする 語尾にマジックナンバーを追加しておく
		$loginID = "sadecd".$centersitedir; // /で始まるIDは、一般では指定できない。管理者の予約語にする 
		$pass = "sadecd".$centersitedir."1234"; // /で始まるIDは、一般では指定できない。管理者の予約語にする 
		//オペレーターも自動的に登録する
		$PistrKENSAK = "center_khn_id='$PistrCENTER_KHN_ID'";
		//$PistrKENSAK .= " and CENTEROP_KHN_ID='$PistrCENTEROP_KHN_ID'";
		$PistrKENSAK .= " and loginid='$loginID'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS2011_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
			$opnamesei = $centername;
			$opnamemei = "管理者";
			$opnameseikana = $centernamekana;
			$opnamemeikana = "カンリシャ";
			//$center_khn_id=$Center_khn_ID;
			SQL_INS_SPS2011_UNIQKEY($PiobjRDB_Database);
		}else{
			//SQL_UPD_SPS2011_UNIQKEY($PiobjRDB_Database);
		}





	//龍野さん管理者
		//$LoginID = "/".(substr($Center_khn_ID,0,10)).$sec; // /で始まるIDは、一般では指定できない。管理者の予約語にする 語尾にマジックナンバーを追加しておく
		//$Pass = "/".(substr($Center_khn_ID,0,10)).$sec; // /で始まるIDは、一般では指定できない。管理者の予約語にする 語尾にマジックナンバーを追加しておく
		$loginID = "nozaki".$centersitedir; // /で始まるIDは、一般では指定できない。管理者の予約語にする 
		$pass = "nozaki".$centersitedir."sadecd"; // /で始まるIDは、一般では指定できない。管理者の予約語にする 
		//オペレーターも自動的に登録する
		$PistrKENSAK = "center_khn_id='$PistrCENTER_KHN_ID'";
		//$PistrKENSAK .= " and CENTEROP_KHN_ID='$PistrCENTEROP_KHN_ID'";
		$PistrKENSAK .= " and loginid='$loginID'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS2011_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
			$opnamesei = $centername;
			$opnamemei = "野崎管理者";
			$opnameseikana = $centernamekana;
			$opnamemeikana = "ノザキカンリシャ";
			//$center_khn_id=$Center_khn_ID;
			SQL_INS_SPS2011_UNIQKEY($PiobjRDB_Database);
		}else{
			//SQL_UPD_SPS2011_UNIQKEY($PiobjRDB_Database);
		}




	//鶴丸管理者
		//$LoginID = "/".(substr($Center_khn_ID,0,10)).$sec; // /で始まるIDは、一般では指定できない。管理者の予約語にする 語尾にマジックナンバーを追加しておく
		//$Pass = "/".(substr($Center_khn_ID,0,10)).$sec; // /で始まるIDは、一般では指定できない。管理者の予約語にする 語尾にマジックナンバーを追加しておく
		$loginID = "tsurumaru".$centersitedir; // /で始まるIDは、一般では指定できない。管理者の予約語にする 
		$pass = "tsurumaru".$centersitedir."0801"; // /で始まるIDは、一般では指定できない。管理者の予約語にする 
		//オペレーターも自動的に登録する
		$PistrKENSAK = "center_khn_id='$PistrCENTER_KHN_ID'";
		//$PistrKENSAK .= " and CENTEROP_KHN_ID='$PistrCENTEROP_KHN_ID'";
		$PistrKENSAK .= " and loginid='$loginID'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS2011_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
			$opnamesei = $centername;
			$opnamemei = "鶴丸管理者";
			$opnameseikana = $centernamekana;
			$opnamemeikana = "ツルマルカンリシャ";
			//$center_khn_id=$Center_khn_ID;
			SQL_INS_SPS2011_UNIQKEY($PiobjRDB_Database);
		}else{
			//SQL_UPD_SPS2011_UNIQKEY($PiobjRDB_Database);
		}


	}else if ($AC == 'ADEL') {
	//削除ボタン

		$PistrKENSAK = "center_khn_id='$PistrCENTER_KHN_ID'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS2010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに削除されています。';
		}else{
			SQL_DEL_SPS2010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '削除しました。';
		}

		//オペレーターも自動的に削除する
		$PistrKENSAK = "center_khn_id='$PistrCENTER_KHN_ID'";
		//$PistrKENSAK .= " and CENTEROP_KHN_ID='$PistrCENTEROP_KHN_ID'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS2011_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		}else{
			SQL_DEL_SPS2011_UNIQKEY($PiobjRDB_Database);
		}


	}


	$AC='';

	$center_khn_id='';
	$centerop_khn_id='';
	$centername='';
	$centernamekana='';
	$opnamesei='';
	$opnamemei='';
	$opnameseikana='';
	$opnamemeikana='';
	$loginid='';
	$pass='';
       	$centersitename = '';
       	$centersitedir  = '';
       	$centertelemail = '';

//exit;

	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mmAdmin.php?SC=dsp_centerlist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mmAdmin.php?SC=dsp_centerlist&$key_line"; //初期画面へ戻るとき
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
