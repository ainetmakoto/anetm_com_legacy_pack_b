<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT
$user_khn_ID=$User_khn_ID;  //INSERT

$Pistrroumu_khn_id = $roumu_khn_ID;
$Pistruser_khn_id = $user_khn_ID;


$Syorimsg = '';
$sts=10;


       	$username    = COV_SINGQSTR2($username);
       	$usersuryo   = COV_SINGQSTR2($usersuryo);
       	$userimg01   = COV_SINGQSTR2($userimg01);


	$wkopnamesei    = COV_SINGQSTR2($wkopnamesei);
	$wkopnamemei    = COV_SINGQSTR2($wkopnamemei);
	$wkopnameseikana    = COV_SINGQSTR2($wkopnameseikana);
	$wkopnamemeikana    = COV_SINGQSTR2($wkopnamemeikana);
	$wkopjtelno    = COV_SINGQSTR2($wkopjtelno);
	$wkophtelno    = COV_SINGQSTR2($wkophtelno);
	$wkopemail    = COV_SINGQSTR2($wkopemail);
	$wkopzip    = COV_SINGQSTR2($wkopzip);
	$wkopadr1    = COV_SINGQSTR2($wkopadr1);
	$wkopadr2    = COV_SINGQSTR2($wkopadr2);
	$wkopadr3    = COV_SINGQSTR2($wkopadr3);
	$wkopnyusyaymd    = COV_SINGQSTR2($wkopnyusyaymd);
	$wkoppin    = COV_SINGQSTR2($wkoppin);
	$wkopkosujyogen    = COV_SINGQSTR2($wkopkosujyogen);
	$wkopkosujyogentuki    = COV_SINGQSTR2($wkopkosujyogentuki);
	$wkopkosujyogenweek    = COV_SINGQSTR2($wkopkosujyogenweek);
	$wkopjyukihon    = COV_SINGQSTR2($wkopjyukihon);
	$wkopjyujikangai    = COV_SINGQSTR2($wkopjyujikangai);
	$wkopjyusinya    = COV_SINGQSTR2($wkopjyusinya);
	$wkopjyujikyu    = COV_SINGQSTR2($wkopjyujikyu);
	$wkopjyujikangaijikan    = COV_SINGQSTR2($wkopjyujikangaijikan);
	$wkopjyujikangaikaisu    = COV_SINGQSTR2($wkopjyujikangaikaisu);
	$wkopjyusinyajikan    = COV_SINGQSTR2($wkopjyusinyajikan);
	$wkopjyusinyakaisu    = COV_SINGQSTR2($wkopjyusinyakaisu);
	$wkopkoutuhi    = COV_SINGQSTR2($wkopkoutuhi);
	$wkopyuukyu    = COV_SINGQSTR2($wkopyuukyu);
	$wkopyuukyukin    = COV_SINGQSTR2($wkopyuukyukin);
	$wkopyuukyukinkaisu    = COV_SINGQSTR2($wkopyuukyukinkaisu);
	$wkopyuukyukinjikan    = COV_SINGQSTR2($wkopyuukyukinjikan);
	$wkoppatjikyu    = COV_SINGQSTR2($wkoppatjikyu);
	$wkoppatjikangai    = COV_SINGQSTR2($wkoppatjikangai);
	$wkoppatsinya    = COV_SINGQSTR2($wkoppatsinya);
	$wkopmailebairitu    = COV_SINGQSTR2($wkopmailebairitu);
	$wkoprollscok    = COV_SINGQSTR2($wkoprollscok);
	$wkoprollscupd    = COV_SINGQSTR2($wkoprollscupd);
	$wkoprollkintaiupd    = COV_SINGQSTR2($wkoprollkintaiupd);
	$wkoprolltisoupd    = COV_SINGQSTR2($wkoprolltisoupd);
	$wkoprollteateupd    = COV_SINGQSTR2($wkoprollteateupd);
	$wkoprolljyugyoupd    = COV_SINGQSTR2($wkoprolljyugyoupd);
	$wkoprollooiriupd    = COV_SINGQSTR2($wkoprollooiriupd);
	$wkoprollkyuryoupd    = COV_SINGQSTR2($wkoprollkyuryoupd);
	$wkoprollmaileupd    = COV_SINGQSTR2($wkoprollmaileupd);
	$wkoprollscsyokai    = COV_SINGQSTR2($wkoprollscsyokai);
	$wkoprollmailesyokai    = COV_SINGQSTR2($wkoprollmailesyokai);
	$updworkplaceop_khn_id    = COV_SINGQSTR2($updworkplaceop_khn_id);
	$updworkplaceop_opname    = COV_SINGQSTR2($updworkplaceop_opname);
	$updworkplaceop_ymd    = COV_SINGQSTR2($updworkplaceop_ymd);
	$updworkplaceop_tim    = COV_SINGQSTR2($updworkplaceop_tim);


	$loginID=trim($loginID);
	$pass=trim($pass);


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

		if (strlen($wkopnamesei) == 0 ) {
			$InputErrMsg1 = "氏名姓がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}
		if (strlen($wkopnamemei) == 0 ) {
			$InputErrMsg1 = "氏名名がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}
		if (strlen($wkoppin) == 0 ) {
			$InputErrMsg1 = "氏名がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}

		if ( strlen($loginID) == 0 ){
			if ( strlen($wkophtelno) == 0 ){

				if ( strlen($wkopjtelno) == 0 ){
				}else{
					$loginID = $roumu_khn_ID * 1;
					$loginID = $loginID."-".$wkopjtelno;
				}

			}else{
				$loginID = $roumu_khn_ID * 1;
				$loginID = $loginID."-".$wkophtelno;
			}
		}


		if (strlen($loginID) <8 ) {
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


		$PistrKENSAK = "user_khn_id = '$Pistruser_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加


			//重複チェック
			$PistrKENSAK = "loginid = '$loginID'";     //
			//$PistrKENSAK .= " and sts='10'";  //退会者が復活した場合に同じIDを利用できなくなるし、チェイン上混在するとまずい
			$PistrKENSAK .= " and roumu_khn_id='$roumu_khn_ID'";
			SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 0){
			//新規追加可能
			}else{
				$InputErrMsg1 = "ログインID $loginid がすでに登録されています。";
				$InputErrMsg2 = "ログインIDの重複は登録できません。";
				DSP_INPUTERRMSG();
			}


			SQL_INS_ROM3010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';
	        	//$Syorimsg = '追加しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID.'/usersuryo'.$usersuryo.$username;

			$PistrKENSAK = "wkopnamesei='$wkopnamesei'";
			$PistrKENSAK .= " and wkopnamemei='$wkopnamemei'";
			$PistrKENSAK .= " and wkoppin='$wkoppin'";
			$PistrKENSAK .= " and sts='10'";
			$PistrORDERBY = "user_khn_id desc";
			$PistrLIMIT = "1";
			SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);

			       	$User_khn_ID = $ref['user_khn_id'];

				$Pistruser_khn_id = $user_khn_id;


                                //ID系のみ
                                $user_khn_ID=$User_khn_ID;  //INSERT

			}
		}else{

			//重複チェック
			$PistrKENSAK = "loginid = '$loginID'";     //
			//$PistrKENSAK .= " and sts='10'";  //退会者が復活した場合に同じIDを利用できなくなるし、チェイン上混在するとまずい
			$PistrKENSAK .= " and roumu_khn_id='$roumu_khn_ID'";
			$PistrKENSAK .= " and user_khn_id <> '$Pistruser_khn_id'";
			SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 0){
			//新規追加可能
			}else{
				$InputErrMsg1 = "ログインID $loginid がすでに登録されています。";
				$InputErrMsg2 = "ログインIDの重複は登録できません。";
				DSP_INPUTERRMSG();
			}



			$PistrKENSAK = "user_khn_id = '$Pistruser_khn_id'";
			$PistrKENSAK .= " and sts='10'";

			SQL_UPD_ROM3010_UNIQKEY($PiobjRDB_Database);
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
		if ( $upload_f_userimg01 == '1'){
			$copyfmoto = "uptmp/$maindir/$subdir"."/".$userimg01;
			$copyfsaki = "upimg/$maindir/$subdir"."/".$userimg01;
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

		$PistrKENSAK = "user_khn_id='$Pistruser_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに削除されています。';
		}else{
			SQL_DEL_ROM3010_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '削除しました。';
		}


	}


	$AC='';

       	$username    = '';
       	$usersuryo = '';
       	$userimg01   = '';


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mmUser.php?SC=dsp_user_roumuuserlist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mmUser.php?SC=dsp_user_roumuuserlist&$key_line"; //初期画面へ戻るとき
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
