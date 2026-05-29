<?PHP require_once "pageHead.php";?>
<?PHP require_once "pageNavigation.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_ROUMU_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT


//変更できるか権限をチェックする


//出退勤にレコードがある時だけ変更可能

//まだスケジュール段階の場合は、出退勤にレコードを追加しない

//まだスケジュール段階の場合は、欠を出に切り替えることで出退勤にレコードを追加ができる


//$testmode=1;
$testmode=0;



if (strlen($yymd)>0 ){
    
}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
}
require("phdsp/sub_syuttaikinkousuinit.php"); //






$schdulecolrrmax=$schdulecolrrmax;
$schdulecolrr=0;

//リストのグリッドの数だけ処理します

if ($testmode==1) echo "schdulecolrrmax = $schdulecolrrmax<br>\n";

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

////////////////////////////////////////////////



if ($testmode==1) echo "schdulecolrr = $schdulecolrr<br>\n";

if ($testmode==1) echo "daystrnowtou = $daystrnowtou<br>\n";
if ($testmode==1) echo "daystrnowyoku = $daystrnowyoku<br>\n";

	$Syuttaikin_khn_ID = $$schduleidhai;
	$wwwschdulehai = $$schdulehai;

	$syuttaikinname = $$schdulenamehai;

if ($testmode==1) echo "schdulehai = $schdulehai<br>\n";
if ($testmode==1) echo "schduleidhai = $schduleidhai<br>\n";
if ($testmode==1) echo "schdulenamehai = $schdulenamehai<br>\n";

if ($testmode==1) echo "Syuttaikin_khn_ID = $Syuttaikin_khn_ID<br>\n";

	$wwwschdulehai_ar = explode( '_', $wwwschdulehai );
	$user_khn_ID = $wwwschdulehai_ar[1];
	$schduleymd = $wwwschdulehai_ar[2];
	$syuttaikin_rechi = $wwwschdulehai_ar[3];

if ($testmode==1) echo "user_khn_ID = $user_khn_ID<br>\n";
if ($testmode==1) echo "schduleymd = $schduleymd<br>\n";
if ($testmode==1) echo "schdulename = $schdulename<br>\n";

	$VColname="drptimehh_statim_".$schdulecolrr;

if ($testmode==1) echo "VColname = $VColname<br>\n";

	$val=$$VColname;

if ($testmode==1) echo "val = $val<br>\n";
	if ( strlen($val)>1 ){
		$AC = 'AINS';
	}else{
		//削除
		$AC = 'ADEL';
	}

if ($testmode==1) echo "AC = $AC<br>\n";
//echo "schdulefromtim = $schdulefromtim<br>\n";
//echo "schduletotim = $schduletotim<br>\n";

	//$schdulefromtim = '';
	//$schduletotim = '';
	$workplaceop_khn_id = '';
	$simei = ${"simei_".$schdulecolrr};
	$updworkplaceop_khn_id = ''; //$ROUMUOP_KHN_ID;
	$updworkplaceop_opname = ''; //$admin_name;
	$updworkplaceop_ymd = ''; //$Trkymd;
	$updworkplaceop_tim = ''; //$Trktim;

	$updroumuop_khn_id = $ROUMUOP_KHN_ID;
	$updroumuop_opname = $admin_name;
	$updroumuop_ymd = $Trkymd;
	$updroumuop_tim = $Trktim;




	$val=${"drptimehh_statim_".$schdulecolrr}.":".${"drptimemm_statim_".$schdulecolrr};
if ($testmode==1) echo "val = $val<br>\n";


	if ( trim( ${"drptimehh_statim_".$schdulecolrr} )=="--" ){
		//削除
		$AC = 'ADEL';
	}
	if ( trim( ${"drptimemm_statim_".$schdulecolrr} )=="--" ){
		//削除
		$AC = 'ADEL';
	}


	$val=${"drptimehh_endtim_".$schdulecolrr}.":".${"drptimemm_endtim_".$schdulecolrr};




if ($testmode==1) echo "val = $val<br>\n";





	$syuttaikinymd                  = ${"syuttaikinymd_".$schdulecolrr};
	$syuttaikinyukujitu             = ${"syuttaikinyukujitu_".$schdulecolrr};
	$syuttaikin_staymd              = ${"syuttaikin_staymd_".$schdulecolrr};
	$syuttaikin_statim              = ${"drptimehh_statim_".$schdulecolrr}.":".${"drptimemm_statim_".$schdulecolrr};
	$syuttaikin_statyu              = ${"drptimehh_statyu_".$schdulecolrr};
	$syuttaikin_endymd              = ${"syuttaikin_endymd_".$schdulecolrr};
	$syuttaikin_endtim              = ${"drptimehh_endtim_".$schdulecolrr}.":".${"drptimemm_endtim_".$schdulecolrr};
	$syuttaikin_endtyu              = ${"drptimehh_endtyu_".$schdulecolrr};
	$syuttaikin_user_khn_id         = $user_khn_ID;


	if ( trim( ${"drptimehh_statim_".$schdulecolrr} )=="--" || trim( ${"drptimemm_statim_".$schdulecolrr} )=="--" ){
		//$syuttaikin_staymd              = "";
		//$syuttaikin_statim              = "--:--";
		$syuttaikin_staymd              = "";
		$syuttaikin_statim              = "";
	}
	if ( trim( ${"drptimehh_endtim_".$schdulecolrr} )=="--" || trim( ${"drptimemm_endtim_".$schdulecolrr} )=="--" ){
		//$syuttaikin_staymd              = "";
		//$syuttaikin_statim              = "--:--";
		$syuttaikin_endymd              = "";
		$syuttaikin_endtim              = "";
	}


	if (strlen(trim($syuttaikin_staymd))>2){
	}else{
		//デフォルト値
		$syuttaikin_staymd = $daystrnowtou;
	}
	if ($syuttaikin_endtim > $syuttaikin_statim){
	//同日内
             	$syuttaikin_endymd = $daystrnowtou;
	}else{
	//日付をまたがる
             	$syuttaikin_endymd = $daystrnowyoku;
	}


//再計算
//	$syuttaikin_kinmukousu          = ${"syuttaikin_kinmukousu_".$schdulecolrr};
//	$syuttaikin_kihonkyu            = ${"syuttaikin_kihonkyu_".$schdulecolrr};
//	$syuttaikin_jikangai            = ${"syuttaikin_jikangai_".$schdulecolrr};
//	$syuttaikin_sinya               = ${"syuttaikin_sinya_".$schdulecolrr};
//再計算


	$syuttaikin_ooiri               = ${"drpooirikin_".$schdulecolrr};
	$syuttaikin_tokubetu            = ${"drptokubetukin_".$schdulecolrr};
	$syuttaikin_koutuhi             = ${"drpkoutuhikin_".$schdulecolrr};
	$syuttaikin_intRet              = ${"syuttaikin_rechit_".$schdulecolrr};

if ($testmode==1) echo "syuttaikinymd = $syuttaikinymd<br>\n";
if ($testmode==1) echo "syuttaikinyukujitu = $syuttaikinyukujitu<br>\n";
if ($testmode==1) echo "syuttaikin_staymd = $syuttaikin_staymd<br>\n";
if ($testmode==1) echo "syuttaikin_statim = $syuttaikin_statim<br>\n";
if ($testmode==1) echo "syuttaikin_statyu = $syuttaikin_statyu<br>\n";
if ($testmode==1) echo "syuttaikin_endymd = $syuttaikin_endymd<br>\n";
if ($testmode==1) echo "syuttaikin_endtim = $syuttaikin_endtim<br>\n";
if ($testmode==1) echo "syuttaikin_endtyu = $syuttaikin_endtyu<br>\n";
if ($testmode==1) echo "syuttaikin_user_khn_id = $syuttaikin_user_khn_id<br>\n";

if ($testmode==1) echo "syuttaikin_ooiri = $syuttaikin_ooiri<br>\n";
if ($testmode==1) echo "syuttaikin_tokubetu = $syuttaikin_tokubetu<br>\n";
if ($testmode==1) echo "syuttaikin_koutuhi = $syuttaikin_koutuhi<br>\n";
if ($testmode==1) echo "syuttaikin_intRet = $syuttaikin_intRet<br>\n";


//	$syuttaikin_jikangai            = ${"syuttaikin_jikangai_".$schdulecolrr};

	$prm_jyukihon = ${"jyukihon_".$schdulecolrr};
	$prm_patjikyu = ${"patjikyu_".$schdulecolrr};

	$prm_jyujikangai = ${"jyujikangai_".$schdulecolrr};
	$prm_patjikangai = ${"patjikangai_".$schdulecolrr};

	$prm_jyusinya = ${"jyusinya_".$schdulecolrr};
	$prm_patsinya = ${"patsinya_".$schdulecolrr};

	$prm_syuttaikin_staymd = $syuttaikin_staymd;
	$prm_syuttaikin_statim = $syuttaikin_statim;
	$prm_syuttaikin_endymd = $syuttaikin_endymd;
	$prm_syuttaikin_endtim = $syuttaikin_endtim;
	//////////$VVsyuttaikin_kinmukousu          = $rom_syuttaikin_kinmukousu["$colr"];
	$prm_syuttaikin_kihonkyu  = ''; //$syuttaikin_kihonkyu; //$VVsyuttaikin_kihonkyu;
	$prm_syuttaikin_jikangai  = ''; // $syuttaikin_jikangai; //$VVsyuttaikin_jikangai;
	$prm_syuttaikin_sinya     = ''; // $syuttaikin_sinya; //$VVsyuttaikin_sinya;


	$prm_schdule_fromtim        = $rom_schdule_fromtim["$colr"];
	$prm_schdule_fromymd        = $rom_schdule_fromymd["$colr"];
	$prm_schdule_fromymdfull    = $rom_schdule_fromymdfull["$colr"];
	$prm_schdule_totim          = $rom_schdule_totim["$colr"];
	$prm_schdule_toymd          = $rom_schdule_toymd["$colr"];
	$prm_schdule_toymdfull      = $rom_schdule_toymdfull["$colr"];
	$prm_syuttaikin_fromtim     = $syuttaikin_statim; //$rom_syuttaikin_fromtim["$colr"];
	$prm_syuttaikin_fromymd     = $syuttaikin_staymd; //$rom_syuttaikin_fromymd["$colr"];
	$prm_syuttaikin_fromymdfull = $rom_syuttaikin_fromymdfull["$colr"];
	$prm_syuttaikin_totim       = $syuttaikin_endtim; //$rom_syuttaikin_totim["$colr"];
	$prm_syuttaikin_toymd       = $syuttaikin_endymd; //$rom_syuttaikin_toymd["$colr"];
	$prm_syuttaikin_toymdfull   = $rom_syuttaikin_toymdfull["$colr"];
	$prm_syuttaikin_rechit      = $rom_syuttaikin_rechit["$colr"];

//強制計算させる
$prm_syuttaikin_rechit=1;
$VVschdule_intRet=1;
$VVsyuttaikin_intRet=1;
//強制計算させる

	require("phdsp/sub_syuttaikinkousu.php"); //

if ($testmode==1) echo "prm_jyukihon = $prm_jyukihon<br>\n";
if ($testmode==1) echo "prm_patjikyu = $prm_patjikyu<br>\n";
if ($testmode==1) echo "prm_jyujikangai = $prm_jyujikangai<br>\n";
if ($testmode==1) echo "prm_patjikangai = $prm_patjikangai<br>\n";
if ($testmode==1) echo "prm_jyusinya = $prm_jyusinya<br>\n";
if ($testmode==1) echo "prm_patsinya = $prm_patsinya<br>\n";
if ($testmode==1) echo "prm_syuttaikin_staymd = $prm_syuttaikin_staymd<br>\n";
if ($testmode==1) echo "prm_syuttaikin_statim = $prm_syuttaikin_statim<br>\n";
if ($testmode==1) echo "prm_syuttaikin_endymd = $prm_syuttaikin_endymd<br>\n";
if ($testmode==1) echo "prm_syuttaikin_endtim = $prm_syuttaikin_endtim<br>\n";

if ($testmode==1) echo "prm_syuttaikin_kihonkyu = $prm_syuttaikin_kihonkyu<br>\n";
if ($testmode==1) echo "prm_syuttaikin_jikangai = $prm_syuttaikin_jikangai<br>\n";
if ($testmode==1) echo "prm_syuttaikin_sinya = $prm_syuttaikin_sinya<br>\n";

if ($testmode==1) echo "prm_schdule_fromtim = $prm_schdule_fromtim<br>\n";
if ($testmode==1) echo "prm_schdule_fromymd = $prm_schdule_fromymd<br>\n";
if ($testmode==1) echo "prm_schdule_fromymdfull = $prm_schdule_fromymdfull<br>\n";
if ($testmode==1) echo "prm_schdule_totim = $prm_schdule_totim<br>\n";
if ($testmode==1) echo "prm_schdule_toymd = $prm_schdule_toymd<br>\n";
if ($testmode==1) echo "prm_schdule_toymdfull = $prm_schdule_toymdfull<br>\n";
if ($testmode==1) echo "prm_syuttaikin_fromtim = $prm_syuttaikin_fromtim<br>\n";
if ($testmode==1) echo "prm_syuttaikin_fromymd = $prm_syuttaikin_fromymd<br>\n";
if ($testmode==1) echo "prm_syuttaikin_fromymdfull = $prm_syuttaikin_fromymdfull<br>\n";
if ($testmode==1) echo "prm_syuttaikin_totim = $prm_syuttaikin_totim<br>\n";
if ($testmode==1) echo "prm_syuttaikin_toymd = $prm_syuttaikin_toymd<br>\n";
if ($testmode==1) echo "prm_syuttaikin_toymdfull = $prm_syuttaikin_toymdfull<br>\n";
if ($testmode==1) echo "prm_syuttaikin_rechit = $prm_syuttaikin_rechit<br>\n";


//$VVkinmukousu
if ($testmode==1) echo "VVkinmukousu = $VVkinmukousu<br>\n";
//$VVkihonkyudsp
if ($testmode==1) echo "VVkihonkyudsp = $VVkihonkyudsp<br>\n";
//$VVjikangaidsp
if ($testmode==1) echo "VVjikangaidsp = $VVjikangaidsp<br>\n";
//$VVsinyadsp
if ($testmode==1) echo "VVsinyadsp = $VVsinyadsp<br>\n";

if ($testmode==1) exit;


	//出退勤に変化があった場合に1にする(マイルの再計算、出退勤の再更新)
	//ただし、手当等の更新だけの場合は１にしない
	$prm_syuttaikin_updflg["$colr"]      = 0;


	$syuttaikinymd = $daystrnowtou;
	$syuttaikinyukujitu = $daystrnowyoku;
	$staymd = $prm_syuttaikin_staymd;
	$statim = $prm_syuttaikin_statim;
	$statyu = '';
	$endymd = $prm_syuttaikin_endymd;
	$endtim = $prm_syuttaikin_endtim;
	$endtyu = '';
	$kihonkyu = $VVkihonkyu;
	$kinmukousu = $kinmukousu;
	$kihonkyu = $VVkihonkyu;
	$jikangai = $VVjikangai;
	$sinya = $VVsinya;
	$ooiri = $syuttaikin_ooiri;
	$tokubetu = $syuttaikin_tokubetu;
	$koutuhi = $syuttaikin_koutuhi;




	$syuttaikin_khn_ID=$Syuttaikin_khn_ID;  //INSERT

	$Pistrroumu_khn_id = $roumu_khn_ID;
	$Pistrsyuttaikin_khn_id = $syuttaikin_khn_ID;


	$Syorimsg = '';
	$sts=10;


       	$syuttaikinname    = COV_SINGQSTR2($syuttaikinname);
       	$syuttaikinsuryo   = COV_SINGQSTR2($syuttaikinsuryo);
       	$syuttaikinimg01   = COV_SINGQSTR2($syuttaikinimg01);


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

		if (strlen($syuttaikinname) == 0 ) {
			$InputErrMsg1 = "名称がスペースです。";
			$InputErrMsg2 = "スペースは登録できません。";
			DSP_INPUTERRMSG();
		}


		$PistrKENSAK = "syuttaikin_khn_id = '$Pistrsyuttaikin_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加


			$inscnt++;

			//出退勤に変化があった場合に1にする(マイルの再計算、出退勤の再更新)
			//ただし、手当等の更新だけの場合は１にしない
			$prm_syuttaikin_updflg["$colr"]      = 1;


			SQL_INS_ROM1020_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';
	        	//$Syorimsg = '追加しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID.'/syuttaikinsuryo'.$syuttaikinsuryo.$syuttaikinname;

			//$PistrKENSAK = "syuttaikinname='$syuttaikinname'";
			$PistrKENSAK = "syuttaikinymd='$syuttaikinymd'";
			$PistrKENSAK .= " and sts='10'";
			$PistrORDERBY = "syuttaikin_khn_id desc";
			$PistrLIMIT = "1";
			SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
			$PistrLIMIT='';
			$PistrGROUPBY='';
			$PistrORDERBY='';
			if ($intRet == 1){
			//
				$ref = mysql_fetch_array($sth);

			       	$Syuttaikin_khn_ID = $ref['syuttaikin_khn_id'];

				$Pistrsyuttaikin_khn_id = $syuttaikin_khn_id;


                                //ID系のみ
                                $syuttaikin_khn_ID=$Syuttaikin_khn_ID;  //INSERT

			}
		}else{


			$ref = mysql_fetch_array($sth);

		       	$chkstaymd = $ref['staymd'];
		       	$chkstatim = $ref['statim'];
		       	$chkendymd = $ref['endymd'];
		       	$chkendtim = $ref['endtim'];

			if ($chkstatim == $statim && $chkendtim == $endtim){

				//出退勤に変化があった場合に1にする(マイルの再計算、出退勤の再更新)
				//ただし、手当等の更新だけの場合は１にしない
				$prm_syuttaikin_updflg["$colr"]      = 0;

			}else{

				//出退勤に変化があった場合に1にする(マイルの再計算、出退勤の再更新)
				//ただし、手当等の更新だけの場合は１にしない
				$prm_syuttaikin_updflg["$colr"]      = 1;

			}


			$updcnt++;


			SQL_UPD_ROM1020_UNIQKEY($PiobjRDB_Database);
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
		if ( $upload_f_syuttaikinimg01 == '1'){
			$copyfmoto = "uptmp/$maindir/$subdir"."/".$syuttaikinimg01;
			$copyfsaki = "upimg/$maindir/$subdir"."/".$syuttaikinimg01;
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

		$PistrKENSAK = "syuttaikin_khn_id='$Pistrsyuttaikin_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
	        	$Syorimsg = 'すでに削除されています。';
		}else{


			$delcnt++;

			//出退勤に変化があった場合に1にする(マイルの再計算、出退勤の再更新)
			//ただし、手当等の更新だけの場合は１にしない
			$prm_syuttaikin_updflg["$colr"]      = 1;

			//SQL_DEL_ROM1020_UNIQKEY($PiobjRDB_Database);
			//SQL_DEL_ROM1020_UNIQKEYDEL($PiobjRDB_Database);
			$Sts=30;
			$PistrSYUTTAIKIN_KHN_ID=$Pistrsyuttaikin_khn_id;
			SQL_UPD_ROM1020_STS($PiobjRDB_Database);
	        	$Syorimsg = '削除しました。';

		}


	}


////////////////////////////////////////////////

}



       	$Syorimsg = '';

	if ($inscnt>0 ){
	       	$Syorimsg .= $inscnt.'件'.'追加 ';
	}
	if ($updcnt>0 ){
	       	$Syorimsg .= $updcnt.'件'.'変更 ';
	}
	if ($delcnt>0 ){
	       	$Syorimsg .= $delcnt.'件'.'削除 ';
	}

	if ($inscnt==0 && $updcnt==0 && $delcnt==0  ){
	       	$Syorimsg = '内容に変更ありません';
	}else{
	       	$Syorimsg .= 'しました。';
	}



////////////////////
	//出退勤ステータスの更新を行います

/*

//	$schdulecolrrmax=$schdulecolrrmax;
	$schdulecolrr=0;

	//リストのグリッドの数だけ処理します



	while(1){

		$schdulecolrr++;
		if ($schdulecolrr > $schdulecolrrmax){
			break;
		}

		$schdulehai='schdule_'.$schdulecolrr;
		$schduleidhai='schduleid_'.$schdulecolrr;

		$schdulenamehai='schdulename_'.$schdulecolrr;

	////////////////////////////////////////////////


		$Syuttaikin_khn_ID = $$schduleidhai;
		$wwwschdulehai = $$schdulehai;

		$syuttaikinname = $$schdulenamehai;

		$wwwschdulehai_ar = explode( '_', $wwwschdulehai );
		$user_khn_ID = $wwwschdulehai_ar[1];
		$schduleymd = $wwwschdulehai_ar[2];
		$syuttaikin_rechi = $wwwschdulehai_ar[3];



		$roumu_khn_id = $roumu_khn_ID;
		$user_khn_id  = $user_khn_ID;



		$PistrORDERBY  = "  roumu_khn_id desc";
		$PistrORDERBY .= " ,user_khn_id desc";
	        $PistrKENSAK   = "sts = '10' ";
	        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
	        $PistrKENSAK  .= " and user_khn_id = '$user_khn_id' ";
	//echo "PistrKENSAK=$PistrKENSAK";
	//echo "intRet=$intRet";
	//echo "lib";
		SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
		$PistrORDERBY='';
		if ($intRet == 0){
			//echo "登録データはありません<br>\n";

			$dotoast03errmsg="登録データはありません";
			$dotoast03errt="出退勤PIN $numbersend";

		}else{






			$sthroop=$sth;
			$r=0;
			$colr=0;
			while($ref = mysql_fetch_array($sthroop)) {

	       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
	                        $Vuser_khn_id = $ref['user_khn_id'];

	                        //$Vusersuryo   = $ref['usersuryo'];
	                        //$Vusername    = $ref['username'];


				$Vwkopnamesei = $ref['wkopnamesei'];
				$Vwkopnamemei = $ref['wkopnamemei'];
				$Vwkopnameseikana = $ref['wkopnameseikana'];
				$Vwkopnamemeikana = $ref['wkopnamemeikana'];
				$Vwkopjtelno = $ref['wkopjtelno'];
				$Vwkophtelno = $ref['wkophtelno'];
				$Vwkopemail = $ref['wkopemail'];
				$Vwkopzip = $ref['wkopzip'];
				$Vwkopadr1 = $ref['wkopadr1'];
				$Vwkopadr2 = $ref['wkopadr2'];
				$Vwkopadr3 = $ref['wkopadr3'];
				$Vwkopnyusyaymd = $ref['wkopnyusyaymd'];
				$Vwkoppin = $ref['wkoppin'];
				$Vwkopkosujyogen = $ref['wkopkosujyogen'];
				$Vwkopkosujyogentuki = $ref['wkopkosujyogentuki'];
				$Vwkopkosujyogenweek = $ref['wkopkosujyogenweek'];
				$Vwkopjyukihon = $ref['wkopjyukihon'];
				$Vwkopjyujikangai = $ref['wkopjyujikangai'];
				$Vwkopjyusinya = $ref['wkopjyusinya'];
				$Vwkopjyujikyu = $ref['wkopjyujikyu'];
				$Vwkopjyujikangaijikan = $ref['wkopjyujikangaijikan'];
				$Vwkopjyujikangaikaisu = $ref['wkopjyujikangaikaisu'];
				$Vwkopjyusinyajikan = $ref['wkopjyusinyajikan'];
				$Vwkopjyusinyakaisu = $ref['wkopjyusinyakaisu'];
				$Vwkopkoutuhi = $ref['wkopkoutuhi'];
				$Vwkopyuukyu = $ref['wkopyuukyu'];
				$Vwkopyuukyukin = $ref['wkopyuukyukin'];
				$Vwkopyuukyukinkaisu = $ref['wkopyuukyukinkaisu'];
				$Vwkopyuukyukinjikan = $ref['wkopyuukyukinjikan'];
				$Vwkoppatjikyu = $ref['wkoppatjikyu'];
				$Vwkoppatjikangai = $ref['wkoppatjikangai'];
				$Vwkoppatsinya = $ref['wkoppatsinya'];
				$Vwkopmailebairitu = $ref['wkopmailebairitu'];
				$Vwkoprollscok = $ref['wkoprollscok'];
				$Vwkoprollscupd = $ref['wkoprollscupd'];
				$Vwkoprollkintaiupd = $ref['wkoprollkintaiupd'];
				$Vwkoprolltisoupd = $ref['wkoprolltisoupd'];
				$Vwkoprollteateupd = $ref['wkoprollteateupd'];
				$Vwkoprolljyugyoupd = $ref['wkoprolljyugyoupd'];
				$Vwkoprollooiriupd = $ref['wkoprollooiriupd'];
				$Vwkoprollkyuryoupd = $ref['wkoprollkyuryoupd'];
				$Vwkoprollmaileupd = $ref['wkoprollmaileupd'];
				$Vwkoprollscsyokai = $ref['wkoprollscsyokai'];
				$Vwkoprollmailesyokai = $ref['wkoprollmailesyokai'];
				$Vupdworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
				$Vupdworkplaceop_opname = $ref['updworkplaceop_opname'];
				$Vupdworkplaceop_ymd = $ref['updworkplaceop_ymd'];
				$Vupdworkplaceop_tim = $ref['updworkplaceop_tim'];

				//最後の出退勤日付
				$Vlastsyuttaikinymdtim = $ref['lastsyuttaikinymdtim'];
				//最後の出退勤日付

	                        $Vuser_sts    = $ref['sts'];
	                        $Vuser_nkyymd = $ref['nkyymd'];
	                        $Vuser_nkytim = $ref['nkytim'];
	                        $Vuser_trkymd = $ref['trkymd'];
	                        $Vuser_trktim = $ref['trktim'];




				$colr++;

	                     	$rom_user_khn_id["$colr"] = $Vuser_khn_id;
	                     	$rom_simei["$colr"] = $Vwkopnamesei." ".$Vwkopnamemei;

	                     	$rom_koutuhi["$colr"]  = $Vwkopkoutuhi;

	                     	$rom_jyujikyu["$colr"] = $Vwkopjyujikyu;
	                     	$rom_jyusinya["$colr"] = $Vwkopjyusinya;
	                     	$rom_jyukihon["$colr"] = $Vwkopjyukihon;
	                     	$rom_jyujikangai["$colr"] = $Vwkopjyujikangai;

	                     	$rom_patjikyu["$colr"] = $Vwkoppatjikyu;
	                     	$rom_patsinya["$colr"] = $Vwkoppatsinya;
	                     	$rom_patjikangai["$colr"] = $Vwkoppatjikangai;

				//当月の締め日までの合計工数
	                     	$rom_sumkousu["$colr"] = 0;


				//最後の出退勤日付
	                     	$rom_lastsyuttaikinymdtim["$colr"] = $Vlastsyuttaikinymdtim;
				//最後の出退勤日付


				//当日から６０日間
				//$daycnt = 0;
				//$week = array("日", "月", "火", "水", "木", "金", "土");
				//$daystrweek= date("w", strtotime("+".$daycnt." day"  ));
				//$month = date('M', strtotime("+".$daycnt." day"  ));
				
				/////////////////////////////
				require("$PCMOJPATH/phdsp/sub_syuttaikinact.php");





			}

		}



		//出退勤日付の変更で更新が必要な場合でも
		//最大の出退勤日付より小さい場合は操作しない

		if ($prm_syuttaikin_updflg["$colr"] == 1 ){

			//最後の出退勤日付


		       	$maxstaymd = '00000000';
		       	$maxendymd = '00000000';
			$PistrSELECT = "max(staymd) as maxstaymd , max(endymd) as maxendymd";
			$PistrKENSAK = "syuttaikin_khn_id = '$Pistrsyuttaikin_khn_id'";
			$PistrKENSAK .= " and sts='10'";
		        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
		        $PistrKENSAK  .= " and user_khn_id = '$user_khn_id' ";
			SQL_CHK_ROM1020_SELALLKENSAK($PiobjRDB_Database);
			$PistrSELECT = "";
			if ($intRet == 0){
			}else{
				$ref = mysql_fetch_array($sth);

			       	$maxstaymd = $ref['maxstaymd'];
			       	$maxendymd = $ref['maxendymd'];


				if ( strlen(trim($maxstaymd)) > 0){
				       	$maxstaymd = '00000000';
				}
				if ( strlen(trim($maxendymd)) > 0){
				       	$maxendymd = '00000000';
				}

			}



			//最後の出退勤日付
			//if ( substr($rom_lastsyuttaikinymdtim["$colr"],0,8) < $yymd ) {
			if ( $maxstaymd <= $yymd ) {





				//syuttaiflg  //0:未処理 1:出勤処理 2:退勤処理
				if ($syuttaiflg == 1){

				//出勤
				//	echo "出勤<br>\n";

					$dotoast01msg="出勤 ".$staymd." ".$statim."\\n".$rom_simei["$colr"];
					$dotoast01t="出退勤PIN $numbersend";


					$lastsyuttaikinact="出勤中";
					$PistrUSER_KHN = $Vuser_khn_id;
					$PistrROUMU_KHN_ID = $Vroumu_khn_id;
					SQL_UPD_ROM3010_LASTSYUTTAIKINACT($PiobjRDB_Database);


					$lastsyuttaikinymdtim=$Trkymd." ".substr($Trktim,0,5);
					$PistrUSER_KHN = $Vuser_khn_id;
					$PistrROUMU_KHN_ID = $Vroumu_khn_id;
					SQL_UPD_ROM3010_LASTSYUTTAIKINYMDTIM($PiobjRDB_Database);

				}else if ($syuttaiflg == 2){
				//退勤
					//echo "退勤<br>\n";

					$dotoast03msg="退勤".$endymd." ".$endtim."\\n".$rom_simei["$colr"];
					$dotoast03t="出退勤PIN $numbersend";

					$lastsyuttaikinact="退勤";
					$PistrUSER_KHN = $Vuser_khn_id;
					$PistrROUMU_KHN_ID = $Vroumu_khn_id;
					SQL_UPD_ROM3010_LASTSYUTTAIKINACT($PiobjRDB_Database);


					$lastsyuttaikinymdtim=$Trkymd." ".substr($Trktim,0,5);
					$PistrUSER_KHN = $Vuser_khn_id;
					$PistrROUMU_KHN_ID = $Vroumu_khn_id;
					SQL_UPD_ROM3010_LASTSYUTTAIKINYMDTIM($PiobjRDB_Database);




				//	
				//	if ( $syuttaiflg == 2){
				//		//マイルがたまる
				//		// 切り捨て
				//		$addmaile = floor( $Vwkopmailebairitu * $kinmukousu ) ;
				//		$PistrUSER_KHN = $Vuser_khn_id;
				//		$PistrROUMU_KHN_ID = $Vroumu_khn_id;
				//		SQL_UPD_ROM3010_ADDMAILE($PiobjRDB_Database);

				//		//マイルの履歴追加
				//		$mailerirekisimei='';
				//		$maileadd=$addmaile;
				//		$maileaddymd=$Trkymd;
				//		$maileaddtim=$Trktim;
				//		SQL_INS_ROM3050_UNIQKEY($PiobjRDB_Database);


				//	}
					


				}else{
				//処理済み
					//echo "本日処理済み<br>\n";


					$dotoast03msg="本日処理済み"."\\n".$rom_simei["$colr"];
					$dotoast03t="出退勤PIN $numbersend";

				}


			}



		}



	}

*/


//exit;



	$AC='';

       	$syuttaikinname    = '';
       	$syuttaikinsuryo = '';
       	$syuttaikinimg01   = '';


	$key_line="AC=$yymd&x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mm.php?SC=dsp_roumusyuttaikinlist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mm.php?SC=dsp_roumusyuttaikinlist&$key_line"; //初期画面へ戻るとき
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
