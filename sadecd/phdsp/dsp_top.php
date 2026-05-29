<?php

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM2010.php"); //HTL_SVSTYPE_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_SVSTYPE_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM3050.php"); //HTL_SVSTYPE_KHN

$defjavatoast ="";

//if (strlen($yymd)>0 ){
    
//}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
//}

if (strlen(trim($rmid))>0 ){
    $roumu_khn_id= $rmid;
}
$roumu_khn_ID=$roumu_khn_id;  //INSERT
//$Roumu_khn_ID=$roumu_khn_id;
$Pistrroumu_khn_id = $roumu_khn_ID;


//echo "roumu_khn_ID = $roumu_khn_ID<br>\n";

if (strlen(trim($roumu_khn_id))==0){
	echo "タイムカードIDを引数に指定してやり直してください<br>\n";
	exit;
}


$daystrparam=$yymd;
$daystrnowfull= date("Y/m/d", strtotime("$yymd"  ));

$nowtime   = substr($trktim,0,5);

//とある日付のデータを取得します。
//日別データは、オーダーテーブルを日付で抽出してループ表示します。
//$Symdtime = $symd." ".'00:00';
$Symdtime = $symd." ".'09:00';
//$Eymdtime = $symd." ".'23:59';
$symdymdp = date("Y/m/d", strtotime("$symd 1 day"  ));
//$Eymdtime = $symdymdp." ".'23:59';
$Eymdtime = $symdymdp." ".'08:59';


//勤務の遅刻許容
$strglaytime='15';
//勤務の退社許容
$endglaytime='15';

require("phdsp/sub_syuttaikinkousuinit.php"); //

/*
//勤怠の表示順
//適用は、勤怠のトップページの一覧のみ
//GPS位置情報は、距離が近い順、キーワード検索は絞り込みなので対象外
//$targetstrymd= date("Ymd", strtotime("-3 day"  )); //３日前からの予約件数
//$targetstrymd= date("Ymd", strtotime("+2 day"  )); //２日先からの予約件数
$targetstrymd= date("Ymd", strtotime("+0 day"  )); //本日からの予約件数
$targetstrymd= $yymd; //選択日付での予約件数
$sorttype=4;  //予約アクセスが多い順
$selectfromtype  = "htl_roumu_khn.roumu_khn_id,roumuname,roumunamekana,roumujtelno,roumuhtelno,roumuemail,roumuzip,roumuadr1,roumuadr2,roumuadr3,roumugrp,roumuarea,roumupict,roumucmnt,roumulat,roumulon,eighteensts,center_khn_id,count(*) as dspno";
$selectfromgroup = "htl_roumu_khn.roumu_khn_id,roumuname,roumunamekana,roumujtelno,roumuhtelno,roumuemail,roumuzip,roumuadr1,roumuadr2,roumuadr3,roumugrp,roumuarea,roumupict,roumucmnt,roumulat,roumulon,eighteensts,center_khn_id";
//$selectfromjoin  = "htl_roumu_khn left outer join htl_reserv_khn on htl_roumu_khn.roumu_khn_id=htl_reserv_khn.roumu_khn_id and htl_reserv_khn.strymd >= '$targetstrymd'";
$selectfromjoin  = "htl_roumu_khn left outer join htl_reserv_khn on htl_roumu_khn.roumu_khn_id=htl_reserv_khn.roumu_khn_id and htl_reserv_khn.strymd = '$targetstrymd'";
$selectfromorder = "dspno desc";
$selectfromkensak = "htl_roumu_khn.sts='10'";
$selectfromkensak .= " and htl_roumu_khn.center_khn_id='$center_khn_id'";


require("$PCMOJPATH/phdsp/chk_roumulist.php");
require("$PCMOJPATH/phdsp/chk_roumudtl.php");
*/

$calref = 'sc=dsp_top';

//require("$PCMOJPATH/phdsp/dsp_head.php");


require("$PCMOJPATH/phdsp/dsp_headtime.php");


$javanumsends = '<script type="text/javascript">'."\n";
$javanumsends .= "var strnum01='';\n";
$javanumsends .= "function doNum(numstr){ \n";
$javanumsends .= "     strnum01 = strnum01 + numstr;\n";
$javanumsends .= "     document.Form.numbersend.value = strnum01;\n";
$javanumsends .= "} \n";
$javanumsends .= "function doCls(){ \n";
$javanumsends .= "     strnum01 = '';\n";
$javanumsends .= "     document.Form.numbersend.value = strnum01;\n";
$javanumsends .= "} \n";
$javanumsends .= "function doEnt(){ \n";
$javanumsends .= "     doChk();\n";
$javanumsends .= "} \n";
$javanumsends .= "</script> \n";




if ($javanumsends== ""){
}else{
	echo $javanumsends;
}




$Toastopmsg='';

if ($AC == 'ent' ){

	//echo "$numbersend<br>\n";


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

	$PistrKENSAK = "roumu_khn_id='$roumu_khn_id'";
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


	}



	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,user_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
        $PistrKENSAK  .= " and wkoppin = '$numbersend' ";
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

			//当日から６０日間
			//$daycnt = 0;
			//$week = array("日", "月", "火", "水", "木", "金", "土");
			//$daystrweek= date("w", strtotime("+".$daycnt." day"  ));
			//$month = date('M', strtotime("+".$daycnt." day"  ));
			
			/////////////////////////////
			require("$PCMOJPATH/phdsp/sub_syuttaikinact.php");





		}

	}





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




	}else{
	//処理済み
		//echo "本日処理済み<br>\n";


		$dotoast03msg="本日処理済み"."\\n".$rom_simei["$colr"];
		$dotoast03t="出退勤PIN $numbersend";

	}

//echo  "zensyutu = $zensyutu : tousyutu = $tousyutu daystrnowzen=$daystrnowzen daystrnowtou=$daystrnowtou daystrnowyoku=$daystrnowyoku yymd=$yymd";

	if ( $syuttaiflg == 1 || $syuttaiflg == 2){


		$schdulecolrr=1;

		//////////regist//////////////////////////////////////////////////////

		//ID系のみ
		$center_khn_ID=$Center_khn_ID;  //INSERT
		$roumu_khn_ID=$roumu_khn_id; //$Roumu_khn_ID;  //INSERT

		$colr=1;

		$Syuttaikin_khn_ID = '';
		$syuttaikinname = $rom_simei["$colr"]." ".$rom_schdule_ymdmd["$colr"];
		$user_khn_ID = $Vuser_khn_id;
		$schduleymd = $rom_schdule_ymd["$colr"];
		$syuttaikin_rechi = $rom_syuttaikin_rechit["$colr"];

		//$val=$drptimehh_statim["$colr"];


		$workplaceop_khn_id = '';
		$simei = $rom_simei["$colr"];
		$updworkplaceop_khn_id = ''; //$ROUMUOP_KHN_ID;
		$updworkplaceop_opname = ''; //$admin_name;
		$updworkplaceop_ymd = ''; //$Trkymd;
		$updworkplaceop_tim = ''; //$Trktim;

		$updroumuop_khn_id = '';
		$updroumuop_opname = 'timesystem';
		$updroumuop_ymd = $Trkymd;
		$updroumuop_tim = $Trktim;


		$syuttaikinymd                  = $syuttaikinymd["$colr"];
		$syuttaikinyukujitu             = $syuttaikinyukujitu["$colr"];
		$syuttaikin_staymd              = $staymd; //syuttaikin_staymd["$colr"];
		$syuttaikin_statim              = $statim; //$drptimehh_statim["$colr"].":".$drptimemm_statim["$colr"];
		$syuttaikin_statyu              = $statyu; //drptimehh_statyu["$colr"];
		$syuttaikin_endymd              = $endymd; //syuttaikin_endymd["$colr"];
		$syuttaikin_endtim              = $endtim; // $drptimehh_endtim["$colr"].":".$drptimemm_endtim["$colr"];
		$syuttaikin_endtyu              = $endtyu; //drptimehh_endtyu["$colr"];
		$syuttaikin_user_khn_id         = $user_khn_ID;





		if (strlen(trim($syuttaikin_staymd))>2){
		}else{
			//デフォルト値
			$syuttaikin_staymd = $daystrnowtou;
		}
		if ($syuttaikin_endtim >= $syuttaikin_statim){
		//同日内
	             	$syuttaikin_endymd = $daystrnowtou;
		}else{
		//日付をまたがる
	             	$syuttaikin_endymd = $daystrnowyoku;
		}







		$syuttaikin_ooiri               = '';
		$syuttaikin_tokubetu            = '';
		$syuttaikin_koutuhi             = '';
		$syuttaikin_intRet              = '';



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




		//$syuttaikin_khn_ID=$Syuttaikin_khn_ID;  //INSERT

		$Pistrroumu_khn_id = $roumu_khn_ID;
		$Pistrsyuttaikin_khn_id = $syuttaikin_khn_ID;


		$Syorimsg = '';
		$sts=10;


	       	$syuttaikinname    = COV_SINGQSTR2($syuttaikinname);
	       	$syuttaikinsuryo   = COV_SINGQSTR2($syuttaikinsuryo);
	       	$syuttaikinimg01   = COV_SINGQSTR2($syuttaikinimg01);


//echo "roumu_khn_ID = $roumu_khn_ID<br>\n";
		$PistrKENSAK = "syuttaikin_khn_id = '$Pistrsyuttaikin_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加



			SQL_INS_ROM1020_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '追加しました。';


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

				$Pistrsyuttaikin_khn_id = $Syuttaikin_khn_ID;


                                //ID系のみ
                                $syuttaikin_khn_ID=$Syuttaikin_khn_ID;  //INSERT

			}


		}else{
			SQL_UPD_ROM1020_UNIQKEY($PiobjRDB_Database);
	        	$Syorimsg = '更新しました。';
	        	//$Syorimsg = '更新しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID;
		}





		if ( $syuttaiflg == 1){

			$timestaymd = $Trkymd;
			$timestatim = $Trktim;
			$timestatyu = '';
			$PistrSYUTTAIKIN_KHN_ID = $Pistrsyuttaikin_khn_id;
			SQL_UPD_ROM1020_TIMESTRTIME($PiobjRDB_Database);

		}

		if ( $syuttaiflg == 2){


			$timeendymd = $Trkymd;
			$timeendtim = $Trktim;
			$timeendtyu = '';
			$PistrSYUTTAIKIN_KHN_ID = $Pistrsyuttaikin_khn_id;
			SQL_UPD_ROM1020_TIMEENDTIME($PiobjRDB_Database);

			//マイルがたまる
			// 切り捨て
			$addmaile = floor( $Vwkopmailebairitu * $kinmukousu ) ;
			$PistrUSER_KHN = $Vuser_khn_id;
			$PistrROUMU_KHN_ID = $Vroumu_khn_id;
			SQL_UPD_ROM3010_ADDMAILE($PiobjRDB_Database);

			//マイルの履歴追加
			$mailerirekisimei='';
			$maileadd=$addmaile;
			$maileaddymd=$Trkymd;
			$maileaddtim=$Trktim;
			SQL_INS_ROM3050_UNIQKEY($PiobjRDB_Database);


		}



	}else{
	}

}



	$defjavatoast = "<script language=JavaScript>";
	if ( strlen(trim($dotoast01msg))>0){
		$defjavatoast .= "doToast('$dotoast01msg','$dotoast01t',3000,'');";
	}
	if ( strlen(trim($dotoast03msg))>0){
		$defjavatoast .= "doToast3('$dotoast03msg','$dotoast03t',3000,'3');";
	}
	if ( strlen(trim($dotoast03errmsg))>0){
		$defjavatoast .= "doToast3('$dotoast03errmsg','$dotoast03errt',3000,'1');";
	}
	$defjavatoast .= "</script>";












	$syuttaikinsyalisthtml ='';

//////////////出退勤者の一覧

	//日付を当日に戻します

	$yymd= date("Ymd", strtotime("+0 day"  ));
	//基準日が変わったかもしれないので、再初期化
	require("phdsp/sub_syuttaikinkousuinit.php"); //


$PistrLIMIT='';
$PistrGROUPBY='';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,wkopnamesei asc";
	$PistrORDERBY .= " ,wkopnamemei asc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
	SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);

//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	$PistrORDERBY='';


	if ($intRet == 0){
		//echo "登録データはありません<br>\n";

		$dotoast04errmsg="登録データはありません";
		$dotoast04errt="出退勤一覧";

	}else{


		$sthroopmain=$sth;
		$r=0;
		$colr=0;
		while($ref = mysql_fetch_array($sthroopmain)) {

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

			//当日から６０日間
			//$daycnt = 0;
			//$week = array("日", "月", "火", "水", "木", "金", "土");
			//$daystrweek= date("w", strtotime("+".$daycnt." day"  ));
			//$month = date('M', strtotime("+".$daycnt." day"  ));


			/////////////////////////////
			require("$PCMOJPATH/phdsp/sub_syuttaikinact.php");


		}


		$colrmax = $colr;




	/////////////

		//$syuttaikinsyalisthtml ="出退勤者 $colrmax ";
		$syuttaikinsyalisthtml ="出退勤者  ";

		$schdulecolrr=0;

		$colr=0;
		while ($colr < $colrmax) {
			$colr++;


			$schdulecolrr++;

			
			$syuttaikinsyalisthtml .= " / \n";

	                //$htmlbody .= $rom_user_khn_id["$colr"] ."\n";
	                $syuttaikinsyalisthtml .= "<b>".$rom_simei["$colr"] ."</b>"."\n";

			//当月の締め日までの合計工数
	                //$syuttaikinsyalistjtml .= $rom_sumkousu["$colr"] ."\n";



	             	$Vwkopkoutuhi = $rom_koutuhi["$colr"]  ;

	             	$Vwkopjyujikyu = $rom_jyujikyu["$colr"] ;
	             	$Vwkopjyusinya = $rom_jyusinya["$colr"] ;
	             	$Vwkopjyukihon = $rom_jyukihon["$colr"] ;
	             	$Vwkopjyujikangai = $rom_jyujikangai["$colr"] ;

	             	$Vwkoppatjikyu = $rom_patjikyu["$colr"] ;
	             	$Vwkoppatsinya = $rom_patsinya["$colr"] ;
	             	$Vwkoppatjikangai = $rom_patjikangai["$colr"] ;


			$VVschduleschdule_khn_id = $rom_schdule_schdule_khn_id["$colr"];
			$daystrparam = $rom_schdule_ymd["$colr"];
			$daystrmd = $rom_schdule_ymdmd["$colr"];

			$VVschdule_simei = $rom_schdule_simei["$colr"];
			$VVschdule_user_khn_id = $rom_schdule_user_khn_id["$colr"];
			$VVschdule_fromtim = $rom_schdule_fromtim["$colr"];
			$VVschdule_totim = $rom_schdule_totim["$colr"];
			$VVschdule_intRet = $rom_schdule_rechit["$colr"];

			$VVsyuttaikinsyuttaikin_khn_id    = $rom_syuttaikin_syuttaikin_khn_id["$colr"];
			$VVsyuttaikinymd                  = $rom_syuttaikin_syuttaikinymd["$colr"];
			$VVsyuttaikinyukujitu             = $rom_syuttaikin_syuttaikinyukujitu["$colr"];
			$VVsyuttaikin_staymd              = $rom_syuttaikin_staymd["$colr"];
			$VVsyuttaikin_statim              = $rom_syuttaikin_statim["$colr"];
			$VVsyuttaikin_statyu              = $rom_syuttaikin_statyu["$colr"];
			$VVsyuttaikin_endymd              = $rom_syuttaikin_endymd["$colr"];
			$VVsyuttaikin_endtim              = $rom_syuttaikin_endtim["$colr"];
			$VVsyuttaikin_endtyu              = $rom_syuttaikin_endtyu["$colr"];
			$VVsyuttaikin_user_khn_id         = $rom_syuttaikin_user_khn_id["$colr"];
			$VVsyuttaikin_kinmukousu          = $rom_syuttaikin_kinmukousu["$colr"];
			$VVsyuttaikin_kihonkyu            = $rom_syuttaikin_kihonkyu["$colr"];
			$VVsyuttaikin_jikangai            = $rom_syuttaikin_jikangai["$colr"];
			$VVsyuttaikin_sinya               = $rom_syuttaikin_sinya["$colr"];
			$VVsyuttaikin_ooiri               = $rom_syuttaikin_ooiri["$colr"];
			$VVsyuttaikin_tokubetu            = $rom_syuttaikin_tokubetu["$colr"];
			$VVsyuttaikin_koutuhi             = $rom_syuttaikin_koutuhi["$colr"];
			$VVsyuttaikin_intRet              = $rom_syuttaikin_rechit["$colr"];



	//現在の工数状況

				$prm_jyukihon = $Vwkopjyukihon;
				$prm_patjikyu = $Vwkoppatjikyu;

				$prm_jyujikangai = $Vwkopjyujikangai;
				$prm_patjikangai = $Vwkoppatjikangai;


				$prm_jyusinya = $Vwkopjyusinya;
				$prm_patsinya = $Vwkoppatsinya;


				$prm_syuttaikin_staymd = $VVsyuttaikin_staymd;
				$prm_syuttaikin_statim = $VVsyuttaikin_statim;
				$prm_syuttaikin_endymd = $VVsyuttaikin_endymd;
				$prm_syuttaikin_endtim = $VVsyuttaikin_endtim;
				//////////$VVsyuttaikin_kinmukousu          = $rom_syuttaikin_kinmukousu["$colr"];
				$prm_syuttaikin_kihonkyu  = $VVsyuttaikin_kihonkyu;
				$prm_syuttaikin_jikangai  = $VVsyuttaikin_jikangai;
				$prm_syuttaikin_sinya     = $VVsyuttaikin_sinya;


				$prm_schdule_fromtim        = $rom_schdule_fromtim["$colr"];
				$prm_schdule_fromymd        = $rom_schdule_fromymd["$colr"];
				$prm_schdule_fromymdfull    = $rom_schdule_fromymdfull["$colr"];
				$prm_schdule_totim          = $rom_schdule_totim["$colr"];
				$prm_schdule_toymd          = $rom_schdule_toymd["$colr"];
				$prm_schdule_toymdfull      = $rom_schdule_toymdfull["$colr"];
				$prm_syuttaikin_fromtim     = $VVsyuttaikin_statim; //$rom_syuttaikin_fromtim["$colr"];
				$prm_syuttaikin_fromymd     = $VVsyuttaikin_staymd; //$rom_syuttaikin_fromymd["$colr"];
				$prm_syuttaikin_fromymdfull = $rom_syuttaikin_fromymdfull["$colr"];
				$prm_syuttaikin_totim       = $VVsyuttaikin_endtim; //$rom_syuttaikin_totim["$colr"];
				$prm_syuttaikin_toymd       = $VVsyuttaikin_endymd; //$rom_syuttaikin_toymd["$colr"];
				$prm_syuttaikin_toymdfull   = $rom_syuttaikin_toymdfull["$colr"];
				$prm_syuttaikin_rechit      = $rom_syuttaikin_rechit["$colr"];
				require("phdsp/sub_syuttaikinkousu.php"); //
	//現在の工数状況




	//予定の情報/////////////////////////////////////////////

	//予定の時刻を下部に記述する（デフォルトは灰色）

			$schdule_inymdtime = '';
			$syuttaikin_inymdtime = '';
			$yoteiinstyle="color:#cccccc;";
			$yoteiindtl ='';
			$yoteioutdtl ='';
			$yoteiindtlmk ='';
			$yoteioutdtlmk ='';
			if (strlen(trim($VVschdule_fromtim))>2){

				$schdule_inymdtime = $rom_schdule_fromymd["$colr"]."".$VVschdule_fromtim;
				$syuttaikin_inymdtime = $prm_syuttaikin_fromymd."".$prm_syuttaikin_fromtim;

				$yoteiindtl = $VVschdule_fromtim;

				if (strlen(trim($syuttaikin_inymdtime))>10){
				//出社あり
					if ($syuttaikin_inymdtime.":00" > $schdule_inymdtime.":00" ){
					//現在時刻が予定の時刻を超えていたら遅刻
						$yoteiinstyle="color:#ff0000;";
						$yoteiindtlmk ='遅';
					}else{
					//大丈夫
						$yoteiinstyle="color:#00ff00;";
						$yoteiindtlmk ='出';
					}








					$schdule_outymdtime = '';
					$syuttaikin_outymdtime = '';
					$yoteioutstyle="color:#cccccc;";
					$yoteioutdtl ='';
					$yoteioutdtlmk ='';
					if (strlen(trim($VVschdule_totim))>2){

						$schdule_outymdtime = $rom_schdule_toymd["$colr"]."".$VVschdule_totim;
						$syuttaikin_outymdtime = $prm_syuttaikin_toymd."".$prm_syuttaikin_totim;

						$yoteioutdtl = $VVschdule_totim;


						if (strlen(trim($syuttaikin_outymdtime))>10){
						//出社あり
							if ($trkymd.$trktim > $schdule_outymdtime.":".$endglaytime ){
							//現在時刻が予定の時刻を超えていたら残業
								$yoteioutstyle="color:#6fa19e;";
								$yoteioutdtlmk ='残退';
							}else{
							//大丈夫
								$yoteioutstyle="color:#00ff00;";
								$yoteioutdtlmk ='退';
							}
						}else{
						//まだ出社ナシ

							if ($trkymd.$trktim > $schdule_outymdtime.":".$endglaytime ){
							//現在時刻が予定の時刻を超えていたら残業
								$yoteioutstyle="color:#6fa19e;";
								$yoteioutdtlmk ='残勤';
							}else{
							//まだ大丈夫
								$yoteioutstyle="color:#00ff00;";
								$yoteioutdtlmk ='勤';
							}

						}

					}





				}else{
				//まだ出社ナシ

					if ($trkymd.$trktim >= $schdule_inymdtime.":00" ){
					//現在時刻が予定の時刻を超えていたら遅刻
						$yoteiinstyle="color:#ff0000;";
						$yoteiindtlmk ='遅';
					}else{
					//まだ大丈夫
						$yoteiindtlmk ='予';
					}



					

					$yoteioutstyle="color:#cccccc;";
					$yoteioutdtl ='';
					$yoteioutdtlmk ='';
					if (strlen(trim($VVschdule_totim))>2){

						$schdule_outymdtime = $rom_schdule_toymd["$colr"]."".$VVschdule_totim;
						$syuttaikin_outymdtime = $prm_syuttaikin_toymd."".$prm_syuttaikin_totim;

						$yoteioutdtl = $VVschdule_totim;


						if (strlen(trim($syuttaikin_outymdtime))>2){
						//出社あり

							//ありえない
							/*
							if ($trkymd.$trktim > $schdule_outymdtime.":00" ){
							//現在時刻が予定の時刻を超えていたら残業
								$yoteioutstyle="color:#6fa19e;";
								$yoteioutdtlmk ='残';
							}else{
							//大丈夫
								$yoteioutstyle="color:#00ff00;";
								$yoteioutdtlmk ='退';
							}
							*/
							//ありえない


							$yoteioutdtlmk ='予';

						}else{
						//まだ出社ナシ

							if ($trkymd.$trktim > $schdule_outymdtime.":00" ){
							//現在時刻が予定の時刻を超えていたら残業
								$yoteioutstyle="color:#ff0000;";
								$yoteiindtlmk ='欠';
								$yoteioutdtlmk ='欠';
							}else{
							//まだ大丈夫
								$yoteioutdtlmk ='予';
							}

						}
						

					}





				}
			}


	//予定の情報/////////////////////////////////////////////


	//タイムカードに表示する内容

			if (strlen(trim($prm_syuttaikin_fromtim)) == 5){
			//出社情報を表示

				if (strlen(trim($prm_syuttaikin_totim)) == 5){
				//出社情報を表示
			                //$syuttaikinsyalisthtml .= "<span style=\"color:#cccccc;\">".$prm_syuttaikin_fromtim ."出-". $prm_syuttaikin_totim . "退勤</span>" . "\n";
			                $syuttaikinsyalisthtml .= "<span style=\"color:#cccccc;\">退勤</span>" . "\n";
				}else{
			                //$syuttaikinsyalisthtml .= "<span style=\"color:#6fa19e;\">".$prm_syuttaikin_fromtim ."-" ."出勤中</span>"   ."\n";
			                $syuttaikinsyalisthtml .= "<span style=\"color:#6fa19e;\">出勤中</span>"   ."\n";
				}

				//$yoteioutdtl =  $prm_syuttaikin_fromtim .":". $prm_syuttaikin_totim;

		                //$syuttaikinsyalisthtml .= "<span style=\"$yoteiinstyle\">$yoteiindtl $yoteiindtlmk</span>" ."\n";

			}else{
			//予定を表示
				$syuttaikinsyalisthtml .= "<span style=\"color:#ff0000;\">退勤</span>" ."\n";
		                //$syuttaikinsyalistjtml .= "<span style=\"$yoteiinstyle\">$yoteiindtl $yoteiindtlmk</span>" ."\n";

			}

	//


		}



	}




/////////////

?>


            <form role="form" action="m.php" method=POST name=Form>
            <input type="hidden" name=AC value="" >
            <input type="hidden" name=SC value="dsp_top" >
    
            <input type="hidden" name=hki value="<?PHP echo $hki ?>" >
            <input type="hidden" name=yymd value="<?PHP echo $yymd ?>" >
            <input type="hidden" name=svstype value="<?PHP echo $svstype ?>" >
            <input type="hidden" name=svstime value="<?PHP echo $svstime ?>" >

               <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $center_khn_id ?>" >
               <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
               <input type="hidden" name=roumu_khn_id value="<?PHP echo $roumu_khn_id ?>" >
               <input type="hidden" name=USER_KHN_ID value="<?PHP echo $user_khn_id ?>" >

<section>
	<article>
    	<div id="container">
        	<div id="main_cont">
            	<div id="left_cont">
                <img src="image/logo.png" width="100%" alt=""/>
                <?php
	// 日時を出力する [2014年4月1日 01時01分01秒]
	//echo date( "Y年m月d日 H時i分s秒" ) ;
	?>
<div id="degitalClockSample1"></div>
                </div>
                <div id="right_cont">
                	<div id="number_box">出退勤PIN 番号
                    <input type="text" name="numbersend" size="40" placeholder="00000" style="width:100%; height:50px;font-size: 4em;color:#4169e1;margin: auto;">
                  </div>
                    <div id="key_box">
                        <table width="100%" align="center" border="0">
                          <tbody>
                            <tr>
                              <td width="80" height="70" scope="col"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doNum('1');>1</button></td>
                              <td width="80" height="70" scope="col"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doNum('2');>2</button></td>
                              <td width="80" height="70" scope="col"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doNum('3');>3</button></td>
                            </tr>
                            <tr>
                              <td width="80" height="70"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doNum('4');>4</button></td>
                              <td width="80" height="70"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doNum('5');>5</button></td>
                              <td width="80" height="70"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doNum('6');>6</button></td>
                            </tr>
                            <tr>
                              <td width="80" height="70"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doNum('7');>7</button></td>
                              <td width="80" height="70"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doNum('8');>8</button></td>
                              <td width="80" height="70"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doNum('9');>9</button></td>
                            </tr>
                            <tr>
                              <td width="80" height="70"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doCls();>C</button></td>
                              <td width="80" height="70"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doNum('0');>0</button></td>
                              <td width="80" height="70"><button type="button" class="btn btn-primary" style="width:100%;height:100%;" onClick=doEnt();>ENTER</button></td>
                            </tr>
                          </tbody>
                        </table>
                    </div>
                </div>
            </div>

<?php
echo $syuttaikinsyalisthtml;
?>


        </div>
    </article>
</section>




    <script src="js/scripts-futta-clock.js?20190503"></script>

            </form>



    <script src="js/scripts-futta.js?20190510"></script>



<script type="text/javascript">

	function doChk(){

		var str_obj = new String(document.Form.numbersend.value);
		str_obj = str_obj.trim();

		if (str_obj.length==0){
			alert("出退勤PIN 番号を入力してください");
			return false;
		}

		if (document.Form.numbersend.value.match(/\s/)){
			alert("出退勤PIN 番号に空白が混じっています。");
			return false;
		}

		//if (!document.Form.email.value.match(/^[A-Za-z0-9]+[\w-]+@[\w\.-]+\.\w{2,}$/)){
		//if (!document.Form.email.value.match(/^[A-Za-z0-9]+[\w-\.]+@[\w\.-]+\.\w{2,}$/)){
		//	alert("e-mailアドレスをご確認ください。");
		//	return false;
		//}else{
		//	document.Form.submit();
		//}
		doIt('dsp_top','ent');
	}

</script>



<script language=JavaScript>
    function doToast2(msg,title,times,errflg){
       //var toast = new Toast();
       //toast.show(msg, times);
        toastr.options = {
          "closeButton": false,
          "debug": false,
          "newestOnTop": false,
          "progressBar": false,
          "positionClass": "toast-top-right",
          "preventDuplicates": false,
          "onclick": null,
          "showDuration": "300",
          "hideDuration": "1000",
          "timeOut": "5000",
          "extendedTimeOut": "1000",
          "showEasing": "swing",
          "hideEasing": "linear",
          "showMethod": "fadeIn",
          "hideMethod": "fadeOut"
        }
        if (errflg) {
            toastr["error"](msg,title)
        }else{
            toastr["success"](msg,title)
        }
    }

    function doToast3(msg,title,times,errflg){
       //var toast = new Toast();
       //toast.show(msg, times);
        toastr.options = {
          "closeButton": false,
          "debug": false,
          "newestOnTop": false,
          "progressBar": false,
          "positionClass": "toast-top-right",
          "preventDuplicates": false,
          "onclick": null,
          "showDuration": "300",
          "hideDuration": "1000",
          "timeOut": "5000",
          "extendedTimeOut": "1000",
          "showEasing": "swing",
          "hideEasing": "linear",
          "showMethod": "fadeIn",
          "hideMethod": "fadeOut"
        }
        if (errflg==1) {
            toastr["error"](msg,title)
        }else if (errflg==2) {
            toastr["warning"](msg,title)
        }else if (errflg==3) {
            toastr["info"](msg,title)
        }else{
            toastr["success"](msg,title)
        }
    }
</script>

<?PHP echo $defjavatoast;?>

</body>
</html>
