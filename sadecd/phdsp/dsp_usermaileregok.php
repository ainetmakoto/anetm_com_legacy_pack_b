<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3015.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3050.php"); //HTL_SVSTYPE_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

$Mailesyohin_khn_ID=$AC;

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT
$mailesyohinuser_khn_ID=$Mailesyohinuser_khn_ID;  //INSERT
$user_khn_ID=$User_khn_ID;  //INSERT

$mailesyohin_khn_ID=$Mailesyohin_khn_ID;  //INSERT

$Pistrroumu_khn_id = $roumu_khn_ID;
$Pistrmailesyohinuser_khn_id = $mailesyohinuser_khn_ID;


$Syorimsg = '';
$sts=10;


       	//$mailesyohinname    = COV_SINGQSTR2($mailesyohinname);
       	//$mailesyohinsuryo   = COV_SINGQSTR2($mailesyohinsuryo);
       	//$mailesyohinimg01   = COV_SINGQSTR2($mailesyohinimg01);

	$PistrKENSAK = "user_khn_id='$CUST_KHN_ID'";
	$PistrKENSAK .= " and sts='10'";
	SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
	//該当なし
	}else{
	//該当あり

		$ref = mysql_fetch_array($sth);
		//$roumu_khn_id = $ref['roumu_khn_id'];
	       	$username = $ref['username'];
	       	$usersuryo = $ref['usersuryo'];
	       	$userimg01 = $ref['userimg01'];

		$loginID             = $ref['loginid'];
		$pass                = $ref['pass'];

		$wkopnamesei = $ref['wkopnamesei'];
		$wkopnamemei = $ref['wkopnamemei'];
		$wkopnameseikana = $ref['wkopnameseikana'];
		$wkopnamemeikana = $ref['wkopnamemeikana'];
		$wkopjtelno = $ref['wkopjtelno'];
		$wkophtelno = $ref['wkophtelno'];
		$wkopemail = $ref['wkopemail'];
		$wkopzip = $ref['wkopzip'];
		$wkopadr1 = $ref['wkopadr1'];
		$wkopadr2 = $ref['wkopadr2'];
		$wkopadr3 = $ref['wkopadr3'];
		$wkopnyusyaymd = $ref['wkopnyusyaymd'];
		$wkoppin = $ref['wkoppin'];
		$wkopkosujyogen = $ref['wkopkosujyogen'];
		$wkopkosujyogentuki = $ref['wkopkosujyogentuki'];
		$wkopkosujyogenweek = $ref['wkopkosujyogenweek'];
		$wkopjyukihon = $ref['wkopjyukihon'];
		$wkopjyujikangai = $ref['wkopjyujikangai'];
		$wkopjyusinya = $ref['wkopjyusinya'];
		$wkopjyujikyu = $ref['wkopjyujikyu'];
		$wkopjyujikangaijikan = $ref['wkopjyujikangaijikan'];
		$wkopjyujikangaikaisu = $ref['wkopjyujikangaikaisu'];
		$wkopjyusinyajikan = $ref['wkopjyusinyajikan'];
		$wkopjyusinyakaisu = $ref['wkopjyusinyakaisu'];
		$wkopkoutuhi = $ref['wkopkoutuhi'];
		$wkopyuukyu = $ref['wkopyuukyu'];
		$wkopyuukyukin = $ref['wkopyuukyukin'];
		$wkopyuukyukinkaisu = $ref['wkopyuukyukinkaisu'];
		$wkopyuukyukinjikan = $ref['wkopyuukyukinjikan'];
		$wkoppatjikyu = $ref['wkoppatjikyu'];
		$wkoppatjikangai = $ref['wkoppatjikangai'];
		$wkoppatsinya = $ref['wkoppatsinya'];
		$wkopmailebairitu = $ref['wkopmailebairitu'];
		$wkoprollscok = $ref['wkoprollscok'];
		$wkoprollscupd = $ref['wkoprollscupd'];
		$wkoprollkintaiupd = $ref['wkoprollkintaiupd'];
		$wkoprolltisoupd = $ref['wkoprolltisoupd'];
		$wkoprollteateupd = $ref['wkoprollteateupd'];
		$wkoprolljyugyoupd = $ref['wkoprolljyugyoupd'];
		$wkoprollooiriupd = $ref['wkoprollooiriupd'];
		$wkoprollkyuryoupd = $ref['wkoprollkyuryoupd'];
		$wkoprollmaileupd = $ref['wkoprollmaileupd'];
		$wkoprollscsyokai = $ref['wkoprollscsyokai'];
		$wkoprollmailesyokai = $ref['wkoprollmailesyokai'];
		$updworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
		$updworkplaceop_opname = $ref['updworkplaceop_opname'];
		$updworkplaceop_ymd = $ref['updworkplaceop_ymd'];
		$updworkplaceop_tim = $ref['updworkplaceop_tim'];

		$maile = $ref['maile'];
		$nextscheduleymdtim = $ref['nextscheduleymdtim'];
		$lastsyuttaikinymdtim = $ref['lastsyuttaikinymdtim'];
		$lastsyuttaikinact = $ref['lastsyuttaikinact'];


		if ($wkoprollscok == "1"){
			$chk_wkoprollscok_sel = 'checked';
		}else{
			$chk_wkoprollscok_sel = '';
		}

		if ($wkoprollscupd == "1"){
			$chk_wkoprollscupd_sel = 'checked';
		}else{
			$chk_wkoprollscupd_sel = '';
		}
		if ($wkoprollkintaiupd == "1"){
			$chk_wkoprollkintaiupd_sel = 'checked';
		}else{
			$chk_wkoprollkintaiupd_sel = '';
		}
		if ($wkoprolltisoupd == "1"){
			$chk_wkoprolltisoupd_sel = 'checked';
		}else{
			$chk_wkoprolltisoupd_sel = '';
		}
		if ($wkoprollteateupd == "1"){
			$chk_wkoprollteateupd_sel = 'checked';
		}else{
			$chk_wkoprollteateupd_sel = '';
		}
		if ($wkoprolljyugyoupd == "1"){
			$chk_wkoprolljyugyoupd_sel = 'checked';
		}else{
			$chk_wkoprolljyugyoupd_sel = '';
		}
		if ($wkoprollooiriupd == "1"){
			$chk_wkoprollooiriupd_sel = 'checked';
		}else{
			$chk_wkoprollooiriupd_sel = '';
		}
		if ($wkoprollkyuryoupd == "1"){
			$chk_wkoprollkyuryoupd_sel = 'checked';
		}else{
			$chk_wkoprollkyuryoupd_sel = '';
		}
		if ($wkoprollmaileupd == "1"){
			$chk_wkoprollmaileupd_sel = 'checked';
		}else{
			$chk_wkoprollmaileupd_sel = '';
		}
		if ($wkoprollscsyokai == "1"){
			$chk_wkoprollscsyokai_sel = 'checked';
		}else{
			$chk_wkoprollscsyokai_sel = '';
		}
		if ($wkoprollmailesyokai == "1"){
			$chk_wkoprollmailesyokai_sel = 'checked';
		}else{
			$chk_wkoprollmailesyokai_sel = '';
		}



	}

	$mailesyohin = '';
	$maileyou = '';
	$mailesyohinimg = '';
	$mailesyohincnt = '';
	$mailesyohinlastymd = '';
	$mailesyohinemail = '';

	$PistrKENSAK = "mailesyohin_khn_id = '$Mailesyohin_khn_ID'";
	$PistrKENSAK .= " and sts='10'";
	SQL_CHK_ROM3020_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
	}else{

		$ref = mysql_fetch_array($sth);
		//$roumu_khn_id = $ref['roumu_khn_id'];
		$mailesyohin = $ref['mailesyohin'];
		$maileyou = $ref['maileyou'];
		$mailesyohinimg = $ref['mailesyohinimg'];
		$mailesyohincnt = $ref['mailesyohincnt'];
		$mailesyohinlastymd = $ref['mailesyohinlastymd'];
		$mailesyohinemail = $ref['mailesyohinemail'];

		$mailesyohinimg01=$mailesyohinimg;


	}



	$mailesyohin    = COV_SINGQSTR2($mailesyohin);
	$maileyou    = COV_SINGQSTR2($maileyou);
	$mailesyohinimg    = COV_SINGQSTR2($mailesyohinimg);
	$mailesyohincnt    = COV_SINGQSTR2($mailesyohincnt);
	$mailesyohinlastymd    = COV_SINGQSTR2($mailesyohinlastymd);
	$mailesyohinemail    = COV_SINGQSTR2($mailesyohinemail);

	$mailesyohinimg=$mailesyohinimg01;

$mosts=0;

$AC = 'AINS';


//echo "user_khn_id = $user_khn_id \n<br>";
//echo "user_khn_ID = $user_khn_ID \n<br>";
//echo "CUST_KHN_ID = $CUST_KHN_ID \n<br>";
//echo "mailesyohin = $mailesyohin \n<br>";
//exit;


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

		if (strlen($mailesyohin) == 0 ) {
			$InputErrMsg1 = "マイル商品名称がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}


		$PistrKENSAK = "mailesyohinuser_khn_id = '$Pistrmailesyohinuser_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM3015_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加



			SQL_INS_ROM3015_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '交換追加しました。';
	        	//$Syorimsg = '追加しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID.'/mailesyohinsuryo'.$mailesyohinsuryo.$mailesyohinname;

			$PistrKENSAK = "mailesyohin='$mailesyohin'";
			$PistrKENSAK .= " and sts='10'";
			$PistrORDERBY = "mailesyohinuser_khn_id desc";
			$PistrLIMIT = "1";
			SQL_CHK_ROM3015_ALLKENSAK($PiobjRDB_Database);
			$PistrORDERBY = "";
			$PistrLIMIT = "";
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);

			       	$Mailesyohinuser_khn_ID = $ref['mailesyohinuser_khn_id'];

				$Pistrmailesyohinuser_khn_id = $mailesyohinuser_khn_id;


                                //ID系のみ
                                $mailesyohinuser_khn_ID=$Mailesyohinuser_khn_ID;  //INSERT

			}
		}else{
			SQL_UPD_ROM3015_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '更新しました。';
	        	//$Syorimsg = '更新しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID;
		}


		//マイルの交換処理
		// 切り捨て
		$addmaile = floor( $maileyou * -1 ) ;
		$PistrUSER_KHN = $user_khn_ID;
		$PistrROUMU_KHN_ID = $roumu_khn_ID;
		SQL_UPD_ROM3010_ADDMAILE($PiobjRDB_Database);

		//マイルの履歴追加
		$mailerirekisimei=''.$wkopnamesei.' '.$wkopnamemei;
		$maileadd=$addmaile;
		$maileaddymd=$Trkymd;
		$maileaddtim=$Trktim;
		SQL_INS_ROM3050_UNIQKEY($PiobjRDB_Database);



		//メールを送信します
		//$roumu_khn_id = '';
	       	$roumuname    = '';
	       	$roumunamekana = '';
	       	$roumujtelno  = '';
	       	$roumuhtelno  = '';
	       	$roumutelno  = '';
	       	$roumufaxno  = '';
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

		$roumusinyajikantais  = '';
		$roumusinyajikantaie  = '';

		$roumupict = '';
		$roumusimebi = '';
		$roumukyuukeijikantais = '';
		$roumukyuukeijikantaie = '';
		$jikannaikyuukeikousu8 = '';
		$jikannaikyuukeikousu6 = '';
		$jikannaikousu  = '';

		$ipaddress_01  = '';
		$ipaddress_02  = '';
		$ipaddress_03  = '';
		$ipaddress_04  = '';
		$ipaddress_05  = '';
		$ipaddress_06  = '';
		$ipaddress_07  = '';
		$syuyakutimemins_mae  = '';
		$syuyakutimemins_ato  = '';
		$syuyakutimemine_mae  = '';
		$syuyakutimemine_ato  = '';

		$PistrKENSAK = "roumu_khn_id='$roumu_khn_ID'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
		       	$roumuname = $ref['roumuname'];
		       	$roumunamekana = $ref['roumunamekana'];
		       	$roumujtelno = $ref['roumujtelno'];
		       	$roumuhtelno = $ref['roumuhtelno'];
		       	$roumuemail = $ref['roumuemail'];
		       	$roumuzip = $ref['roumuzip'];
		       	$roumuadr1 = $ref['roumuadr1'];
		       	$roumuadr2 = $ref['roumuadr2'];
		       	$roumuadr3 = $ref['roumuadr3'];
		       	$roumugrp = $ref['roumugrp'];
		       	$roumuarea = $ref['roumuarea'];
		       	$roumupict = $ref['roumupict'];
		       	$roumucmnt = $ref['roumucmnt'];
		       	$roumulat = $ref['roumulat'];
		       	$roumulon = $ref['roumulon'];

		       	$roumuimg01 = $ref['roumuimg01'];
		       	$roumuimg02 = $ref['roumuimg02'];
		       	$roumuimg03 = $ref['roumuimg03'];
		       	$roumuimg04 = $ref['roumuimg04'];
		       	$roumuimg05 = $ref['roumuimg05'];

		       	$eighteensts = $ref['eighteensts'];

		       	$roumutelno = $ref['roumutelno'];
		       	$roumufaxno = $ref['roumufaxno'];

			$eighteenstsChecked0='checked';
			$eighteenstsChecked1='';

			$roumusinyajikantais = $ref['roumusinyajikantais'];
			$roumusinyajikantaie = $ref['roumusinyajikantaie'];

			$roumupict = $ref['roumupict'];
			$roumusimebi = $ref['roumusimebi'];
			$roumukyuukeijikantais = $ref['roumukyuukeijikantais'];
			$roumukyuukeijikantaie = $ref['roumukyuukeijikantaie'];
			$jikannaikyuukeikousu8 = $ref['jikannaikyuukeikousu8'];
			$jikannaikyuukeikousu6 = $ref['jikannaikyuukeikousu6'];
			$jikannaikousu  = $ref['jikannaikousu'];


			$ipaddress_01  = $ref['ipaddress_01'];
			$ipaddress_02  = $ref['ipaddress_02'];
			$ipaddress_03  = $ref['ipaddress_03'];
			$ipaddress_04  = $ref['ipaddress_04'];
			$ipaddress_05  = $ref['ipaddress_05'];
			$ipaddress_06  = $ref['ipaddress_06'];
			$ipaddress_07  = $ref['ipaddress_07'];
			$syuyakutimemins_mae  = $ref['syuyakutimemins_mae'];
			$syuyakutimemins_ato  = $ref['syuyakutimemins_ato'];
			$syuyakutimemine_mae  = $ref['syuyakutimemine_mae'];
			$syuyakutimemine_ato  = $ref['syuyakutimemine_ato'];

		}


		$roumuadr=$roumuadr1.$roumuadr2;

		$hname=$mailerirekisimei;
		$to=$mailesyohinemail;
		$email=$email;

		require_once("./phmail/mail_roumusyohinok.php");
		mail_roumusyohinok ($to,$hname,$url,$canurl,$id,$pass,$email,$reservorder, $maileaddymd." ".$maileaddtim ,$wkopjtelno,$wkophtelno,$mailesyohin,$maileyou,$wkopemail,$maile,$roumuname,$roumuadr,$roumutelno);
		//$Syorimsg .= 'メールしました。'.$to;

	}else if ($AC == 'ADEL') {
	//削除ボタン

		$PistrKENSAK = "mailesyohinuser_khn_id='$Pistrmailesyohinuser_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM3015_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに削除されています。';
		}else{
			SQL_DEL_ROM3015_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '削除しました。';
		}


	}


	$AC='';

       	$mailesyohinname    = '';
       	$mailesyohinsuryo = '';
       	$mailesyohinimg01   = '';
//exit;


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mmUser.php?SC=dsp_usermaile&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mmUser.php?SC=dsp_usermaile&$key_line"; //初期画面へ戻るとき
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
