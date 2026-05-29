<?PHP require_once "pageHeadCenter.php";?>
<?PHP require_once "pageNavigationCenter.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";


//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT

$Pistrroumu_khn_id = $Roumu_khn_ID;


$Syorimsg = '';
$sts=10;


       	$roumuname    = COV_SINGQSTR2(trim($roumuname));
       	$roumunamekana = COV_SINGQSTR2(trim($roumunamekana));
       	$roumujtelno  = COV_SINGQSTR2(trim($roumujtelno));
       	$roumuhtelno  = COV_SINGQSTR2(trim($roumuhtelno));
       	$roumuemail   = COV_SINGQSTR2(trim($roumuemail));
       	$roumuzip     = COV_SINGQSTR2(trim($roumuzip));
       	$roumuadr1    = COV_SINGQSTR2(trim($roumuadr1));
       	$roumuadr2    = COV_SINGQSTR2(trim($roumuadr2));
       	$roumuadr3    = COV_SINGQSTR2(trim($roumuadr3));
       	$roumugrp     = COV_SINGQSTR2(trim($roumugrp));
       	$roumuarea    = COV_SINGQSTR2(trim($roumuarea));
       	$roumupict    = COV_SINGQSTR2(trim($roumupict));
       	$roumucmnt    = COV_SINGQSTR2(trim($roumucmnt));
       	$roumulat     = COV_SINGQSTR2(trim($roumulat));
       	$roumulon     = COV_SINGQSTR2(trim($roumulon));
       	$roumuimg01   = COV_SINGQSTR2(trim($roumuimg01));
       	$roumuimg02   = COV_SINGQSTR2(trim($roumuimg02));
       	$roumuimg03   = COV_SINGQSTR2(trim($roumuimg03));
       	$roumuimg04   = COV_SINGQSTR2(trim($roumuimg04));
       	$roumuimg05   = COV_SINGQSTR2(trim($roumuimg05));
       	$eighteensts   = COV_SINGQSTR2(trim($eighteensts));
       	$roumutelno  = COV_SINGQSTR2(trim($roumutelno));
       	$roumufaxno  = COV_SINGQSTR2(trim($roumufaxno));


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

		if (strlen($roumuname) == 0 ) {
			$InputErrMsg1 = "名称がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}




		$PistrKENSAK = "roumu_khn_id = '$Pistrroumu_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
			SQL_INS_ROM1010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';

			$PistrKENSAK = "roumuname='$roumuname'";
			$PistrKENSAK .= " and sts='10'";
			$PistrORDERBY = "roumu_khn_id desc";
			$PistrLIMIT = "1";
			SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);

                                $Roumu_khn_ID = $ref['roumu_khn_id'];

				$Pistrroumu_khn_id = $Roumu_khn_ID;

                                //ID系のみ
                                $roumu_khn_ID=$Roumu_khn_ID;  //INSERT


				$Eighteensts=$eighteensts;
				$PistrROUMU_KHN_ID = $Pistrroumu_khn_id;
				SQL_UPD_ROM1010_EIGHTEENSTS($PiobjRDB_Database);

			}
		}else{
			SQL_UPD_ROM1010_UNIQKEY($PiobjRDB_Database);
			$Eighteensts=$eighteensts;
			$PistrROUMU_KHN_ID = $Pistrroumu_khn_id;
			SQL_UPD_ROM1010_EIGHTEENSTS($PiobjRDB_Database);
	        	$Syorimsg = '更新しました。';
	        	//$Syorimsg = '更新しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID;
		}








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
		if ( $upload_f_roumupict == '1'){
			$copyfmoto = "uptmp/$maindir/$subdir"."/".$roumupict;
			$copyfsaki = "upimg/$maindir/$subdir"."/".$roumupict;
			// varディレクトリにコピーする
			if (copy($copyfmoto, $copyfsaki)) {
			//echo 'コピーしました。';
				chmod($copyfsaki, 0777);
			} else {
			//echo 'コピーできません！';

			}
		}
		if ( $upload_f_roumuimg01 == '1'){
			$copyfmoto = "uptmp/$maindir/$subdir"."/".$roumuimg01;
			$copyfsaki = "upimg/$maindir/$subdir"."/".$roumuimg01;
			// varディレクトリにコピーする
			if (copy($copyfmoto, $copyfsaki)) {
			//echo 'コピーしました。';
				chmod($copyfsaki, 0777);
			} else {
			//echo 'コピーできません！';

			}
		}
		if ( $upload_f_roumuimg02 == '1'){
			$copyfmoto = "uptmp/$maindir/$subdir"."/".$roumuimg02;
			$copyfsaki = "upimg/$maindir/$subdir"."/".$roumuimg02;
			// varディレクトリにコピーする
			if (copy($copyfmoto, $copyfsaki)) {
			//echo 'コピーしました。';
				chmod($copyfsaki, 0777);
			} else {
			//echo 'コピーできません！';

			}
		}
		if ( $upload_f_roumuimg03 == '1'){
			$copyfmoto = "uptmp/$maindir/$subdir"."/".$roumuimg03;
			$copyfsaki = "upimg/$maindir/$subdir"."/".$roumuimg03;
			// varディレクトリにコピーする
			if (copy($copyfmoto, $copyfsaki)) {
			//echo 'コピーしました。';
				chmod($copyfsaki, 0777);
			} else {
			//echo 'コピーできません！';

			}
		}
		if ( $upload_f_roumuimg04 == '1'){
			$copyfmoto = "uptmp/$maindir/$subdir"."/".$roumuimg04;
			$copyfsaki = "upimg/$maindir/$subdir"."/".$roumuimg04;
			// varディレクトリにコピーする
			if (copy($copyfmoto, $copyfsaki)) {
			//echo 'コピーしました。';
				chmod($copyfsaki, 0777);
			} else {
			//echo 'コピーできません！';

			}
		}
		if ( $upload_f_roumuimg05 == '1'){
			$copyfmoto = "uptmp/$maindir/$subdir"."/".$roumuimg05;
			$copyfsaki = "upimg/$maindir/$subdir"."/".$roumuimg05;
			// varディレクトリにコピーする
			if (copy($copyfmoto, $copyfsaki)) {
			//echo 'コピーしました。';
				chmod($copyfsaki, 0777);
			} else {
			//echo 'コピーできません！';

			}
		}

		//今追加したセンターを取り出します。

$oprollfull='1';

		//$LoginID = "/".(substr($Office_khn_ID,0,10)).$sec; // /で始まるIDは、一般では指定できない。管理者の予約語にする 語尾にマジックナンバーを追加しておく
		//$Pass = "/".(substr($Office_khn_ID,0,10)).$sec; // /で始まるIDは、一般では指定できない。管理者の予約語にする 語尾にマジックナンバーを追加しておく
		$loginID = "//".(substr($Roumu_khn_ID,0,10)); // /で始まるIDは、一般では指定できない。管理者の予約語にする 
		$pass = "//".(substr($Roumu_khn_ID,0,10)); // /で始まるIDは、一般では指定できない。管理者の予約語にする 
		//オペレーターも自動的に登録する
		$PistrKENSAK = "roumu_khn_id='$Pistrroumu_khn_id'";
		//$PistrKENSAK .= " and OFFICEOP_KHN_ID='$PistrOFFICEOP_KHN_ID'";
		$PistrKENSAK .= " and loginid='$loginID'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1012_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
			$opnamesei = $roumuname;
			$opnamemei = "代表";
			$opnameseikana = $roumunamekana;
			$opnamemeikana = "ダイヒョウ";
			//$center_khn_id=$Office_khn_ID;
			SQL_INS_ROM1012_UNIQKEY($PiobjRDB_Database);
		}else{
			//SQL_UPD_SPS2011_UNIQKEY($PiobjRDB_Database);
		}






	}else if ($AC == 'ADEL') {
	//削除ボタン

		$PistrKENSAK = "roumu_khn_id='$Pistrroumu_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに削除されています。';
		}else{
			SQL_DEL_ROM1010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '削除しました。';
		}

		//オペレーターも自動的に削除する
		$PistrKENSAK = "roumu_khn_id='$Pistrroumu_khn_id'";
		//$PistrKENSAK .= " and OFFICEOP_KHN_ID='$PistrOFFICEOP_KHN_ID'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1012_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		}else{
			SQL_DEL_ROM1012_UNIQKEY($PiobjRDB_Database);
		}

	}


	$AC='';

       	$roumuname    = '';
       	$roumunamekana = '';
       	$roumujtelno  = '';
       	$roumuhtelno  = '';
       	$roumuemail   = '';
       	$roumuzip     = '';
       	$roumuadr1    = '';
       	$roumuadr2    = '';
       	$roumuadr3    = '';
       	$roumugrp     = '';
       	$roumuarea    = '';
       	$roumupict    = '';
       	$roumucmnt    = '';
       	$roumulat     = '';
       	$roumulon     = '';
       	$roumuimg01 = '';
       	$roumuimg02 = '';
       	$roumuimg03 = '';
       	$roumuimg04 = '';
       	$roumuimg05 = '';
	$eighteensts = 0;


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mmCenter.php?SC=dsp_centerroumulist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mmCenter.php?SC=dsp_centerroumulist&$key_line"; //初期画面へ戻るとき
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
