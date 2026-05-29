<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT

$schdulecolrrmax=$schdulecolrrmax;
$schdulecolrr=0;

//リストのグリッドの数だけ処理します

//echo "schdulecolrrmax = $schdulecolrrmax<br>\n";

$inscnt=0;
$updcnt=0;
$delcnt=0;

while(1){

	$schdulecolrr++;
	if ($schdulecolrr > $schdulecolrrmax){
		break;
	}

	$schdulehai='schdule_'.$schdulecolrr;
	$schduleidhai='schduleid_'.$schdulecolrr;

	$schdulenamehai='schdulename_'.$schdulecolrr;


//echo "schdulecolrr = $schdulecolrr<br>\n";

	$Schdule_khn_ID = $$schduleidhai;
	$wwwschdulehai = $$schdulehai;

	$schdulename = $$schdulenamehai;

//echo "schdulehai = $schdulehai<br>\n";
//echo "schduleidhai = $schduleidhai<br>\n";
//echo "schdulenamehai = $schdulenamehai<br>\n";

//echo "Schdule_khn_ID = $Schdule_khn_ID<br>\n";

	$wwwschdulehai_ar = explode( '_', $wwwschdulehai );
	$user_khn_ID = $wwwschdulehai_ar[1];
	$schduleymd = $wwwschdulehai_ar[2];

//echo "user_khn_ID = $user_khn_ID<br>\n";
//echo "schduleymd = $schduleymd<br>\n";
//echo "schdulename = $schdulename<br>\n";

	$VColname="siftype_".$user_khn_ID."_".$schduleymd;

//echo "VColname = $VColname<br>\n";

	$val=$$VColname;

//echo "val = $val<br>\n";

	$wwwval_ar = explode( ',', $val );
//echo "count(wwwval_ar) = ".(count($wwwval_ar))."<br>\n";
	if ( count($wwwval_ar)>1 ){
		$schdulefromtim = $wwwval_ar[0];
		$schduletotim = $wwwval_ar[1];
		//新規追加、または更新
		$AC = 'AINS';


	}else{
		$schdulefromtim = "";
		$schduletotim = "";
		//削除
		$AC = 'ADEL';
	}

//echo "AC = $AC<br>\n";
//echo "schdulefromtim = $schdulefromtim<br>\n";
//echo "schduletotim = $schduletotim<br>\n";

	//$schdulefromtim = '';
	//$schduletotim = '';
	$workplaceop_khn_id = '';
	$simei = '';
	$updworkplaceop_khn_id = '';
	$updworkplaceop_opname = '';
	$updworkplaceop_ymd = '';
	$updworkplaceop_tim = '';

	$schdule_khn_ID=$Schdule_khn_ID;  //INSERT

	$Pistrroumu_khn_id = $roumu_khn_ID;
	$Pistrschdule_khn_id = $schdule_khn_ID;


	$Syorimsg = '';
	$sts=10;


	       	$schdulename    = COV_SINGQSTR2($schdulename);
	       	$schdulesuryo   = COV_SINGQSTR2($schdulesuryo);
	       	$schduleimg01   = COV_SINGQSTR2($schduleimg01);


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

			if (strlen($schdulename) == 0 ) {
				$InputErrMsg1 = "名称がスペースです。";
				$InputErrMsg2 = "スペースは登録できません。";
				DSP_INPUTERRMSG();
			}


			$PistrKENSAK = "schdule_khn_id = '$Pistrschdule_khn_id'";
			$PistrKENSAK .= " and sts='10'";
			SQL_CHK_ROM2010_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 0){
			//新規追加



				SQL_INS_ROM2010_UNIQKEY($PiobjRDB_Database);
		        	$Syorimsg = '追加しました。';
		        	//$Syorimsg = '追加しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID.'/schdulesuryo'.$schdulesuryo.$schdulename;

				$PistrKENSAK = "schdulename='$schdulename'";
				$PistrKENSAK .= " and sts='10'";
				$PistrORDERBY = "schdule_khn_id desc";
				$PistrLIMIT = "1";
				SQL_CHK_ROM2010_ALLKENSAK($PiobjRDB_Database);
				if ($intRet == 1){
				//
					$ref = mysql_fetch_array($sth);

				       	$Schdule_khn_ID = $ref['schdule_khn_id'];

					$Pistrschdule_khn_id = $schdule_khn_id;


	                                //ID系のみ
	                                $schdule_khn_ID=$Schdule_khn_ID;  //INSERT

				}

				$inscnt++;

			}else{
				SQL_UPD_ROM2010_UNIQKEY($PiobjRDB_Database);
		        	$Syorimsg = '更新しました。';
		        	//$Syorimsg = '更新しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID;
				$updcnt++;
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
			if ( $upload_f_schduleimg01 == '1'){
				$copyfmoto = "uptmp/$maindir/$subdir"."/".$schduleimg01;
				$copyfsaki = "upimg/$maindir/$subdir"."/".$schduleimg01;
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

			$PistrKENSAK = "schdule_khn_id='$Pistrschdule_khn_id'";
			$PistrKENSAK .= " and sts='10'";
			SQL_CHK_ROM2010_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 0){
			//新規追加
		        	$Syorimsg = 'すでに削除されています。';
			}else{
				$sts=30;
				$PistrROUMU_KHN_ID = $roumu_khn_ID;
				$PistrSCHDULE_KHN = $Pistrschdule_khn_id;
				//SQL_DEL_ROM2010_UNIQKEYDEL($PiobjRDB_Database);
				SQL_UPD_ROM2010_STS($PiobjRDB_Database);
		        	$Syorimsg = '削除しました。';

				$delcnt++;
			}


		}


		$AC='';

	       	$schdulename    = '';
	       	$schdulesuryo = '';
	       	$schduleimg01   = '';

//echo "schdulecolrr = $schdulecolrr<hr>\n";

}

//exit;

if ($inscnt == 0 && $delcnt ==0 && $updcnt == 0){
	$Syorimsg = '変更はありません';
}else{
	$Syorimsg = 'スケジュール ';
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


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mmUser.php?SC=dsp_user_roumuschdulelist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mmUser.php?SC=dsp_user_roumuschdulelist&$key_line"; //初期画面へ戻るとき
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
