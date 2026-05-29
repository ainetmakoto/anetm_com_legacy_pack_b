<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4050.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4052.php"); //HTL_SVSTYPE_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT
$mentechk_khn_ID=$Mentechk_khn_ID;  //INSERT
$cust_khn_ID=$Cust_khn_ID;  //INSERT

$Pistrroumu_khn_id = $roumu_khn_ID;
//$Pistrmenteorder_khn_id = $menteorder_khn_ID;

$Pistrmentechk_khn_id = $mentechk_khn_ID;
$Pistrmentechk_khn_ID = $mentechk_khn_ID;


$Syorimsg = '';
$sts=10;

$chkrooprmax=$chkrooprmax;
$chkroopr=0;


$inscnt=0;
$updcnt=0;
$delcnt=0;
$khninsupd=0;

$mentechkmaru=0;
$mentechksankaku=0;
$mentechkbatu=0;
$cnt_mentechkmaru=0;
$cnt_mentechksankaku=0;
$cnt_mentechkbatu=0;


while(1){

	$chkroopr++;
	if ($chkroopr > $chkrooprmax){
		break;
	}

	$VColname = "roumu_khn_id_".$chkroopr;
	$custdayly_roumu_khn_id = $$VColname;
	$custdayly_roumu_khn_ID = $custdayly_roumu_khn_id;


	$VColname = "roumu_khn_id_".$chkroopr;
	$roumu_khn_ID            = $$VColname;

	$VColname = "room_khn_id_".$chkroopr;
	$room_khn_ID             = $$VColname;

	$VColname = "menteblock_khn_id_".$chkroopr;
	$menteblock_khn_ID       = $$VColname;

	$VColname = "menteblockchk_khn_id_".$chkroopr;
	$menteblockchk_khn_ID    = $$VColname;

	$VColname = "mentechkmsi_khn_id_".$chkroopr;
	$mentechkmsi_khn_ID    = $$VColname;
	$Pistrmentechkmsi_khn_id=$mentechkmsi_khn_ID;


	$VColname ="room".$room_khn_ID."Check";
	$roomchk    = $$VColname;

	$VColname ="roomsub".$room_khn_ID.$menteblock_khn_ID."Check";
	$roomsubchk    = $$VColname;


	$VColname ="roomsubdtl".$room_khn_ID.$menteblock_khn_ID.$menteblockchk_khn_ID."Check";
	$roomsubdtlchk    = $$VColname;


//kakunin_roomsubdtl000000000100000000010000000001
	$VColname ="kakunin_roomsubdtl".$room_khn_ID.$menteblock_khn_ID.$menteblockchk_khn_ID."";
	$roomsubdtl_kakunin    = $$VColname;

//roomsubdtl000000000100000000010000000001
//upload_f_roomsubdtl000000000100000000010000000001
//	$VColname ="upload_f_roomsubdtl".$room_khn_ID.$menteblock_khn_ID.$menteblockchk_khn_ID."";
	$VColname ="roomsubdtl".$room_khn_ID.$menteblock_khn_ID.$menteblockchk_khn_ID."";
	$roomsubdtl_upload_f    = $$VColname;


	$VColname ="roomname_".$chkroopr;
	$roomname             = $$VColname;

	$VColname ="menteblockname_".$chkroopr;
	$menteblockname       = $$VColname;

	$VColname ="menteblockchkname_".$chkroopr;
	$menteblockchkname    = $$VColname;


	$VColname ="roomdspjyun_".$chkroopr;
	$roomdspjyun             = $$VColname;

	$VColname ="menteblockdspjyun_".$chkroopr;
	$menteblockdspjyun       = $$VColname;

	$VColname ="menteblockchkdspjyun_".$chkroopr;
	$menteblockchkdspjyun    = $$VColname;

//echo "[".$chkroopr."]"."roumu_khn_ID=".$roumu_khn_ID."<br>\n";
//echo "[".$chkroopr."]"."room_khn_ID=".$room_khn_ID."<br>\n";
//echo "[".$chkroopr."]"."menteblock_khn_ID=".$menteblock_khn_ID."<br>\n";
//echo "[".$chkroopr."]"."menteblockchk_khn_ID=".$menteblockchk_khn_ID."<br>\n";
//echo "[".$chkroopr."]"."roomchk=".$roomchk."<br>\n";
//echo "[".$chkroopr."]"."roomsubchk=".$roomsubchk."<br>\n";
//echo "[".$chkroopr."]"."roomsubdtlchk=".$roomsubdtlchk."<br>\n";
//echo "[".$chkroopr."]"."roomsubdtl_kakunin=".$roomsubdtl_kakunin."<br>\n";
//echo "[".$chkroopr."]"."roomsubdtl_upload_f=".$roomsubdtl_upload_f."<br>\n";
//echo "[".$chkroopr."]"."roomname=".$roomname."<br>\n";
//echo "[".$chkroopr."]"."menteblockname=".$menteblockname."<br>\n";
//echo "[".$chkroopr."]"."menteblockchkname=".$menteblockchkname."<br>\n";


$mentechkkekka01 = $roomsubdtl_kakunin;
$mentechkimage01 = $roomsubdtl_upload_f;
$mentechkmemo01 = '';


	$search_string="◎";
	if(mb_strpos($mentechkkekka01,$search_string, 0, "UTF-8") !== false){
	  //'abcd'のなかに'bc'が含まれている場合
		$cnt_mentechkmaru++;

	}
	$search_string="△";
	if(mb_strpos($mentechkkekka01,$search_string, 0, "UTF-8") !== false){
	  //'abcd'のなかに'bc'が含まれている場合
		$cnt_mentechksankaku++;
	}
	$search_string="×";
	if(mb_strpos($mentechkkekka01,$search_string, 0, "UTF-8") !== false){
	  //'abcd'のなかに'bc'が含まれている場合
		$cnt_mentechkbatu++;
	}

	//$mentechkname='';

	if ( strlen(trim($roomsubdtl_kakunin))>0 && $roomsubdtl_kakunin != '--' ){

		if ($khninsupd == 0){

			$PistrKENSAK = "mentechk_khn_id = '$Pistrmentechk_khn_id'";
			$PistrKENSAK .= " and sts='10'";
			SQL_CHK_RMT4050_ALLKENSAK($PiobjRDB_Database);
			$PistrKENSAK  = "";
			if ($intRet == 0){
			//該当なし


				//$mentechkname = 'チェック '.$Trkymd." ".$Trktim;

				$khninsupd=1;

				$inscnt++;

				SQL_INS_RMT4050_UNIQKEY($PiobjRDB_Database);
		        	$Syorimsg = '追加しました。';

//echo "[".$chkroopr."]"."SQL_INS_RMT4050_UNIQKEY=".$Pistrmentechk_khn_id."<br>\n";


			}else{

				$khninsupd=1;

				$updcnt++;

				SQL_UPD_RMT4050_UNIQKEY($PiobjRDB_Database);
		        	$Syorimsg = '更新しました。';

//echo "[".$chkroopr."]"."SQL_UPD_RMT4050_UNIQKEY=".$Pistrmentechk_khn_id."<br>\n";

			}


			$PistrKENSAK = "mentechkname='$mentechkname'";
			$PistrKENSAK .= " and sts='10'";
			$PistrKENSAK .= " and roumu_khn_id='$roumu_khn_ID'";
			$PistrKENSAK .= " and room_khn_id='$room_khn_ID'";
			$PistrKENSAK .= " and menteblock_khn_id='$menteblock_khn_ID'";
			$PistrKENSAK .= " and center_khn_id='$center_khn_ID'";
			$PistrKENSAK .= " and cust_khn_id='$cust_khn_ID'";
			$PistrORDERBY = "mentechk_khn_id desc";
			$PistrLIMIT = "1";
			SQL_CHK_RMT4050_ALLKENSAK($PiobjRDB_Database);
			$PistrORDERBY = "";
			$PistrLIMIT = "";
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);

			       	//$Kanjya_khn_ID = $ref['kanja_khn_id'];

				//$Pistrkanja_khn_id = $kanja_khn_id;


	                        //ID系のみ
	                        //$kanja_khn_ID=$Kanjya_khn_ID;  //INSERT


			       	$Mentechk_khn_ID = $ref['mentechk_khn_id'];
				$mentechk_khn_id = $Mentechk_khn_ID;
				$Pistrmentechk_khn_id = $mentechk_khn_id;
				$Pistrmentechk_khn_ID = $mentechk_khn_id;

	                        //ID系のみ
	                        $mentechk_khn_ID=$Mentechk_khn_ID;  //INSERT

//echo "[".$chkroopr."]"."SQL_CHK_RMT4050_ALLKENSAK=Pistrmentechk_khn_ID".$Pistrmentechk_khn_ID."<br>\n";


			}



		}


//echo "[".$chkroopr."]"."mentechk_khn_ID=".$mentechk_khn_ID."<br>\n";
//echo "[".$chkroopr."]"."mentechkmsi_khn_ID=".$mentechkmsi_khn_ID."<br>\n";

//echo "[".$chkroopr."]"."Pistrmentechk_khn_id=".$Pistrmentechk_khn_id."<br>\n";
//echo "[".$chkroopr."]"."Pistrmentechkmsi_khn_id=".$Pistrmentechkmsi_khn_id."<br>\n";


		//更新履歴を残す
		//$PistrWORKPLACE_KHN_ID = $roumu_khn_ID;
		//$PistrMENTECHKMSI_KHN_ID = $mentechkmsi_khn_ID;
		//$PistrMENTECHK_KHN_ID = $mentechk_khn_ID;
		//$Sts='30';
		//SQL_UPD_RMT4052_STS($PiobjRDB_Database);
		//$Sts='10';


		$PistrKENSAK = "mentechk_khn_id = '$Pistrmentechk_khn_id'";
		$PistrKENSAK .= " and mentechkmsi_khn_id = '$Pistrmentechkmsi_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_RMT4052_ALLKENSAK($PiobjRDB_Database);
		$PistrKENSAK  = "";
		if ($intRet == 0){
		//該当なし

			$inscnt++;

			SQL_INS_RMT4052_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';

//echo "[".$chkroopr."]"."SQL_INS_RMT4052_UNIQKEY=mentechk_khn_id".$mentechk_khn_id."=mentechkmsi_khn_id".$mentechkmsi_khn_id."<br>\n";

		}else{

			$updcnt++;

			SQL_UPD_RMT4052_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '更新しました。';


//echo "[".$chkroopr."]"."SQL_UPD_RMT4052_UNIQKEY=mentechk_khn_id".$mentechk_khn_id."=mentechkmsi_khn_id".$mentechkmsi_khn_id."<br>\n";

		}

	}else{

	}


//echo "------------------------------------------------------------\n";
//echo "<hr>\n";
//echo "<br>\n";

}

$mentechkmaru    = $cnt_mentechkmaru;
$mentechksankaku = $cnt_mentechksankaku;
$mentechkbatu    = $cnt_mentechkbatu;

//echo "mentechkmaru=".$mentechkmaru."<br>\n";
//echo "mentechksankaku=".$mentechksankaku."<br>\n";
//echo "mentechkbatu=".$mentechkbatu."<br>\n";

	if ($khninsupd == 1){

		$PistrKENSAK = "mentechk_khn_id = '$Pistrmentechk_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_RMT4050_ALLKENSAK($PiobjRDB_Database);
		$PistrKENSAK  = "";
		if ($intRet == 0){
		//該当なし
//
//
//			//$mentechkname = 'チェック '.$Trkymd." ".$Trktim;
//
//			$khninsupd=1;
//
//			$inscnt++;
//
//			SQL_INS_RMT4050_UNIQKEY($PiobjRDB_Database);
//	        	$Syorimsg = '追加しました。';
//
//echo "[".$chkroopr."]"."SQL_INS_RMT4050_UNIQKEY=".$Pistrmentechk_khn_id."<br>\n";


		}else{

			$khninsupd=1;

			$updcnt++;

			SQL_UPD_RMT4050_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '更新しました。';

//echo "[".$chkroopr."]"."SQL_UPD_RMT4050_UNIQKEY=".$Pistrmentechk_khn_id."<br>\n";

		}
	}


	$AC='';

       	$menteorderkin    = '';
       	$menteorderkinmemo = '';
       	//$menteorderimg01   = '';


if ($inscnt == 0 && $delcnt ==0 && $updcnt == 0){
	$Syorimsg = '変更はありません';
}else{
	$Syorimsg = 'チェック記録 ';
	if ($inscnt > 0 ){
		$Syorimsg .= $inscnt.'件追加';
	}
	if ($updcnt > 0 ){
		$Syorimsg .= $updcnt.'件変更';
	}
	if ($delcnt > 0 ){
		$Syorimsg .= $delcnt.'件削除';
	}
	$Syorimsg .= ' しました';
}


//echo $Syorimsg."<br>\n";
//exit;


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mmUser.php?SC=dsp_user_rmtchklist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mmUser.php?SC=dsp_user_rmtchklist&$key_line"; //初期画面へ戻るとき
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
